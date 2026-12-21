<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IncomingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IncomingRequestController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Hanya admin yang dapat melihat pengajuan.',
            ], 403);
        }

        $incomingRequests = IncomingRequest::with([
            'supplier',
            'requester:id,name,username',
            'items.sparepart',
            'items.incomingGoods.receiver',
            'items.incomingGoods.validations.validator',
        ])
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengajuan barang masuk berhasil diambil.',
            'data' => $incomingRequests,
        ], 200);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Hanya admin yang dapat membuat pengajuan.',
            ], 403);
        }

        $validated = $request->validate([
            'supplier_id' => 'required|integer|exists:suppliers,id',
            'invoice_number' => 'nullable|string|max:255',
            'invoice_date' => 'nullable|date_format:Y-m-d',
            'notes' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.sparepart_id' => 'required|integer|distinct|exists:spareparts,id',
            'items.*.quantity_requested' => 'required|integer|min:1',
            'items.*.unit_price' => 'nullable|numeric|min:0|max:9999999999999.99',
            'items.*.notes' => 'nullable|string',
        ]);

        $incomingRequest = DB::transaction(function () use ($validated, $request) {
            $incomingRequest = IncomingRequest::create([
                'request_code' => 'IN-' . Str::uuid(),
                'supplier_id' => $validated['supplier_id'],
                'requested_by' => $request->user()->id,
                'invoice_number' => $validated['invoice_number'] ?? null,
                'invoice_date' => $validated['invoice_date'] ?? null,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $incomingRequest->items()->create([
                    'sparepart_id' => $item['sparepart_id'],
                    'quantity_requested' => $item['quantity_requested'],
                    'unit_price' => $item['unit_price'] ?? null,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return $incomingRequest->load([
                'supplier',
                'requester:id,name,username',
                'items.sparepart',
                'items.incomingGoods.receiver',
                'items.incomingGoods.validations.validator',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan barang masuk berhasil disimpan.',
            'data' => $incomingRequest,
        ], 201);
    }
}