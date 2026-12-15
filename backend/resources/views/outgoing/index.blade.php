<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar - TVS Sparepart Inventory</title>

    <style>
        :root {
            --bg-main: #090d16;
            --bg-surface: #0f172a;
            --bg-card: #111b2e;
            --bg-hover: #17233b;
            --border: rgba(148, 163, 184, 0.16);
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --accent-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-amber: #f59e0b;
            --accent-red: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            padding: 20px 14px;
            flex-shrink: 0;
        }

        .brand {
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.4px;
            padding: 6px 10px 18px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 14px;
        }

        .brand span {
            display: block;
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 400;
            margin-top: 2px;
        }

        .nav-link {
            display: block;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .nav-link:hover {
            background: var(--bg-hover);
            color: var(--text-main);
        }

        .nav-link.active {
            background: rgba(59, 130, 246, 0.16);
            color: #93c5fd;
            font-weight: 600;
        }

        /* Main Area */
        .main-wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .topbar h1 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-main);
        }

        .topbar p {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--accent-blue);
            color: #fff;
        }

        .btn-outline {
            background: transparent;
            border-color: var(--border);
            color: var(--text-main);
        }

        .btn-outline:hover {
            background: var(--bg-hover);
        }

        .logout-button {
            background: var(--accent-red);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .content-wrap {
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Tab 1. Permintaan */
        .tab-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
        }

        .tab-pill {
            background: rgba(16, 185, 129, 0.15);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Split Layout: Daftar kiri, Filter kanan */
        .split-grid {
            display: grid;
            grid-template-columns: 1.8fr 1fr;
            gap: 16px;
            align-items: start;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
        }

        .card h2 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 14px;
            color: var(--text-main);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #a7f3d0;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .filter-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg-main);
            color: var(--text-main);
            font-size: 13px;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            margin-top: 2px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 11px 10px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--bg-surface);
            color: var(--text-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        .item-list {
            margin: 0;
            padding-left: 18px;
        }

        .stock-hint {
            font-size: 12px;
            color: var(--text-muted);
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: rgba(148, 163, 184, 0.16);
            color: var(--text-main);
        }

        .badge-pending {
            background: rgba(245, 158, 11, 0.16);
            color: #fcd34d;
        }

        .badge-issued {
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
        }

        .btn-issue {
            background: var(--accent-green);
            color: #052e16;
            border: none;
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-issue:hover {
            filter: brightness(1.06);
        }

        .muted-text {
            color: var(--text-muted);
            font-size: 12px;
        }

        .empty-data {
            text-align: center;
            color: var(--text-muted);
            padding: 25px;
        }

        .pagination-wrap {
            margin-top: 16px;
        }

        .footer-actions {
            display: flex;
            justify-content: flex-end;
        }

        @media (max-width: 960px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .split-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            .sidebar,
            .nav-actions,
            .filter-panel,
            .footer-actions,
            .no-print {
                display: none !important;
            }

            body,
            .card,
            .tab-bar {
                background: #fff !important;
                color: #000 !important;
                border-color: #ccc !important;
            }

            th,
            td {
                color: #000 !important;
                border-color: #ccc !important;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="brand">
            SPAREPART TVS
            <span>Inventory &amp; Gudang</span>
        </div>
        <a href="{{ route('sparepart.index') }}" class="nav-link">Data Sparepart</a>
        <a href="{{ route('outgoing.index') }}" class="nav-link active">Barang Keluar</a>
    </aside>

    <div class="main-wrap">
        <div class="top-bar topbar">
            <div>
                <h1>Barang Keluar</h1>
                <p>Daftar permintaan dan pengeluaran sparepart TVS</p>
            </div>

            <div class="nav-actions">
                <a href="{{ route('outgoing.create') }}" class="btn btn-primary">+ Ajukan Barang Keluar</a>
                <a href="{{ route('sparepart.index') }}" class="btn btn-outline">Data Sparepart</a>

                @auth
                    <form method="POST" action="{{ route('logout') }}" style="display:flex; align-items:center; gap:8px;">
                        @csrf
                        <span style="font-size:13px; color:var(--text-muted);">
                            {{ auth()->user()->name }}
                        </span>
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                @endauth
            </div>
        </div>

        <div class="content-wrap">
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="tab-bar">
                <div class="tab-pill">1. Permintaan</div>
                <span class="muted-text">Daftar Permintaan Barang Keluar</span>
            </div>

            <div class="split-grid">
                <div class="card content">
                    <h2>Daftar Permintaan Barang Keluar</h2>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Departemen</th>
                                    <th>Sparepart &amp; Jumlah</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th class="no-print">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($outgoingRequests as $index => $reqItem)
                                    @php
                                        $statusLower = strtolower((string) $reqItem->status);
                                        $badgeClass = match ($statusLower) {
                                            'pending' => 'badge badge-pending',
                                            'issued' => 'badge badge-issued',
                                            default => 'badge',
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $outgoingRequests->firstItem() + $index }}</td>
                                        <td><strong>{{ $reqItem->request_code }}</strong></td>
                                        <td>{{ $reqItem->created_at?->format('d M Y') ?? '-' }}</td>
                                        <td>{{ $reqItem->department?->name ?? '-' }}</td>
                                        <td>
                                            @if ($reqItem->items->isNotEmpty())
                                                <ul class="item-list">
                                                    @foreach ($reqItem->items as $detail)
                                                        @php
                                                            $stokTersedia = (int) ($detail->sparepart?->inventories?->sum('quantity') ?? 0);
                                                        @endphp
                                                        <li>
                                                            {{ $detail->sparepart?->name ?? '-' }}
                                                            ({{ $detail->quantity_requested }} {{ $detail->sparepart?->unit ?? 'pcs' }})
                                                            <span class="stock-hint">- stok: {{ $stokTersedia }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td><span class="{{ $badgeClass }}">{{ strtoupper($reqItem->status) }}</span></td>
                                        <td>{{ $reqItem->notes ?? '-' }}</td>
                                        <td class="no-print">
                                            @if ($statusLower === 'pending')
                                                <form
                                                    method="POST"
                                                    action="{{ route('outgoing.issue', $reqItem) }}"
                                                    onsubmit="return confirm('Setujui dan keluarkan barang untuk {{ $reqItem->request_code }} serta kurangi stok?');"
                                                >
                                                    @csrf
                                                    <button type="submit" class="btn-issue">Setuju</button>
                                                </form>
                                            @else
                                                <span class="muted-text">Sudah diproses</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="empty-data">
                                            Belum ada data permintaan barang keluar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrap">
                        {{ $outgoingRequests->links() }}
                    </div>
                </div>

                <div class="card filter-panel">
                    <h2>Filter</h2>
                    <form method="GET" action="{{ route('outgoing.index') }}" class="filter-form">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari kode / departemen / sparepart..."
                        >

                        <select name="status">
                            <option value="">Semua Status</option>
                            <option value="pending" @selected($status === 'pending')>Pending</option>
                            <option value="approved" @selected($status === 'approved')>Approved</option>
                            <option value="issued" @selected($status === 'issued')>Issued</option>
                            <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                        </select>

                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary" style="flex:1;">Filter</button>
                            <a href="{{ route('outgoing.index') }}" class="btn btn-outline">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="footer-actions">
                <button type="button" onclick="window.print()" class="btn btn-outline">Cetak</button>
            </div>
        </div>
    </div>

</body>
</html>