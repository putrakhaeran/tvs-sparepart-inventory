<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\IncomingGood;
use App\Models\IncomingRequest;
use App\Models\Inventory;
use App\Models\OutgoingRequest;
use App\Models\Sparepart;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the operational dashboard with live inventory metrics and charts.
     */
    public function index(): View
    {
        $totalSparepartTypes = Sparepart::query()->count();
        $totalStock = (int) Inventory::query()->sum('quantity');
        $lowStockCount = Inventory::query()
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->count();

        $incomingGoodsCount = IncomingGood::query()->count();
        $incomingGoodsQuantity = (int) IncomingGood::query()->sum('quantity_received');

        $outgoingRequestsCount = OutgoingRequest::query()->count();
        $pendingIncomingCount = IncomingRequest::query()
            ->where('status', 'pending')
            ->count();
        $pendingOutgoingCount = OutgoingRequest::query()
            ->where('status', 'pending')
            ->count();
        $pendingRequestsCount = $pendingIncomingCount + $pendingOutgoingCount;

        $totalSuppliers = Supplier::query()->count();
        $totalDepartments = Department::query()->count();

        $months = collect(range(5, 0))->map(
            fn (int $offset): Carbon => now()->startOfMonth()->subMonths($offset),
        );

        $periodStart = $months->first()->copy()->startOfMonth();

        $transactions = StockTransaction::query()
            ->where('transaction_at', '>=', $periodStart)
            ->orderBy('transaction_at')
            ->get(['transaction_type', 'quantity', 'stock_after', 'transaction_at']);

        $chartLabels = [];
        $chartIncoming = [];
        $chartOutgoing = [];
        $chartStockTrend = [];

        foreach ($months as $month) {
            $monthKey = $month->format('Y-m');
            $monthTransactions = $transactions->filter(
                fn (StockTransaction $tx): bool => $tx->transaction_at?->format('Y-m') === $monthKey,
            );

            $inQty = (int) $monthTransactions
                ->filter(fn (StockTransaction $tx): bool => in_array(strtolower($tx->transaction_type), ['in', 'incoming', 'masuk'], true))
                ->sum('quantity');

            $outQty = (int) $monthTransactions
                ->filter(fn (StockTransaction $tx): bool => in_array(strtolower($tx->transaction_type), ['out', 'outgoing', 'keluar'], true))
                ->sum('quantity');

            $lastStockAfter = $monthTransactions->last()?->stock_after;

            $chartLabels[] = $month->translatedFormat('M Y');
            $chartIncoming[] = $inQty;
            $chartOutgoing[] = $outQty;
            $chartStockTrend[] = $lastStockAfter !== null ? (int) $lastStockAfter : $totalStock;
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

        return view('dashboard.index', [
            'metrics' => [
                'totalSparepartTypes' => $totalSparepartTypes,
                'totalStock' => $totalStock,
                'lowStockCount' => $lowStockCount,
                'incomingGoodsCount' => $incomingGoodsCount,
                'incomingGoodsQuantity' => $incomingGoodsQuantity,
                'outgoingRequestsCount' => $outgoingRequestsCount,
                'pendingRequestsCount' => $pendingRequestsCount,
                'pendingIncomingCount' => $pendingIncomingCount,
                'pendingOutgoingCount' => $pendingOutgoingCount,
                'totalSuppliers' => $totalSuppliers,
                'totalDepartments' => $totalDepartments,
            ],
            'chart' => [
                'labels' => $chartLabels,
                'incoming' => $chartIncoming,
                'outgoing' => $chartOutgoing,
                'stockTrend' => $chartStockTrend,
            ],
            'lowStockItems' => $lowStockItems,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
