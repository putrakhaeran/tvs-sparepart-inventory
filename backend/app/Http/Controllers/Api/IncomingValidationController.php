<?php

namespace App\Http\Controllers\Api;

use App\Models\IncomingRequest;
use App\Http\Controllers\Controller;
use App\Models\IncomingGood;
use App\Models\IncomingValidation;
use App\Models\Inventory;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomingValidationController extends Controller
{
    public function store(Request $request)
    {
         if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat melakukan validasi.',
            ], 403);
        }
        $validated = $request->validate([
            'incoming_good_id' => [
                'required',
                'integer',
                'exists:incoming_goods,id',
            ],
            'status' => [
                'required',
                'in:approved,rejected',
            ],
            'location' => [
                'nullable',
                'string',
                'max:255',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $incomingGood = IncomingGood::lockForUpdate()
                ->findOrFail($validated['incoming_good_id']);

            $alreadyValidated = IncomingValidation::where(
                'incoming_good_id',
                $incomingGood->id
            )->exists();

            if ($alreadyValidated) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barang masuk sudah divalidasi.',
                ], 422);
            }

            $validation = IncomingValidation::create([
                'incoming_good_id' => $incomingGood->id,
                'validated_by' => $request->user()->id,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'validated_at' => now(),
            ]);

            if ($validated['status'] === 'approved') {
                $item = $incomingGood->incomingRequestItem;

                $location = $validated['location'] ?? 'Gudang Utama';

                $inventory = Inventory::firstOrCreate(
                    [
                        'sparepart_id' => $item->sparepart_id,
                        'location' => $location,
                    ],
                    [
                        'quantity' => 0,
                        'minimum_stock' => 0,
                    ]
                );

                $inventory = Inventory::lockForUpdate()
                    ->findOrFail($inventory->id);

                $stockBefore = $inventory->quantity;
                $stockAfter = $stockBefore
                    + $incomingGood->quantity_received;

                $inventory->update([
                    'quantity' => $stockAfter,
                ]);

                StockTransaction::create([
                    'inventory_id' => $inventory->id,
                    'incoming_good_id' => $incomingGood->id,
                    'transaction_type' => 'in',
                    'quantity' => $incomingGood->quantity_received,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'performed_by' => $request->user()->id,
                    'transaction_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                ]);

                $incomingRequest = IncomingRequest::lockForUpdate()
                    ->findOrFail($item->incoming_request_id);

                $allItemsCompleted = $incomingRequest->items()
                    ->get()
                    ->every(function ($requestItem) {
                        $approvedQuantity = $requestItem->incomingGoods()
                            ->whereHas('validations', function ($query) {
                                $query->where('status', 'approved');
                            })
                            ->sum('quantity_received');

                        return $approvedQuantity >= $requestItem->quantity_requested;
                    });

                $incomingRequest->update([
                    'status' => $allItemsCompleted ? 'completed' : 'pending',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Validasi barang masuk berhasil disimpan.',
                'data' => $validation,
            ], 201);
        });
    }
}