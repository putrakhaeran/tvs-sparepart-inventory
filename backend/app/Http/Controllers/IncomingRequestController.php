<?php

namespace App\Http\Controllers;

use App\Models\IncomingRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncomingRequestController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'admin', 403);

        $incomingRequests = IncomingRequest::with([
            'supplier',
            'requester:id,name,username',
            'items.sparepart',
            'items.incomingGoods.validations',
            'items.incomingGoods.receiver:id,name',
        ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('incoming.index', compact('incomingRequests'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->role === 'admin', 403);

        return view('incoming.upload-ocr');
    }

    public function extract(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $ocrController = app(
            \App\Http\Controllers\Api\OcrValidationController::class
        );

        $response = $ocrController->extractInvoice($request);
        $result = $response->getData(true);

        if ($response->getStatusCode() !== 200 ||
            !($result['success'] ?? false)) {
            return redirect()
                ->route('incoming.ocr.create')
                ->withErrors([
                    'file' => $result['message']
                        ?? 'Proses OCR gagal.',
                ]);
        }

        $request->session()->put('incoming_ocr', $result);

       $categories = \App\Models\SparepartCategory::orderBy('name')->get();

        return view('incoming.review-ocr', [
            'result' => $result,
            'categories' => $categories,
        ]);
    }

        private function findCategoryId(string $name, $categories): ?int
    {
        $name = mb_strtolower(trim($name));

        $category = $categories
            ->sortByDesc(fn ($item) => mb_strlen($item->name))
            ->first(function ($item) use ($name) {
                $categoryName = mb_strtolower(trim($item->name));

                return $categoryName !== '' &&
                    str_contains($name, $categoryName);
            });

        return $category?->id;
    }

    public function confirm(Request $request)
    {
    abort_unless($request->user()->role === 'admin', 403);

    $result = $request->session()->get('incoming_ocr');

    if (!$result) {
        return redirect()
            ->route('incoming.ocr.create')
            ->withErrors([
                'file' => 'Hasil OCR tidak tersedia. Unggah ulang faktur.',
            ]);
    }

    $supplierName = trim((string) data_get($result, 'invoice.supplier', ''));

    $categories = \App\Models\SparepartCategory::orderBy('name')->get();

    $showError = function ($message) use ($result, $categories) {
        return response()->view('incoming.review-ocr', [
            'result' => $result,
            'categories' => $categories,
            'errors' => new \Illuminate\Support\ViewErrorBag(
            ),
        ])->withErrors(['ocr' => $message]);
    };

    if ($supplierName === '') {
        return $showError('Nama supplier tidak terbaca dari faktur.');
    }

    if (!data_get($result, 'validation.is_valid', false)) {
        return $showError('Hasil OCR belum valid. Periksa kembali faktur.');
    }

    if (data_get($result, 'rag_matching.total_suggested', 0) > 0) {
        return $showError('Masih ada sparepart yang memerlukan pencocokan.');
    }

    $matched = collect(data_get($result, 'rag_matching.matched_items', []));
    $unmatched = collect(data_get($result, 'rag_matching.unmatched_items', []));

    $allItems = $matched->concat(
        collect(data_get($result, 'rag_matching.suggested_items', []))
    )->concat($unmatched)->values();

    if ($allItems->isEmpty()) {
        return $showError('Tidak ada barang yang dapat diajukan.');
    }

        $categoryIds = [];

    foreach ($allItems as $index => $item) {
        if (data_get($item, 'status') === 'not_found') {
            $name = (string) data_get($item, 'invoice_item.name', '');

            $categoryIds[$index] = $this->findCategoryId(
                $name,
                $categories
            );
        }
    }

    foreach ($allItems as $index => $item) {
        $status = data_get($item, 'status');

        if ($unmatched->contains($item)) {
            if ($status !== 'not_found') {
                return $showError(
                    'Ada barang yang belum dapat dicocokkan. Periksa hasil OCR.'
                );
            }

            if (!isset($categoryIds[$index]) ||
                !$categories->contains('id', $categoryIds[$index])) {
                return $showError('Kategori sparepart tidak ditemukan di database.');
            }

            $code = trim((string) data_get($item, 'invoice_item.code', ''));
            $name = trim((string) data_get($item, 'invoice_item.name', ''));

            if ($code === '' || $name === '') {
                return $showError('Kode atau nama sparepart baru tidak terbaca.');
            }
        }
    }

    $invoiceDate = null;
    $dateText = data_get($result, 'invoice.date');

    if ($dateText) {
        $months = [
            'Januari' => 'January',
            'Februari' => 'February',
            'Maret' => 'March',
            'April' => 'April',
            'Mei' => 'May',
            'Juni' => 'June',
            'Juli' => 'July',
            'Agustus' => 'August',
            'September' => 'September',
            'Oktober' => 'October',
            'November' => 'November',
            'Desember' => 'December',
        ];

        $normalizedDate = str_ireplace(
            array_keys($months),
            array_values($months),
            $dateText
        );

        try {
            $invoiceDate = \Carbon\Carbon::createFromFormat(
                '!d F Y',
                $normalizedDate
            )->format('Y-m-d');
        } catch (\Exception $e) {
            return $showError('Format tanggal faktur tidak valid.');
        }
    }

    try {
        \Illuminate\Support\Facades\DB::transaction(function () use (
            $request, $result, $supplierName, $allItems,
            $unmatched, $categoryIds, $invoiceDate
        ) {
            $items = [];

            foreach ($allItems as $index => $item) {
                $sparepartId = data_get($item, 'sparepart.id');

                if ($unmatched->contains($item)) {
                    $code = trim((string) data_get($item, 'invoice_item.code'));
                    $name = trim((string) data_get($item, 'invoice_item.name'));

                    $existing = \App\Models\Sparepart::where(
                        'part_number', $code
                    )->first();

                    if ($existing) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'ocr' => "Kode {$code} sudah terdaftar. Ulangi OCR untuk mencocokkan data.",
                        ]);
                    }

                    $sparepart = \App\Models\Sparepart::create([
                        'category_id' => $categoryIds[$index],
                        'part_number' => $code,
                        'name' => $name,
                        'unit' => 'Pcs',
                    ]);

                    $sparepartId = $sparepart->id;
                }

                $items[] = [
                    'sparepart_id' => $sparepartId,
                    'quantity_requested' => data_get($item, 'invoice_item.quantity'),
                    'unit_price' => data_get($item, 'invoice_item.unit_price'),
                ];
            }

            $request->merge([
                'supplier_id' => null,
                'supplier_name' => $supplierName,
                'invoice_number' => data_get($result, 'invoice.invoice_number'),
                'invoice_date' => $invoiceDate,
                'items' => $items,
                'notes' => 'Pengajuan dari OCR/RAG',
            ]);

            $apiController = app(
                \App\Http\Controllers\Api\IncomingRequestController::class
            );

            $response = $apiController->store($request);

            if ($response->getStatusCode() !== 201) {
                $apiResult = $response->getData(true);

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'ocr' => $apiResult['message']
                        ?? 'Pengajuan gagal disimpan.',
                ]);
            }
        });
    } catch (\Illuminate\Validation\ValidationException $e) {
        return $showError(implode(' ', $e->validator->errors()->all()));
    }

    $request->session()->forget('incoming_ocr');

    return redirect()
        ->route('incoming.index')
        ->with('success', 'Pengajuan barang masuk berhasil disimpan.');
}

        public function receive(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $apiController = app(
            \App\Http\Controllers\Api\IncomingGoodController::class
        );

        $response = $apiController->store($request);
        $result = $response->getData(true);

        if ($response->getStatusCode() !== 201) {
            return back()->withErrors([
                'receive' => $result['message']
                    ?? 'Penerimaan barang gagal disimpan.',
            ]);
        }

        return redirect()
            ->route('incoming.index')
            ->with(
                'success',
                'Barang berhasil diterima dan menunggu validasi.'
            );
    }

    public function validateReceipt(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $apiController = app(
            \App\Http\Controllers\Api\IncomingValidationController::class
        );

        $response = $apiController->store($request);
        $result = $response->getData(true);

        if ($response->getStatusCode() !== 201) {
            return back()->withErrors([
                'validation' => $result['message']
                    ?? 'Validasi barang gagal disimpan.',
            ]);
        }

        return redirect()
            ->route('incoming.index')
            ->with(
                'success',
                'Validasi barang berhasil disimpan.'
            );
    }
}