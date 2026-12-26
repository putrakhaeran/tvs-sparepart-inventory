@extends('layouts.app')

@section('title', 'Barang Masuk — TVS Sparepart System')
@section('page-title', 'Barang Masuk')

@push('styles')
<style>
    .incoming-stack {
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    .incoming-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-heading {
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -0.02em;
    }

    .page-subheading {
        font-size: 0.83rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.55rem 1rem;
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

    .btn-ui-green {
        background-color: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }

    .btn-ui-green:hover {
        background-color: #059669;
        border-color: #059669;
    }

    .btn-ui-blue {
        background-color: rgba(59, 130, 246, 0.18);
        border-color: rgba(59, 130, 246, 0.45);
        color: #93c5fd;
    }

    .btn-ui-blue:hover {
        background-color: #3b82f6;
        border-color: #3b82f6;
        color: #ffffff;
    }

    .btn-ui-danger-outline {
        background-color: rgba(239, 68, 68, 0.14);
        border-color: rgba(239, 68, 68, 0.45);
        color: #fca5a5;
    }

    .btn-ui-danger-outline:hover {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
        color: #ffffff;
    }

    .btn-ui-ghost {
        background-color: var(--bg-surface);
        color: var(--text-secondary);
    }

    .btn-ui-ghost:hover {
        color: #ffffff;
        background-color: rgba(255, 255, 255, 0.06);
    }

    .btn-sm {
        padding: 0.34rem 0.7rem;
        font-size: 0.74rem;
        border-radius: 7px;
    }

    .alert-box {
        border-radius: 10px;
        padding: 0.8rem 1rem;
        font-size: 0.83rem;
        line-height: 1.45;
    }

    .alert-box-success {
        background-color: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.4);
        color: #6ee7b7;
    }

    .alert-box-error {
        background-color: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    .alert-box ul {
        padding-left: 1.15rem;
    }

    /* Invoice Card List */
    .invoice-list {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }

    .invoice-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        overflow: hidden;
    }

    .invoice-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        cursor: pointer;
        user-select: none;
        list-style: none;
        transition: background-color 0.15s ease;
    }

    .invoice-summary::-webkit-details-marker {
        display: none;
    }

    .invoice-summary:hover {
        background-color: rgba(255, 255, 255, 0.025);
    }

    .invoice-summary-left {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
        min-width: 0;
    }

    .invoice-title-row {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }

    .invoice-no {
        font-size: 0.98rem;
        font-weight: 700;
        color: #ffffff;
    }

    .invoice-supplier {
        font-size: 0.84rem;
        font-weight: 500;
        color: #cbd5e1;
    }

    .invoice-meta {
        font-size: 0.74rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }

    .invoice-summary-right {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-shrink: 0;
    }

    .progress-wrap {
        width: 140px;
        text-align: right;
    }

    .progress-text {
        font-size: 0.73rem;
        color: var(--text-secondary);
        margin-bottom: 0.3rem;
    }

    .progress-track {
        height: 6px;
        width: 100%;
        background: var(--bg-surface);
        border-radius: 999px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 999px;
        background: #10b981;
    }

    .progress-fill.is-pending {
        background: #f59e0b;
    }

    .chevron-pill {
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--text-secondary);
        padding: 0.35rem 0.7rem;
        border-radius: 7px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-surface);
    }

    /* Expanded 2-column body */
    .invoice-body {
        border-top: 1px solid var(--border-subtle);
        padding: 1.15rem 1.25rem;
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
        gap: 1.15rem;
        background: rgba(9, 14, 26, 0.35);
    }

    .section-box {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .section-box-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .section-box-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .section-box-count {
        font-size: 0.72rem;
        color: var(--text-muted);
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8rem;
    }

    .items-table th {
        text-align: left;
        font-size: 0.67rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        padding: 0.45rem 0.5rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    .items-table td {
        padding: 0.6rem 0.5rem;
        border-bottom: 1px solid rgba(30, 41, 59, 0.55);
        color: #e2e8f0;
        vertical-align: middle;
    }

    .items-table tr:last-child td {
        border-bottom: none;
    }

    .receive-inline {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .dark-input,
    .dark-textarea {
        background-color: var(--bg-body);
        border: 1px solid var(--border-subtle);
        border-radius: 7px;
        color: #ffffff;
        font-family: inherit;
        font-size: 0.78rem;
        outline: none;
    }

    .dark-input {
        width: 68px;
        height: 30px;
        padding: 0 0.5rem;
    }

    .dark-textarea {
        width: 100%;
        padding: 0.45rem 0.6rem;
        resize: vertical;
        min-height: 50px;
    }

    .dark-input:focus,
    .dark-textarea:focus {
        border-color: var(--accent-red);
    }

    .history-scroll {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        max-height: 320px;
        overflow-y: auto;
        padding-right: 2px;
    }

    .history-item {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        padding: 0.7rem 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .history-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        font-size: 0.8rem;
    }

    .history-meta {
        font-size: 0.72rem;
        color: var(--text-muted);
        line-height: 1.4;
    }

    .btn-row {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-top: 0.35rem;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        font-size: 0.67rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        white-space: nowrap;
        background: rgba(148, 163, 184, 0.16);
        color: var(--text-primary);
    }

    .status-pending { background: rgba(245, 158, 11, 0.16); color: #fbbf24; }
    .status-completed { background: rgba(16, 185, 129, 0.16); color: #34d399; }
    .status-rejected { background: rgba(239, 68, 68, 0.16); color: #f87171; }

    .empty-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 2.5rem 1.25rem;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.86rem;
    }

    .pagination-box {
        margin-top: 0.5rem;
    }

    @media (max-width: 980px) {
        .invoice-body {
            grid-template-columns: 1fr;
        }

        .invoice-summary {
            flex-direction: column;
            align-items: flex-start;
        }

        .invoice-summary-right {
            width: 100%;
            justify-content: space-between;
        }

        .progress-wrap {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
    <div class="incoming-stack">
        <div class="incoming-header">
            <div>
                <h1 class="page-heading">Barang Masuk</h1>
                <p class="page-subheading">
                    Pengajuan faktur OCR, penerimaan fisik, dan validasi stok masuk TVS
                </p>
            </div>

            <a href="{{ route('incoming.ocr.create') }}" class="btn-ui btn-ui-primary">
                + Upload Faktur OCR
            </a>
        </div>

        @if (session('success'))
            <div class="alert-box alert-box-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-box alert-box-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="invoice-list">
            @forelse ($incomingRequests as $loopIndex => $req)
                @php
                    $statusLower = strtolower((string) $req->status);
                    $badgeClass = match ($statusLower) {
                        'pending' => 'status-pill status-pending',
                        'completed' => 'status-pill status-completed',
                        'rejected' => 'status-pill status-rejected',
                        default => 'status-pill',
                    };

                    $totalRequested = (int) $req->items->sum('quantity_requested');
                    $totalReceived = (int) $req->items->sum(function ($item) {
                        return $item->incomingGoods
                            ->filter(fn ($good) => ! $good->validations->contains('status', 'rejected'))
                            ->sum('quantity_received');
                    });
                    $progressPercent = $totalRequested > 0
                        ? min(100, (int) round(($totalReceived / $totalRequested) * 100))
                        : 0;

                    $allGoods = $req->items->flatMap(function ($item) {
                        return $item->incomingGoods->map(fn ($good) => [
                            'item' => $item,
                            'good' => $good,
                        ]);
                    });
                @endphp

                <details class="invoice-card" {{ $loopIndex === 0 ? 'open' : '' }}>
                    <summary class="invoice-summary">
                        <div class="invoice-summary-left">
                            <div class="invoice-title-row">
                                <span class="invoice-no">{{ $req->invoice_number ?: $req->request_code }}</span>
                                <span class="{{ $badgeClass }}">{{ strtoupper($req->status) }}</span>
                                <span class="invoice-supplier">{{ $req->supplier_name ?: ($req->supplier?->name ?? '-') }}</span>
                            </div>
                            <div class="invoice-meta">
                                <span>Tgl Faktur: {{ $req->invoice_date ? \Carbon\Carbon::parse($req->invoice_date)->format('d M Y') : '-' }}</span>
                                <span>&middot;</span>
                                <span>Diajukan: {{ $req->created_at?->format('d M Y') ?? '-' }}</span>
                                @if ($req->notes)
                                    <span>&middot;</span>
                                    <span>{{ $req->notes }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="invoice-summary-right">
                            <div class="progress-wrap">
                                <div class="progress-text">{{ $totalReceived }}/{{ $totalRequested }} diterima ({{ $req->items->count() }} item)</div>
                                <div class="progress-track">
                                    <div class="progress-fill {{ $statusLower === 'pending' ? 'is-pending' : '' }}" style="width: {{ $progressPercent }}%;"></div>
                                </div>
                            </div>
                            <span class="chevron-pill">Detail &amp; Aksi ▾</span>
                        </div>
                    </summary>

                    <div class="invoice-body">
                        {{-- Kolom Kiri: Daftar Sparepart & Form Terima --}}
                        <div class="section-box">
                            <div class="section-box-head">
                                <span class="section-box-title">Item Faktur &amp; Penerimaan</span>
                                <span class="section-box-count">{{ $req->items->count() }} sparepart</span>
                            </div>

                            <div style="overflow-x: auto;">
                                <table class="items-table">
                                    <thead>
                                        <tr>
                                            <th>Sparepart</th>
                                            <th>Diminta</th>
                                            <th>Diterima</th>
                                            <th>Penerimaan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($req->items as $item)
                                            @php
                                                $received = (int) $item->incomingGoods
                                                    ->filter(fn ($good) => ! $good->validations->contains('status', 'rejected'))
                                                    ->sum('quantity_received');
                                                $remaining = max(0, (int) $item->quantity_requested - $received);
                                            @endphp
                                            <tr>
                                                <td><strong>{{ $item->sparepart?->name ?? '-' }}</strong></td>
                                                <td>{{ $item->quantity_requested }} {{ $item->sparepart?->unit ?? 'pcs' }}</td>
                                                <td>{{ $received }} {{ $item->sparepart?->unit ?? 'pcs' }}</td>
                                                <td>
                                                    @if ($req->status === 'pending' && $remaining > 0)
                                                        <form method="POST" action="{{ route('incoming.receive') }}" class="receive-inline">
                                                            @csrf
                                                            <input type="hidden" name="incoming_request_item_id" value="{{ $item->id }}">
                                                            <input
                                                                type="number"
                                                                name="quantity_received"
                                                                min="1"
                                                                max="{{ $remaining }}"
                                                                value="{{ $remaining }}"
                                                                required
                                                                class="dark-input"
                                                                title="Sisa: {{ $remaining }}"
                                                            >
                                                            <button type="submit" class="btn-ui btn-ui-blue btn-sm">Terima</button>
                                                        </form>
                                                    @else
                                                        <span class="status-pill status-completed">Lengkap</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Riwayat Penerimaan & Validasi --}}
                        <div class="section-box">
                            <div class="section-box-head">
                                <span class="section-box-title">Riwayat &amp; Validasi Admin</span>
                                <span class="section-box-count">{{ $allGoods->count() }} catatan</span>
                            </div>

                            @if ($allGoods->isEmpty())
                                <div class="history-meta" style="padding: 1rem 0; text-align: center;">
                                    Belum ada penerimaan fisik yang dicatat untuk faktur ini.
                                </div>
                            @else
                                <div class="history-scroll">
                                    @foreach ($allGoods as $entry)
                                        @php
                                            $item = $entry['item'];
                                            $good = $entry['good'];
                                            $validation = $good->validations->first();
                                        @endphp
                                        <div class="history-item">
                                            <div class="history-top">
                                                <strong>{{ $item->sparepart?->name ?? '-' }} ({{ $good->quantity_received }} {{ $item->sparepart?->unit ?? 'pcs' }})</strong>
                                                @if (! $validation)
                                                    <span class="status-pill status-pending">MENUNGGU</span>
                                                @elseif ($validation->status === 'approved')
                                                    <span class="status-pill status-completed">APPROVED</span>
                                                @elseif ($validation->status === 'rejected')
                                                    <span class="status-pill status-rejected">REJECTED</span>
                                                @endif
                                            </div>

                                            @if (! $validation && $req->status === 'pending')
                                                <form method="POST" action="{{ route('incoming.validate') }}">
                                                    @csrf
                                                    <input type="hidden" name="incoming_good_id" value="{{ $good->id }}">
                                                    <input type="hidden" name="location" value="Gudang Utama">

                                                    <textarea
                                                        id="notes-{{ $good->id }}"
                                                        name="notes"
                                                        rows="2"
                                                        placeholder="Catatan validasi (opsional)..."
                                                        class="dark-textarea"
                                                    ></textarea>

                                                    <div class="btn-row">
                                                        <button type="submit" name="status" value="approved" class="btn-ui btn-ui-green btn-sm">
                                                            Approve
                                                        </button>
                                                        <button type="submit" name="status" value="rejected" class="btn-ui btn-ui-danger-outline btn-sm">
                                                            Reject
                                                        </button>
                                                    </div>
                                                </form>
                                            @elseif ($validation)
                                                <div class="history-meta">
                                                    {{ $validation->validated_at?->format('d M Y H:i') ?? '-' }}
                                                    @if ($validation->notes)
                                                        &middot; Catatan: {{ $validation->notes }}
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </details>
            @empty
                <div class="empty-card">
                    Belum ada pengajuan barang masuk. Klik <strong>+ Upload Faktur OCR</strong> untuk memulai.
                </div>
            @endforelse
        </div>

        <div class="pagination-box">
            {{ $incomingRequests->links() }}
        </div>
    </div>
@endsection
