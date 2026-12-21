@extends('layouts.app')

@section('title', 'Data Sparepart — TVS Sparepart System')
@section('page-title', 'Data Sparepart')

@push('styles')
<style>
    .sparepart-stack {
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

    .sparepart-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .sparepart-table th,
    .sparepart-table td {
        padding: 0.72rem 0.7rem;
        border-bottom: 1px solid var(--border-subtle);
        text-align: left;
        vertical-align: middle;
    }

    .sparepart-table th {
        background-color: var(--bg-surface);
        color: var(--text-secondary);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .sparepart-table tbody tr:hover td {
        background-color: rgba(255, 255, 255, 0.025);
    }

    .code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .unit-pill {
        display: inline-block;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        background-color: rgba(148, 163, 184, 0.14);
        color: var(--text-secondary);
    }

    .empty-row {
        text-align: center !important;
        color: var(--text-secondary);
        padding: 1.6rem 0.75rem !important;
    }
</style>
@endpush

@section('content')
    <div class="sparepart-stack">
        <div class="page-header-bar">
            <div>
                <h1 class="page-heading">TVS Sparepart Inventory</h1>
                <p class="page-subheading">Sistem Pencatatan Stok Sparepart</p>
            </div>

            <a href="{{ route('outgoing.index') }}" class="btn-ui btn-ui-ghost">Barang Keluar</a>
        </div>

        <section class="surface-card">
            <h2 class="card-heading">Daftar Sparepart</h2>

            <div class="table-wrap">
                <table class="sparepart-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Sparepart</th>
                            <th>Nama Sparepart</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($spareparts ?? [] as $index => $item)
                            <tr>
                                <td>{{ method_exists($spareparts, 'firstItem') ? $spareparts->firstItem() + $index : $index + 1 }}</td>
                                <td><span class="code-badge">{{ $item->part_number ?? '-' }}</span></td>
                                <td><strong>{{ $item->name ?? '-' }}</strong></td>
                                <td>{{ $item->category?->name ?? $item->category ?? '-' }}</td>
                                <td><span class="unit-pill">{{ $item->unit ?? '-' }}</span></td>
                                <td>
                                    <strong>{{ $item->inventories->sum('quantity') }} {{ $item->unit }}</strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                               <td colspan="6" class="empty-row">
                                    Belum ada data sparepart.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection