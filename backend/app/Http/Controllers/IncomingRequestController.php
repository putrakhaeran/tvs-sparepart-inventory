<?php

namespace App\Http\Controllers;

use App\Models\IncomingRequest;
use App\Models\Supplier;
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

        $suppliers = Supplier::orderBy('name')->get();

        $matchedSupplier = $suppliers->first(function ($supplier) use ($result) {
            return mb_strtolower(trim($supplier->name)) ===
                mb_strtolower(trim(data_get($result, 'invoice.supplier', '')));
        });

        return view('incoming.review-ocr', [
            'result' => $result,
            'suppliers' => $suppliers,
            'matchedSupplier' => $matchedSupplier,
        ]);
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

        $request->validate([
            'supplier_id' => 'required|integer|exists:suppliers,id',
        ]);

        if (!data_get($result, 'validation.is_valid', false) ||
            data_get($result, 'rag_matching.total_suggested', 0) > 0 ||
            data_get($result, 'rag_matching.total_unmatched', 0) > 0) {
            return back()->withErrors([
                'ocr' => 'Hasil OCR belum valid atau masih ada barang yang belum cocok.',
            ]);
        }

        $items = collect(data_get($result, 'rag_matching.matched_items', []))
            ->map(function ($item) {
                return [
                    'sparepart_id' => data_get($item, 'sparepart.id'),
                    'quantity_requested' => data_get($item, 'invoice_item.quantity'),
                    'unit_price' => data_get($item, 'invoice_item.unit_price'),
                ];
            })
            ->values()
            ->all();

        if (count($items) === 0) {
            return back()->withErrors([
                'ocr' => 'Tidak ada sparepart yang cocok untuk diajukan.',
            ]);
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
                return back()->withErrors([
                    'ocr' => 'Format tanggal faktur tidak valid.',
                ]);
            }
        }

        $request->merge([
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
            return back()->withErrors([
                'ocr' => 'Pengajuan gagal disimpan.',
            ]);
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