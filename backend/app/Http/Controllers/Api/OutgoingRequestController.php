<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\OutgoingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OutgoingRequestController extends Controller
{
    public function index()
    {
        $requests = OutgoingRequest::with([
            'department',
            'requester',
            'items.sparepart',
            'validation',
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $requests,
        ]);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat membuat permintaan.',
            ], 403);
        }

        $validated = $request->validate([
            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.sparepart_id' => [
                'required',
                'integer',
                'distinct',
                'exists:spareparts,id',
            ],
            'items.*.quantity_requested' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.notes' => [
                'nullable',
                'string',
            ],
        ]);

        return DB::transaction(function () use ($request, $validated) {
            foreach ($validated['items'] as $item) {
                $availableStock = Inventory::where(
                    'sparepart_id',
                    $item['sparepart_id']
                )->sum('quantity');

                if ($item['quantity_requested'] > $availableStock) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok sparepart tidak mencukupi.',
                        'sparepart_id' => $item['sparepart_id'],
                        'available_stock' => $availableStock,
                    ], 422);
                }
            }

            $outgoingRequest = OutgoingRequest::create([
                'request_code' => 'OUT-' . Str::uuid(),
                'department_id' => $validated['department_id'],
                'requested_by' => $request->user()->id,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $outgoingRequest->items()->create([
                    'sparepart_id' => $item['sparepart_id'],
                    'quantity_requested' => $item['quantity_requested'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Permintaan barang keluar berhasil dibuat.',
                'data' => $outgoingRequest->load([
                    'department',
                    'requester',
                    'items.sparepart',
                ]),
            ], 201);
        });
    }
}