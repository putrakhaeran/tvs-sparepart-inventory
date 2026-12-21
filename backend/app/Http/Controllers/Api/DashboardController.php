<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\IncomingGood;
use App\Models\IncomingRequest;
use App\Models\Inventory;
use App\Models\OutgoingRequest;
use App\Models\Sparepart;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $metrics = [
            'totalSparepartTypes' => Sparepart::count(),
            'totalStock' => (int) Inventory::sum('quantity'),

            'lowStockCount' => Inventory::whereColumn(
                'quantity',
                '<=',
                'minimum_stock'
            )->count(),

            'incomingGoodsCount' => IncomingGood::count(),
            'incomingGoodsQuantity' => (int) IncomingGood::sum(
                'quantity_received'
            ),

            'outgoingRequestsCount' => OutgoingRequest::count(),

            'pendingIncomingCount' => IncomingRequest::where(
                'status',
                'pending'
            )->count(),

            'pendingOutgoingCount' => OutgoingRequest::where(
                'status',
                'pending'
            )->count(),

            'totalSuppliers' => Supplier::count(),
            'totalDepartments' => Department::count(),
        ];

        $metrics['pendingRequestsCount'] =
            $metrics['pendingIncomingCount'] +
            $metrics['pendingOutgoingCount'];

        $months = collect(range(5, 0))->map(
            fn (int $offset): Carbon =>
                now()->startOfMonth()->subMonths($offset)
        );

        $periodStart = $months->first()->copy()->startOfMonth();

        $transactions = StockTransaction::query()
            ->where('transaction_at', '>=', $periodStart)
            ->orderBy('transaction_at')
            ->get([
                'transaction_type',
                'quantity',
                'stock_after',
                'transaction_at',
            ]);

        $chart = [
            'labels' => [],
            'incoming' => [],
            'outgoing' => [],
        ];

        foreach ($months as $month) {
            $monthTransactions = $transactions->filter(
                fn (StockTransaction $tx): bool =>
                    $tx->transaction_at?->format('Y-m') ===
                    $month->format('Y-m')
            );

            $chart['labels'][] = $month->format('M Y');

            $chart['incoming'][] = (int) $monthTransactions
                ->where('transaction_type', 'in')
                ->sum('quantity');

            $chart['outgoing'][] = (int) $monthTransactions
                ->where('transaction_type', 'out')
                ->sum('quantity');
        }

        $lowStockItems = Inventory::query()
            ->with(['sparepart.category'])
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->orderBy('quantity')
            ->limit(5)
            ->get();

        $recentTransactions = StockTransaction::query()
            ->with(['inventory.sparepart', 'performer'])
            ->latest('transaction_at')
            ->limit(6)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard berhasil diambil.',
            'metrics' => $metrics,
            'chart' => $chart,
            'lowStockItems' => $lowStockItems,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}