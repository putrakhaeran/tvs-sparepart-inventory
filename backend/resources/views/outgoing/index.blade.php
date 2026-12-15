<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar - TVS Sparepart Inventory</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f9;
            color: #333;
        }

        h1 {
            color: #1d3557;
            margin-bottom: 6px;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            text-decoration: none;
            background: #1d3557;
            color: #fff;
            padding: 9px 14px;
            border-radius: 6px;
            font-size: 14px;
        }

        .logout-button {
            background: #e02424;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 9px 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .content {
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 16px 0 20px;
        }

        .filter-form input,
        .filter-form select {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        .filter-form button,
        .reset-link {
            padding: 9px 14px;
            border-radius: 6px;
            border: none;
            background: #1d3557;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .reset-link {
            background: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #1d3557;
            color: #fff;
        }

        .item-list {
            margin: 0;
            padding-left: 18px;
        }

        .stock-hint {
            font-size: 12px;
            color: #475569;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #e2e8f0;
            color: #1e293b;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-issued {
            background: #dcfce7;
            color: #166534;
        }

        .btn-issue {
            background: #0f766e;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-issue:hover {
            background: #115e59;
        }

        .muted-text {
            color: #94a3b8;
            font-size: 13px;
        }

        .empty-data {
            text-align: center;
            color: #777;
            padding: 25px;
        }

        .pagination-wrap {
            margin-top: 18px;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <h1>Barang Keluar</h1>
            <p>Daftar permintaan dan pengeluaran sparepart TVS</p>
        </div>

        <div class="nav-actions">
            <a href="{{ route('outgoing.create') }}" class="nav-link">+ Ajukan Barang Keluar</a>
            <a href="{{ route('sparepart.index') }}" class="nav-link">Data Sparepart</a>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <span style="margin-right: 10px;">
                        {{ auth()->user()->name }}
                    </span>
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            @endauth
        </div>
    </div>

    <div class="content">
        <h2>Daftar Permintaan Barang Keluar</h2>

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

            <button type="submit">Filter</button>
            <a href="{{ route('outgoing.index') }}" class="reset-link">Reset</a>
        </form>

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
                    <th>Aksi</th>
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
                        <td>
                            @if ($statusLower === 'pending')
                                <form
                                    method="POST"
                                    action="{{ route('outgoing.issue', $reqItem) }}"
                                    onsubmit="return confirm('Keluarkan barang untuk {{ $reqItem->request_code }} dan kurangi stok?');"
                                >
                                    @csrf
                                    <button type="submit" class="btn-issue">Keluarkan Barang</button>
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

        <div class="pagination-wrap">
            {{ $outgoingRequests->links() }}
        </div>
    </div>

</body>
</html>