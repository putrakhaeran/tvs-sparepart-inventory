@extends('layouts.app')

@section('title', 'Barang Masuk - TVS Sparepart System')
@section('page-title', 'Barang Masuk')

@push('styles')
<style>
    .incoming-stack {
        display: flex;
        flex-direction: column;
        gap: 1.1rem;
    }

    .incoming-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-heading {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .page-subheading {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin: 0.25rem 0 0;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
    }

    @media (max-width: 980px) {
        .kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 0.9rem 1.05rem;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .kpi-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-secondary);
    }

    .kpi-value {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.2;
    }

    .kpi-value.pending { color: #fcd34d; }
    .kpi-value.waiting { color: #93c5fd; }
    .kpi-value.completed { color: #6ee7b7; }

    .surface-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.1rem 1.2rem;
    }

    .card-heading-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .card-heading {
        font-size: 0.98rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .request-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .request-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        overflow: hidden;
    }

    .request-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding: 0.85rem 1rem;
        background: rgba(255, 255, 255, 0.02);
        border-bottom: 1px solid var(--border-subtle);
    }

    .request-identity {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }

    .row-number {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: rgba(148, 163, 184, 0.14);
        color: var(--text-secondary);
        font-size: 0.72rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .code-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.22rem 0.55rem;
        border-radius: 6px;
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        color: var(--text-primary);
        white-space: nowrap;
        max-width: 240px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .invoice-chip {
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0.22rem 0.55rem;
        border-radius: 6px;
        background: rgba(220, 38, 38, 0.12);
        border: 1px solid rgba(220, 38, 38, 0.35);
        color: #fca5a5;
        white-space: nowrap;
    }

    .request-meta-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    @media (max-width: 900px) {
        .request-meta-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 0.18rem;
    }

    .meta-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-secondary);
    }

    .meta-value {
        font-size: 0.82rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .request-body-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 1rem;
        padding: 0.95rem 1rem;
    }

    @media (max-width: 960px) {
        .request-body-grid {
            grid-template-columns: 1fr;
        }
    }

    .panel-box {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .panel-title {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-secondary);
        margin: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .item-summary-list {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .item-summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.6rem;
        padding: 0.45rem 0.6rem;
        border-radius: 8px;
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        font-size: 0.8rem;
    }

    .item-name {
        color: var(--text-primary);
        font-weight: 600;
    }

    .item-qty {
        color: var(--text-secondary);
        font-size: 0.76rem;
        white-space: nowrap;
    }

    .receive-form {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
        padding: 0.6rem 0.7rem;
        border: 1px dashed var(--border-subtle);
        border-radius: 8px;
        background: var(--bg-surface);
    }

    .receive-info {
        display: flex;
        flex-direction: column;
        gap: 0.12rem;
    }

    .receive-row {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .receive-input {
        width: 78px;
        padding: 0.38rem 0.5rem;
        border-radius: 6px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-card);
        color: var(--text-primary);
        font-size: 0.8rem;
    }

    .validation-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 0.65rem;
    }

    .validation-card {
        padding: 0.72rem;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        background: var(--bg-surface);
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .validation-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.5rem;
    }

    .validation-textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 0.45rem 0.55rem;
        border-radius: 6px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-card);
        color: var(--text-primary);
        font-size: 0.78rem;
        resize: vertical;
    }

    .validation-actions {
        display: flex;
        gap: 0.4rem;
        flex-wrap: wrap;
    }

    .status-pill {
        display: inline-block;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 700;
        background: rgba(148, 163, 184, 0.16);
        color: var(--text-primary);
        white-space: nowrap;
    }

    .status-pending {
        background: rgba(245, 158, 11, 0.16);
        color: #fcd34d;
    }

    .status-completed {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
    }

    .status-rejected {
        background: #dc2626;
        color: #ffffff;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.44rem 0.8rem;
        border-radius: 8px;
        border: none;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        color: #ffffff;
        white-space: nowrap;
    }

    .btn-primary { background: #dc2626; }
    .btn-primary:hover { background: #b91c1c; }
    .btn-approve { background: #16a34a; }
    .btn-approve:hover { background: #15803d; }
    .btn-reject { background: #dc2626; }
    .btn-reject:hover { background: #b91c1c; }

    .meta-note {
        margin: 0;
        font-size: 0.74rem;
        color: var(--text-secondary);
        line-height: 1.35;
    }

    .empty-state {
        text-align: center;
        color: var(--text-secondary);
        padding: 2rem 1rem;
        border: 1px dashed var(--border-subtle);
        border-radius: 10px;
        font-size: 0.84rem;
    }

    .alert-banner {
        padding: 0.8rem 1rem;
        border-radius: 8px;
        font-size: 0.82rem;
    }

    .alert-success {
        border: 1px solid #16a34a;
        color: #6ee7b7;
        background: rgba(22, 163, 74, 0.12);
    }

    .alert-error {
        border: 1px solid #ef4444;
        color: #fca5a5;
        background: rgba(239, 68, 68, 0.12);
    }

    .pagination-box {
        margin-top: 1rem;
    }
</style>
@endpush

@section('content')
    @php
        $totalOnPage = $incomingRequests->count();
        $pendingCount = $incomingRequests->filter(fn($r) => strtolower((string) $r->status) === 'pending')->count();
        $completedCount = $incomingRequests->filter(fn($r) => strtolower((string) $r->status) === 'completed')->count();
        $waitingValidationCount = $incomingRequests->sum(function ($r) {
            return $r->items->sum(function ($item) {
                return $item->incomingGoods->filter(fn($g) => $g->validations->isEmpty())->count();
            });
        });
    @endphp

    <div class="incoming-stack">
        <div class="incoming-header">
            <div>
                <h1 class="page-heading">Barang Masuk</h1>
                <p class="page-subheading">
                    Daftar pengajuan dan penerimaan sparepart TVS
                </p>
            </div>

            <a href="{{ route('incoming.ocr.create') }}" class="btn-ui btn-primary">
                Upload Faktur OCR
            </a>
        </div>

        @if (session('success'))
            <div class="alert-banner alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-banner alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="kpi-grid">
            <div class="kpi-card">
                <span class="kpi-label">Pengajuan (Halaman Ini)</span>
                <span class="kpi-value">{{ $totalOnPage }}</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Pending</span>
                <span class="kpi-value pending">{{ $pendingCount }}</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Menunggu Validasi</span>
                <span class="kpi-value waiting">{{ $waitingValidationCount }}</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Selesai</span>
                <span class="kpi-value completed">{{ $completedCount }}</span>
            </div>
        </section>

        <section class="surface-card">
            <div class="card-heading-row">
                <h2 class="card-heading">Daftar Pengajuan Barang Masuk</h2>
                <span class="meta-note">Menampilkan {{ $totalOnPage }} pengajuan</span>
            </div>

            <div class="request-list">
                @forelse ($incomingRequests as $index => $req)
                    @php
                        $statusLower = strtolower((string) $req->status);
                        $badgeClass = match ($statusLower) {
                            'pending' => 'status-pill status-pending',
                            'completed' => 'status-pill status-completed',
                            default => 'status-pill',
                        };
                        $hasGoods = $req->items->contains(fn($i) => $i->incomingGoods->isNotEmpty());
                    @endphp

                    <article class="request-card">
                        <div class="request-card-header">
                            <div class="request-identity">
                                <span class="row-number">{{ $incomingRequests->firstItem() + $index }}</span>
                                <span class="code-chip" title="{{ $req->request_code }}">
                                    {{ $req->request_code }}
                                </span>
                                <span class="invoice-chip">
                                    Faktur: {{ $req->invoice_number ?? '-' }}
                                </span>
                            </div>

                            <span class="{{ $badgeClass }}">
                                {{ strtoupper($req->status) }}
                            </span>
                        </div>

                        <div class="request-meta-grid">
                            <div class="meta-item">
                                <span class="meta-label">Supplier</span>
                                <span class="meta-value">{{ $req->supplier_name ?: ($req->supplier?->name ?? '-') }}</span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Tanggal Faktur</span>
                                <span class="meta-value">
                                    {{ $req->invoice_date
                                        ? \Carbon\Carbon::parse($req->invoice_date)->format('d M Y')
                                        : '-' }}
                                </span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Tanggal Pengajuan</span>
                                <span class="meta-value">{{ $req->created_at?->format('d M Y') ?? '-' }}</span>
                            </div>
                            <div class="meta-item">
                                <span class="meta-label">Catatan</span>
                                <span class="meta-value">{{ $req->notes ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="request-body-grid">
                            {{-- Kolom Kiri: Ringkasan Sparepart & Form Terima --}}
                            <div class="panel-box">
                                <h3 class="panel-title">
                                    <span>Sparepart &amp; Penerimaan</span>
                                    <span>{{ $req->items->count() }} item</span>
                                </h3>

                                <div class="item-summary-list">
                                    @foreach ($req->items as $item)
                                        <div class="item-summary-row">
                                            <span class="item-name">{{ $item->sparepart?->name ?? '-' }}</span>
                                            <span class="item-qty">
                                                {{ $item->quantity_requested }} {{ $item->sparepart?->unit ?? '' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>

                                @if ($req->status === 'pending')
                                    @foreach ($req->items as $item)
                                        @php
                                            $received = $item->incomingGoods
                                                ->filter(function ($good) {
                                                    return !$good->validations->contains('status', 'rejected');
                                                })
                                                ->sum('quantity_received');

                                            $remaining = $item->quantity_requested - $received;
                                        @endphp

                                        @if ($remaining > 0)
                                            <form method="POST"
                                                  action="{{ route('incoming.receive') }}"
                                                  class="receive-form">
                                                @csrf
                                                <input type="hidden"
                                                       name="incoming_request_item_id"
                                                       value="{{ $item->id }}">

                                                <div class="receive-info">
                                                    <strong class="item-name" style="font-size: 0.8rem;">
                                                        {{ $item->sparepart?->name }}
                                                    </strong>
                                                    <span class="meta-note">Sisa belum diterima: {{ $remaining }}</span>
                                                </div>

                                                <div class="receive-row">
                                                    <input type="number"
                                                           name="quantity_received"
                                                           min="1"
                                                           max="{{ $remaining }}"
                                                           required
                                                           placeholder="Qty"
                                                           class="receive-input">

                                                    <button type="submit" class="btn-ui btn-primary">
                                                        Terima
                                                    </button>
                                                </div>
                                            </form>
                                        @endif
                                    @endforeach
                                @endif
                            </div>

                            {{-- Kolom Kanan: Riwayat Penerimaan & Validasi Admin --}}
                            <div class="panel-box">
                                <h3 class="panel-title">
                                    <span>Riwayat &amp; Validasi Admin</span>
                                    @if ($req->status === 'completed')
                                        <span class="status-pill status-completed">Selesai</span>
                                    @endif
                                </h3>

                                @if ($hasGoods)
                                    <div class="validation-grid">
                                        @foreach ($req->items as $item)
                                            @foreach ($item->incomingGoods as $good)
                                                <div class="validation-card">
                                                    <div class="validation-card-top">
                                                        <div>
                                                            <strong class="item-name" style="font-size: 0.8rem;">
                                                                {{ $item->sparepart?->name }}
                                                            </strong>
                                                            <p class="meta-note">
                                                                Diterima: {{ $good->quantity_received }}
                                                                {{ $item->sparepart?->unit }}
                                                            </p>
                                                        </div>

                                                        @if ($good->validations->isEmpty())
                                                            <span class="status-pill status-pending">
                                                                MENUNGGU
                                                            </span>
                                                        @else
                                                            @php
                                                                $validation = $good->validations->first();
                                                            @endphp
                                                            @if ($validation->status === 'approved')
                                                                <span class="status-pill status-completed">APPROVED</span>
                                                            @elseif ($validation->status === 'rejected')
                                                                <span class="status-pill status-rejected">REJECTED</span>
                                                            @endif
                                                        @endif
                                                    </div>

                                                    @if ($good->validations->isEmpty())
                                                        @if ($req->status === 'pending')
                                                            <form method="POST" action="{{ route('incoming.validate') }}">
                                                                @csrf
                                                                <input type="hidden" name="incoming_good_id" value="{{ $good->id }}">
                                                                <input type="hidden" name="location" value="Gudang Utama">

                                                                <div style="margin-bottom: 0.45rem;">
                                                                    <label for="notes-{{ $good->id }}"
                                                                           class="meta-note"
                                                                           style="display: block; margin-bottom: 0.2rem;">
                                                                        Catatan Validasi
                                                                    </label>
                                                                    <textarea id="notes-{{ $good->id }}"
                                                                              name="notes"
                                                                              rows="2"
                                                                              placeholder="Masukkan catatan validasi..."
                                                                              class="validation-textarea"></textarea>
                                                                </div>

                                                                <div class="validation-actions">
                                                                    <button type="submit"
                                                                            name="status"
                                                                            value="approved"
                                                                            class="btn-ui btn-approve">
                                                                        Approve
                                                                    </button>

                                                                    <button type="submit"
                                                                            name="status"
                                                                            value="rejected"
                                                                            class="btn-ui btn-reject">
                                                                        Reject
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        @endif
                                                    @else
                                                        @php
                                                            $validation = $good->validations->first();
                                                        @endphp
                                                        <p class="meta-note">
                                                            Validasi:
                                                            {{ $validation->validated_at?->format('d M Y H:i') ?? '-' }}
                                                        </p>
                                                        @if ($validation->notes)
                                                            <p class="meta-note">
                                                                <strong style="color: var(--text-primary);">Catatan:</strong>
                                                                {{ $validation->notes }}
                                                            </p>
                                                        @endif
                                                    @endif
                                                </div>
                                            @endforeach
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state" style="padding: 1.25rem 0.75rem;">
                                        Belum ada barang diterima untuk divalidasi.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        Belum ada pengajuan barang masuk.
                    </div>
                @endforelse
            </div>

            <div class="pagination-box">
                {{ $incomingRequests->links() }}
            </div>
        </section>
    </div>
@endsection