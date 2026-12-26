<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Inventory;
use App\Models\OutgoingRequest;
use App\Models\OutgoingRequestItem;
use App\Models\OutgoingValidation;
use App\Models\Sparepart;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OutgoingRequestController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $query = OutgoingRequest::with([
            'department',
            'requester',
            'items.sparepart.inventories',
            'validation.validator',
        ])->latest();

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('request_code', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($deptQuery) use ($search) {
                        $deptQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('department_code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items.sparepart', function ($partQuery) use ($search) {
                        $partQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('part_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $outgoingRequests = $query->paginate(10)->withQueryString();

        $statusCounts = OutgoingRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'pending' => (int) ($statusCounts['pending'] ?? 0),
            'issued' => (int) ($statusCounts['issued'] ?? 0),
            'rejected' => (int) ($statusCounts['rejected'] ?? 0),
        ];

        return view('outgoing.index', compact('outgoingRequests', 'search', 'status', 'summary'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        $spareparts = Sparepart::with('inventories')->orderBy('name')->get();

        return view('outgoing.create', compact('departments', 'spareparts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sparepart_id' => ['required', 'integer', 'exists:spareparts,id', 'distinct'],
            'items.*.quantity_requested' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
        ], [
            'department_id.required' => 'Departemen tujuan wajib dipilih.',
            'items.required' => 'Minimal pilih 1 sparepart.',
            'items.*.sparepart_id.distinct' => 'Sparepart yang sama tidak boleh dipilih lebih dari satu kali.',
            'items.*.quantity_requested.min' => 'Jumlah permintaan minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['items'] as $index => $item) {
                $sparepart = Sparepart::find($item['sparepart_id']);
                $availableStock = (int) Inventory::where('sparepart_id', $item['sparepart_id'])->sum('quantity');

                if ((int) $item['quantity_requested'] > $availableStock) {
                    $partName = $sparepart?->name ?? "Sparepart #{$item['sparepart_id']}";
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity_requested" => "Stok {$partName} tidak mencukupi (tersedia: {$availableStock}, diminta: {$item['quantity_requested']}).",
                    ]);
                }
            }

            $requestCode = 'OUT-'.now()->format('Ymd-His').'-'.strtoupper(Str::random(3));

            $outgoingRequest = OutgoingRequest::create([
                'request_code' => $requestCode,
                'department_id' => $validated['department_id'],
                'requested_by' => auth()->id(),
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                OutgoingRequestItem::create([
                    'outgoing_request_id' => $outgoingRequest->id,
                    'sparepart_id' => $item['sparepart_id'],
                    'quantity_requested' => $item['quantity_requested'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('outgoing.index')
            ->with('success', 'Permintaan barang keluar berhasil diajukan dengan status PENDING.');
    }

    public function issue(Request $request, OutgoingRequest $outgoingRequest): RedirectResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat memvalidasi barang keluar.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($outgoingRequest, $validated) {
                $lockedRequest = OutgoingRequest::with('items.sparepart')
                    ->whereKey($outgoingRequest->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedRequest->status !== 'pending' || $lockedRequest->validation()->exists()) {
                    throw ValidationException::withMessages([
                        'outgoing' => "Permintaan {$lockedRequest->request_code} tidak dapat diproses karena sudah divalidasi ({$lockedRequest->status}).",
                    ]);
                }

                if ($lockedRequest->items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'outgoing' => "Permintaan {$lockedRequest->request_code} tidak memiliki item sparepart.",
                    ]);
                }

                $now = now();
                $userId = auth()->id();

                foreach ($lockedRequest->items as $item) {
                    $neededQty = (int) $item->quantity_requested;

                    $inventories = Inventory::where('sparepart_id', $item->sparepart_id)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get();

                    $availableQty = (int) $inventories->sum('quantity');

                    if ($availableQty < $neededQty) {
                        $partName = $item->sparepart?->name ?? "Sparepart #{$item->sparepart_id}";
                        throw ValidationException::withMessages([
                            'outgoing' => "Stok {$partName} tidak mencukupi (tersedia: {$availableQty}, diminta: {$neededQty}).",
                        ]);
                    }

                    $remainingToDeduct = $neededQty;

                    foreach ($inventories as $inventory) {
                        if ($remainingToDeduct <= 0) {
                            break;
                        }

                        $currentStock = (int) $inventory->quantity;
                        if ($currentStock <= 0) {
                            continue;
                        }

                        $deductQty = min($currentStock, $remainingToDeduct);
                        $newStock = $currentStock - $deductQty;

                        $inventory->update([
                            'quantity' => $newStock,
                        ]);

                        StockTransaction::create([
                            'inventory_id' => $inventory->id,
                            'transaction_type' => 'out',
                            'quantity' => $deductQty,
                            'stock_before' => $currentStock,
                            'stock_after' => $newStock,
                            'incoming_good_id' => null,
                            'outgoing_request_item_id' => $item->id,
                            'performed_by' => $userId,
                            'transaction_at' => $now,
                            'notes' => $validated['notes'] ?? $item->notes ?: ($lockedRequest->notes ?: "Pengeluaran barang {$lockedRequest->request_code}"),
                        ]);

                        $remainingToDeduct -= $deductQty;
                    }
                }

                OutgoingValidation::create([
                    'outgoing_request_id' => $lockedRequest->id,
                    'validated_by' => $userId,
                    'status' => 'approved',
                    'notes' => $validated['notes'] ?? null,
                    'validated_at' => $now,
                ]);

                $lockedRequest->update([
                    'status' => 'issued',
                ]);
            });
        } catch (ValidationException $e) {
            return redirect()
                ->route('outgoing.index')
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('outgoing.index')
            ->with('success', "Barang keluar {$outgoingRequest->request_code} berhasil disetujui, stok diperbarui, dan riwayat tercatat.");
    }

    public function reject(Request $request, OutgoingRequest $outgoingRequest): RedirectResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat memvalidasi barang keluar.');
        }

        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:500'],
        ], [
            'notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($outgoingRequest, $validated) {
                $lockedRequest = OutgoingRequest::whereKey($outgoingRequest->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedRequest->status !== 'pending' || $lockedRequest->validation()->exists()) {
                    throw ValidationException::withMessages([
                        'outgoing' => "Permintaan {$lockedRequest->request_code} tidak dapat ditolak karena sudah divalidasi ({$lockedRequest->status}).",
                    ]);
                }

                OutgoingValidation::create([
                    'outgoing_request_id' => $lockedRequest->id,
                    'validated_by' => auth()->id(),
                    'status' => 'rejected',
                    'notes' => $validated['notes'],
                    'validated_at' => now(),
                ]);

                $lockedRequest->update([
                    'status' => 'rejected',
                ]);
            });
        } catch (ValidationException $e) {
            return redirect()
                ->route('outgoing.index')
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('outgoing.index')
            ->with('success', "Permintaan barang keluar {$outgoingRequest->request_code} ditolak tanpa mengubah stok.");
    }
}
