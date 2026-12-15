@extends('layouts.app')

@section('title', 'Dashboard Operasional — TVS Sparepart System')
@section('page-title', 'Dashboard Operasional')

@push('styles')
<style>
    .dashboard-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .dashboard-heading {
        font-size: 1.55rem;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.02em;
    }

    .dashboard-subheading {
        font-size: 0.84rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .search-box {
        position: relative;
        width: 100%;
        max-width: 320px;
    }

    .search-box svg {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: var(--text-muted);
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        height: 40px;
        padding: 0 0.9rem 0 2.45rem;
        background-color: var(--bg-card);
        color: #ffffff;
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        font-size: 0.83rem;
        outline: none;
        transition: border-color 0.15s ease;
    }

    .search-input::placeholder {
        color: var(--text-muted);
    }

    .search-input:focus {
        border-color: var(--accent-red);
    }

    /* Metric Grid */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.15rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        transition: border-color 0.15s ease, transform 0.15s ease;
    }

    .stat-card:hover {
        border-color: rgba(148, 163, 184, 0.35);
        transform: translateY(-1px);
    }

    .stat-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--text-secondary);
        text-transform: uppercase;
        margin-bottom: 0.45rem;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.1;
        margin-bottom: 0.35rem;
    }

    .stat-subtitle {
        font-size: 0.76rem;
        color: var(--text-muted);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-icon svg {
        width: 21px;
        height: 21px;
    }

    .badge-green { background-color: rgba(16, 185, 129, 0.16); color: #10b981; }
    .badge-blue { background-color: rgba(59, 130, 246, 0.16); color: #3b82f6; }
    .badge-amber { background-color: rgba(245, 158, 11, 0.16); color: #f59e0b; }
    .badge-red { background-color: rgba(239, 68, 68, 0.16); color: #ef4444; }
    .badge-rose { background-color: rgba(244, 63, 94, 0.16); color: #f43f5e; }

    .metrics-empty {
        display: none;
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.75rem;
        text-align: center;
        color: var(--text-secondary);
        font-size: 0.86rem;
        margin-bottom: 1.5rem;
    }

    /* Charts Grid */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .panel-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.25rem;
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .panel-title {
        font-size: 0.94rem;
        font-weight: 700;
        color: #ffffff;
    }

    .panel-subtitle {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .panel-pill {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.25rem 0.6rem;
        border-radius: 999px;
        background-color: rgba(148, 163, 184, 0.12);
        color: var(--text-secondary);
    }

    .chart-canvas-wrap {
        position: relative;
        height: 250px;
        width: 100%;
    }

    /* Tables Grid */
    .tables-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .data-table th {
        text-align: left;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--text-muted);
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    .data-table td {
        padding: 0.72rem 0.75rem;
        border-bottom: 1px solid rgba(30, 41, 59, 0.6);
        color: #e2e8f0;
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    .tag {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .tag-in { background-color: rgba(16, 185, 129, 0.16); color: #34d399; }
    .tag-out { background-color: rgba(59, 130, 246, 0.16); color: #60a5fa; }
    .tag-critical { background-color: rgba(239, 68, 68, 0.18); color: #f87171; }

    .empty-state {
        padding: 1.5rem 0.5rem;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.82rem;
    }

    @media (max-width: 1100px) {
        .metrics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .charts-grid,
        .tables-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .metrics-grid {
            grid-template-columns: 1fr;
        }

        .search-box {
            max-width: 100%;
        }
    }
</style>
@endpush

@section('content')
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-heading">Dashboard Operasional</h1>
            <p class="dashboard-subheading">
                Monitoring realtime stok sparepart PT TVS Company Indonesia
            </p>
        </div>

        <div class="search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
            <input
                id="metricSearchInput"
                type="search"
                class="search-input"
                placeholder="Cari metrik: stok, barang masuk, pending..."
                aria-label="Cari metrik dashboard"
            >
        </div>
    </div>

    <section id="metricsGrid" class="metrics-grid" aria-label="Ringkasan Statistik">
        <article class="stat-card" data-search="barang masuk diterima transaksi">
            <div>
                <div class="stat-label">Barang Masuk</div>
                <div class="stat-value">{{ number_format($metrics['incomingGoodsCount'], 0, ',', '.') }}</div>
                <div class="stat-subtitle">{{ number_format($metrics['incomingGoodsQuantity'], 0, ',', '.') }} unit diterima</div>
            </div>
            <div class="stat-icon badge-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                    <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                </svg>
            </div>
        </article>

        <article class="stat-card" data-search="barang keluar departemen permintaan">
            <div>
                <div class="stat-label">Barang Keluar</div>
                <div class="stat-value">{{ number_format($metrics['outgoingRequestsCount'], 0, ',', '.') }}</div>
                <div class="stat-subtitle">Total permintaan departemen</div>
            </div>
            <div class="stat-icon badge-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                </svg>
            </div>
        </article>

        <article class="stat-card" data-search="permintaan pending menunggu persetujuan">
            <div>
                <div class="stat-label">Permintaan Pending</div>
                <div class="stat-value">{{ number_format($metrics['pendingRequestsCount'], 0, ',', '.') }}</div>
                <div class="stat-subtitle">{{ $metrics['pendingIncomingCount'] }} masuk &middot; {{ $metrics['pendingOutgoingCount'] }} keluar</div>
            </div>
            <div class="stat-icon badge-amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
            </div>
        </article>

        <article class="stat-card" data-search="stok kritis restock minimum">
            <div>
                <div class="stat-label">Stok Kritis</div>
                <div class="stat-value">{{ number_format($metrics['lowStockCount'], 0, ',', '.') }}</div>
                <div class="stat-subtitle">Perlu restock segera</div>
            </div>
            <div class="stat-icon badge-red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                    <line x1="12" y1="9" x2="12" y2="13" />
                    <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
            </div>
        </article>

        <article class="stat-card" data-search="total jenis sparepart master supplier">
            <div>
                <div class="stat-label">Total Jenis Sparepart</div>
                <div class="stat-value">{{ number_format($metrics['totalSparepartTypes'], 0, ',', '.') }}</div>
                <div class="stat-subtitle">{{ $metrics['totalSuppliers'] }} supplier &middot; {{ $metrics['totalDepartments'] }} departemen</div>
            </div>
            <div class="stat-icon badge-rose">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    <path d="m3.3 7 8.7 5 8.7-5" />
                    <path d="M12 22V12" />
                </svg>
            </div>
        </article>

        <article class="stat-card" data-search="total stok semua sparepart gudang">
            <div>
                <div class="stat-label">Total Stok</div>
                <div class="stat-value">{{ number_format($metrics['totalStock'], 0, ',', '.') }}</div>
                <div class="stat-subtitle">Semua unit sparepart di gudang</div>
            </div>
            <div class="stat-icon badge-red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                </svg>
            </div>
        </article>
    </section>

    <div id="metricsEmpty" class="metrics-empty">
        Data metrik tidak ditemukan.
    </div>

    <section class="charts-grid" aria-label="Grafik Statistik Bulanan">
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Grafik Barang Masuk &amp; Keluar</h2>
                    <p class="panel-subtitle">Perbandingan volume transaksi 6 bulan terakhir</p>
                </div>
                <span class="panel-pill">6 Bulan</span>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="movementChart"></canvas>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Perkembangan Stok</h2>
                    <p class="panel-subtitle">Tren stok sparepart 6 bulan terakhir</p>
                </div>
                <span class="panel-pill">Tren</span>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="stockTrendChart"></canvas>
            </div>
        </div>
    </section>

    <section class="tables-grid" aria-label="Ringkasan Operasional">
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Daftar Stok Kritis</h2>
                    <p class="panel-subtitle">Sparepart dengan stok di bawah atau sama dengan batas minimum</p>
                </div>
                <span class="panel-pill">{{ $lowStockItems->count() }} item</span>
            </div>

            @if ($lowStockItems->isEmpty())
                <div class="empty-state">Semua stok sparepart saat ini dalam kondisi aman.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sparepart</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Min</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lowStockItems as $item)
                                <tr>
                                    <td>{{ $item->sparepart->name ?? '-' }}</td>
                                    <td>{{ $item->sparepart->category->name ?? '-' }}</td>
                                    <td><span class="tag tag-critical">{{ $item->quantity }}</span></td>
                                    <td>{{ $item->minimum_stock }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Transaksi Stok Terbaru</h2>
                    <p class="panel-subtitle">Riwayat keluar-masuk stok terkini</p>
                </div>
                <span class="panel-pill">{{ $recentTransactions->count() }} terbaru</span>
            </div>

            @if ($recentTransactions->isEmpty())
                <div class="empty-state">Belum ada riwayat transaksi stok yang tercatat.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sparepart</th>
                                <th>Tipe</th>
                                <th>Qty</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentTransactions as $tx)
                                @php
                                    $isIncoming = in_array(strtolower($tx->transaction_type), ['in', 'incoming', 'masuk'], true);
                                @endphp
                                <tr>
                                    <td>{{ $tx->inventory->sparepart->name ?? '-' }}</td>
                                    <td>
                                        <span class="tag {{ $isIncoming ? 'tag-in' : 'tag-out' }}">
                                            {{ $isIncoming ? 'Masuk' : 'Keluar' }}
                                        </span>
                                    </td>
                                    <td>{{ $tx->quantity }}</td>
                                    <td>{{ $tx->transaction_at?->format('d M H:i') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const searchInput = document.getElementById('metricSearchInput');
        const cards = Array.from(document.querySelectorAll('#metricsGrid .stat-card'));
        const emptyState = document.getElementById('metricsEmpty');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const text = (card.textContent + ' ' + (card.dataset.search || '')).toLowerCase();
                    const matches = query === '' || text.includes(query);
                    card.style.display = matches ? '' : 'none';
                    if (matches) {
                        visibleCount += 1;
                    }
                });

                emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            });
        }

        if (typeof Chart === 'undefined') {
            return;
        }

        const chartData = @json($chart);
        const gridColor = 'rgba(148, 163, 184, 0.12)';
        const tickColor = '#94a3b8';

        const movementCtx = document.getElementById('movementChart');
        if (movementCtx) {
            new Chart(movementCtx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: chartData.incoming,
                            backgroundColor: '#10b981',
                            borderRadius: 6,
                        },
                        {
                            label: 'Barang Keluar',
                            data: chartData.outgoing,
                            backgroundColor: '#3b82f6',
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#cbd5e1' } },
                    },
                    scales: {
                        x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                        y: { beginAtZero: true, ticks: { color: tickColor }, grid: { color: gridColor } },
                    },
                },
            });
        }

        const trendCtx = document.getElementById('stockTrendChart');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Total Stok',
                            data: chartData.stockTrend,
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.16)',
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#ef4444',
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#cbd5e1' } },
                    },
                    scales: {
                        x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                        y: { beginAtZero: true, ticks: { color: tickColor }, grid: { color: gridColor } },
                    },
                },
            });
        }
    })();
</script>
@endpush
