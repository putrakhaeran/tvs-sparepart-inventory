<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OutgoingRequest;
use App\Models\OutgoingValidation;
use App\Models\Inventory;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OutgoingValidationController extends Controller
{
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $validated = $request->validate([
            'outgoing_request_id' => 'required|integer|exists:outgoing_requests,id',
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $validated) {

            $outgoing = OutgoingRequest::with('items')
                ->lockForUpdate()
                ->findOrFail($validated['outgoing_request_id']);

            if ($outgoing->status !== 'pending' ||
                $outgoing->validation()->exists()) {
                throw ValidationException::withMessages([
                    'outgoing_request_id' => [
                        'Permintaan sudah diproses.'
                    ],
                ]);
            }

            if ($validated['status'] === 'approved') {

                foreach ($outgoing->items as $item) {

                    $inventory = Inventory::where(
                        'sparepart_id',
                        $item->sparepart_id
                    )->lockForUpdate()->first();

                    if (!$inventory ||
                        $inventory->quantity < $item->quantity_requested) {

                        throw ValidationException::withMessages([
                            'stock' => [
                                'Stok sparepart tidak mencukupi.'
                            ],
                        ]);
                    }

                    $stockBefore = $inventory->quantity;

                    $inventory->quantity -= $item->quantity_requested;
                    $inventory->save();

                    StockTransaction::create([
                        'inventory_id' => $inventory->id,
                        'outgoing_request_item_id' => $item->id,
                        'transaction_type' => 'out',
                        'quantity' => $item->quantity_requested,
                        'stock_before' => $stockBefore,
                        'stock_after' => $inventory->quantity,
                        'performed_by' => $request->user()->id,
                        'transaction_at' => now(),
                        'notes' => $validated['notes'] ?? null,
                    ]);
                }
            }

            $validation = OutgoingValidation::create([
                'outgoing_request_id' => $outgoing->id,
                'validated_by' => $request->user()->id,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'validated_at' => now(),
            ]);

            $outgoing->update([
                'status' => $validated['status'] === 'approved'
                    ? 'issued'
                    : 'rejected',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Validasi barang keluar berhasil.',
                'data' => $validation->load('outgoingRequest.items'),
            ], 201);
        });
    }
}