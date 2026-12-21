<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IncomingGood;
use App\Models\IncomingRequestItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomingGoodController extends Controller
{
        public function store(Request $request)
        {
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya admin yang dapat mencatat penerimaan barang.',
                ], 403);
            }

            $validated = $request->validate([
            'incoming_request_item_id' => [
                'required',
                'integer',
                'exists:incoming_request_items,id',
            ],
            'quantity_received' => [
                'required',
                'integer',
                'min:1',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        return DB::transaction(function () use ($request, $validated) {
            $item = IncomingRequestItem::lockForUpdate()
                ->findOrFail($validated['incoming_request_item_id']);

            $totalReceived = IncomingGood::where(
                'incoming_request_item_id',
                $item->id
            )
                ->whereDoesntHave('validations', function ($query) {
                    $query->where('status', 'rejected');
                })
                ->sum('quantity_received');

            $remaining = $item->quantity_requested - $totalReceived;

            if ($validated['quantity_received'] > $remaining) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jumlah barang diterima melebihi sisa permintaan.',
                    'remaining_quantity' => $remaining,
                ], 422);
            }

            $incomingGood = IncomingGood::create([
                'incoming_request_item_id' => $item->id,
                'quantity_received' => $validated['quantity_received'],
                'received_by' => $request->user()->id,
                'received_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Barang masuk berhasil dicatat dan menunggu validasi.',
                'data' => $incomingGood,
            ], 201);
        });
    }
}