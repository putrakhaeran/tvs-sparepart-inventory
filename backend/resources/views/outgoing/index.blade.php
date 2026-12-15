@extends('layouts.app')

@section('title', 'Barang Keluar — TVS Sparepart System')
@section('page-title', 'Barang Keluar')

@push('styles')
<style>
    .outgoing-stack {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .page-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-heading {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.3;
    }

    .page-subheading {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin-top: 0.2rem;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.55rem 0.95rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .btn-ui-primary {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
        color: #ffffff;
    }

    .btn-ui-primary:hover {
        background-color: var(--accent-red-hover);
        border-color: var(--accent-red-hover);
    }

    .btn-ui-ghost {
        background-color: var(--bg-card);
        color: var(--text-primary);
    }

    .btn-ui-ghost:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }

    .surface-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.15rem 1.25rem;
    }

    .tab-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        padding: 0.65rem 1rem;
    }

    .tab-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        background-color: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #fca5a5;
    }

    .alert-box {
        border-radius: 10px;
        padding: 0.8rem 1rem;
        font-size: 0.84rem;
    }

    .alert-box-success {
        background-color: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.35);
        color: #6ee7b7;
    }

    .alert-box-error {
        background-color: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #fca5a5;
    }

    .alert-box-error ul {
        padding-left: 1.15rem;
    }

    .outgoing-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.85fr) minmax(270px, 1fr);
        gap: 1rem;
        align-items: start;
    }

    .card-heading {
        font-size: 0.98rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.95rem;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .outgoing-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .outgoing-table th,
    .outgoing-table td {
        padding: 0.7rem 0.65rem;
        border-bottom: 1px solid var(--border-subtle);
        text-align: left;
        vertical-align: top;
    }

    .outgoing-table th {
        background-color: var(--bg-surface);
        color: var(--text-secondary);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .outgoing-table tbody tr:hover td {
        background-color: rgba(255, 255, 255, 0.025);
    }

    .detail-list {
        padding-left: 1.1rem;
        margin: 0;
    }

    .detail-list li + li {
        margin-top: 0.2rem;
    }

    .stock-meta {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .status-pill {
        display: inline-block;
        padding: 0.22rem 0.55rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        background-color: rgba(148, 163, 184, 0.16);
        color: var(--text-primary);
    }

    .status-pending {
        background-color: rgba(245, 158, 11, 0.16);
        color: #fcd34d;
    }

    .status-issued {
        background-color: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
    }

    .btn-approve {
        background-color: var(--accent-green);
        color: #052e16;
        border: none;
        border-radius: 7px;
        padding: 0.42rem 0.75rem;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        transition: filter 0.15s ease;
    }

    .btn-approve:hover {
        filter: brightness(1.08);
    }

    .muted-note {
        color: var(--text-muted);
        font-size: 0.78rem;
    }

    .empty-row {
        text-align: center !important;
        color: var(--text-secondary);
        padding: 1.6rem 0.75rem !important;
    }

    .filter-stack {
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }

    .filter-control {
        width: 100%;
        padding: 0.58rem 0.75rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background-color: var(--bg-body);
        color: var(--text-primary);
        font-size: 0.82rem;
    }

    .filter-control:focus {
        outline: none;
        border-color: var(--accent-red);
    }

    .filter-buttons {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.15rem;
    }

    .pagination-box {
        margin-top: 1rem;
    }

    .print-bar {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 960px) {
        .outgoing-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        .sidebar,
        .topbar,
        .sidebar-backdrop,
        .header-actions,
        .filter-column,
        .print-bar,
        .no-print {
            display: none !important;
        }

        body,
        .main-wrapper,
        .page-content,
        .surface-card,
        .tab-strip {
            background: #ffffff !important;
            color: #000000 !important;
            border-color: #cbd5e1 !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .outgoing-table th,
        .outgoing-table td {
            color: #000000 !important;
            border-color: #cbd5e1 !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="outgoing-stack">
        <div class="page-header-bar">
            <div>
                <h1 class="page-heading">Barang Keluar</h1>
                <p class="page-subheading">Daftar permintaan dan pengeluaran sparepart TVS</p>
            </div>

            <div class="header-actions">
                <a href="{{ route('outgoing.create') }}" class="btn-ui btn-ui-primary">+ Ajukan Barang Keluar</a>
                <a href="{{ route('sparepart.index') }}" class="btn-ui btn-ui-ghost">Data Sparepart</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-box alert-box-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-box alert-box-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="tab-strip">
            <span class="tab-chip">1. Permintaan</span>
            <span class="muted-note">Daftar Permintaan Barang Keluar</span>
        </div>

        <div class="outgoing-grid">
            <section class="surface-card">
                <h2 class="card-heading">Daftar Permintaan Barang Keluar</h2>

                <div class="table-wrap">
                    <table class="outgoing-table">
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
                                        'pending' => 'status-pill status-pending',
                                        'issued' => 'status-pill status-issued',
                                        default => 'status-pill',
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $outgoingRequests->firstItem() + $index }}</td>
                                    <td><strong>{{ $reqItem->request_code }}</strong></td>
                                    <td>{{ $reqItem->created_at?->format('d M Y') ?? '-' }}</td>
                                    <td>{{ $reqItem->department?->name ?? '-' }}</td>
                                    <td>
                                        @if ($reqItem->items->isNotEmpty())
                                            <ul class="detail-list">
                                                @foreach ($reqItem->items as $detail)
                                                    @php
                                                        $stokTersedia = (int) ($detail->sparepart?->inventories?->sum('quantity') ?? 0);
                                                    @endphp
                                                    <li>
                                                        {{ $detail->sparepart?->name ?? '-' }}
                                                        ({{ $detail->quantity_requested }} {{ $detail->sparepart?->unit ?? 'pcs' }})
                                                        <span class="stock-meta">- stok: {{ $stokTersedia }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span class="{{ $badgeClass }}">{{ strtoupper($reqItem->status) }}</span>
                                    </td>
                                    <td>{{ $reqItem->notes ?? '-' }}</td>
                                    <td class="no-print">
                                        @if ($statusLower === 'pending')
                                            <form
                                                method="POST"
                                                action="{{ route('outgoing.issue', $reqItem) }}"
                                                onsubmit="return confirm('Setujui dan keluarkan barang untuk {{ $reqItem->request_code }} serta kurangi stok?');"
                                            >
                                                @csrf
                                                <button type="submit" class="btn-approve">Setuju</button>
                                            </form>
                                        @else
                                            <span class="muted-note">Sudah diproses</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty-row">
                                        Belum ada data permintaan barang keluar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-box">
                    {{ $outgoingRequests->links() }}
                </div>
            </section>

            <aside class="surface-card filter-column">
                <h2 class="card-heading">Filter</h2>

                <form method="GET" action="{{ route('outgoing.index') }}" class="filter-stack">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari kode / departemen / sparepart..."
                        class="filter-control"
                    >

                    <select name="status" class="filter-control">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected($status === 'pending')>Pending</option>
                        <option value="approved" @selected($status === 'approved')>Approved</option>
                        <option value="issued" @selected($status === 'issued')>Issued</option>
                        <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                    </select>

                    <div class="filter-buttons">
                        <button type="submit" class="btn-ui btn-ui-primary" style="flex: 1;">Filter</button>
                        <a href="{{ route('outgoing.index') }}" class="btn-ui btn-ui-ghost">Reset</a>
                    </div>
                </form>
            </aside>
        </div>

        <div class="print-bar">
            <button type="button" onclick="window.print()" class="btn-ui btn-ui-ghost">Cetak</button>
        </div>
    </div>
@endsection