<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Inventory;
use App\Models\OutgoingRequest;
use App\Models\OutgoingRequestItem;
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

        return view('outgoing.index', compact('outgoingRequests', 'search', 'status'));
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
        ]);

        DB::transaction(function () use ($validated) {
            $requestCode = 'OUT-' . now()->format('Ymd-His') . '-' . strtoupper(Str::random(3));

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

    public function issue(OutgoingRequest $outgoingRequest): RedirectResponse
    {
        try {
            DB::transaction(function () use ($outgoingRequest) {
                $lockedRequest = OutgoingRequest::with('items.sparepart')
                    ->whereKey($outgoingRequest->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedRequest->status !== 'pending') {
                    throw ValidationException::withMessages([
                        'outgoing' => "Permintaan {$lockedRequest->request_code} tidak dapat diproses karena statusnya sudah {$lockedRequest->status}.",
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
                            'notes' => $item->notes ?: ($lockedRequest->notes ?: "Pengeluaran barang {$lockedRequest->request_code}"),
                        ]);

                        $remainingToDeduct -= $deductQty;
                    }
                }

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
            ->with('success', "Barang keluar {$outgoingRequest->request_code} berhasil divalidasi, stok diperbarui, dan mutasi tercatat.");
    }
}