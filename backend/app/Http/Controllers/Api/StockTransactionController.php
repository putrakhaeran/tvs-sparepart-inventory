<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class StockTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = StockTransaction::with([
            'inventory.sparepart',
            'incomingGood',
            'outgoingRequestItem',
            'performer',
        ]);

        if ($request->filled('transaction_type')) {
            $query->where(
                'transaction_type',
                $request->transaction_type
            );
        }

        if ($request->filled('inventory_id')) {
            $query->where(
                'inventory_id',
                $request->inventory_id
            );
        }

        $transactions = $query
            ->orderByDesc('transaction_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat transaksi stok berhasil diambil.',
            'total' => $transactions->count(),
            'data' => $transactions,
        ], 200);
    }

    public function show($id)
    {
        $transaction = StockTransaction::with([
            'inventory.sparepart',
            'incomingGood',
            'outgoingRequestItem',
            'performer',
        ])->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi stok tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi stok berhasil diambil.',
            'data' => $transaction,
        ], 200);
    }
}