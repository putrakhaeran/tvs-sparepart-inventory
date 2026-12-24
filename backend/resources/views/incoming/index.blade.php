@extends('layouts.app')

@section('title', 'Barang Masuk - TVS Sparepart System')
@section('page-title', 'Barang Masuk')

@push('styles')
<style>
    .incoming-stack {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .incoming-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-heading {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .page-subheading {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin-top: 0.2rem;
    }

    .surface-card {
        background: var(--bg-card);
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

    .incoming-table {
        width: 100%;
        min-width: 980px;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .incoming-table th,
    .incoming-table td {
        padding: 0.72rem 0.65rem;
        border-bottom: 1px solid var(--border-subtle);
        text-align: left;
        vertical-align: top;
    }

    .incoming-table th {
        background: var(--bg-surface);
        color: var(--text-secondary);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-pill {
        display: inline-block;
        padding: 0.22rem 0.58rem;
        border-radius: 999px;
        font-size: 0.7rem;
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

    .detail-list {
        padding-left: 1.1rem;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .action-stack {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        min-width: 240px;
    }

    .receive-form {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        padding: 0.65rem;
        border: 1px dashed var(--border-subtle);
        border-radius: 8px;
        background: var(--bg-surface);
    }

    .receive-row {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
    }

    .receive-input {
        width: 82px;
        padding: 0.4rem 0.5rem;
        border-radius: 6px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-card);
        color: var(--text-primary);
        font-size: 0.8rem;
    }

    .validation-card {
        padding: 0.7rem;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        background: var(--bg-surface);
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .validation-textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 0.55rem 0.65rem;
        border-radius: 6px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-card);
        color: var(--text-primary);
        font-size: 0.8rem;
        resize: vertical;
    }

    .validation-actions {
        display: flex;
        gap: 0.45rem;
        flex-wrap: wrap;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.5rem 0.85rem;
        border-radius: 8px;
        border: none;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        color: #ffffff;
    }

    .btn-primary {
        background: #dc2626;
    }

    .btn-primary:hover {
        background: #b91c1c;
    }

    .btn-approve {
        background: #16a34a;
    }

    .btn-approve:hover {
        background: #15803d;
    }

    .btn-reject {
        background: #dc2626;
    }

    .btn-reject:hover {
        background: #b91c1c;
    }

    .meta-note {
        margin: 0;
        font-size: 0.76rem;
        color: var(--text-secondary);
    }

    .empty-row {
        text-align: center !important;
        color: var(--text-secondary);
        padding: 1.6rem 0.75rem !important;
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

        <section class="surface-card">
            <h2 class="card-heading">
                Daftar Pengajuan Barang Masuk
            </h2>

            <div class="table-wrap">
                <table class="incoming-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>No. Faktur</th>
                            <th>Tanggal Faktur</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Supplier</th>
                            <th>Sparepart &amp; Jumlah</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($incomingRequests as $index => $req)
                            @php
                                $statusLower = strtolower((string) $req->status);
                                $badgeClass = match ($statusLower) {
                                    'pending' => 'status-pill status-pending',
                                    'completed' => 'status-pill status-completed',
                                    default => 'status-pill',
                                };
                            @endphp

                            <tr>
                                <td>{{ $incomingRequests->firstItem() + $index }}</td>

                                <td><strong>{{ $req->request_code }}</strong></td>

                                <td><strong>{{ $req->invoice_number ?? '-' }}</strong></td>

                                <td>
                                    {{ $req->invoice_date
                                        ? \Carbon\Carbon::parse($req->invoice_date)->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>{{ $req->created_at?->format('d M Y') ?? '-' }}</td>

                                <td>{{ $req->supplier_name ?: ($req->supplier?->name ?? '-') }}</td>

                                <td>
                                    <ul class="detail-list">
                                        @foreach ($req->items as $item)
                                            <li>
                                                {{ $item->sparepart?->name ?? '-' }}
                                                ({{ $item->quantity_requested }}
                                                {{ $item->sparepart?->unit ?? '' }})
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td>
                                    <span class="{{ $badgeClass }}">
                                        {{ strtoupper($req->status) }}
                                    </span>
                                </td>

                                <td>{{ $req->notes ?? '-' }}</td>

                                <td>
                                    <div class="action-stack">
                                        {{-- Form penerimaan barang --}}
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

                                                        <strong>{{ $item->sparepart?->name }}</strong>
                                                        <p class="meta-note">Sisa: {{ $remaining }}</p>

                                                        <div class="receive-row">
                                                            <input type="number"
                                                                   name="quantity_received"
                                                                   min="1"
                                                                   max="{{ $remaining }}"
                                                                   required
                                                                   class="receive-input">

                                                            <button type="submit" class="btn-ui btn-primary">
                                                                Terima
                                                            </button>
                                                        </div>
                                                    </form>
                                                @endif
                                            @endforeach
                                        @endif

                                        {{-- Riwayat penerimaan dan validasi --}}
                                        @foreach ($req->items as $item)
                                            @foreach ($item->incomingGoods as $good)
                                                <div class="validation-card">
                                                    <strong>{{ $item->sparepart?->name }}</strong>
                                                    <p class="meta-note">
                                                        Diterima: {{ $good->quantity_received }}
                                                        {{ $item->sparepart?->unit }}
                                                    </p>

                                                    @if ($good->validations->isEmpty())
                                                        <div>
                                                            <span class="status-pill status-pending">
                                                                MENUNGGU VALIDASI
                                                            </span>
                                                        </div>

                                                        @if ($req->status === 'pending')
                                                            <form method="POST" action="{{ route('incoming.validate') }}">
                                                                @csrf
                                                                <input type="hidden" name="incoming_good_id" value="{{ $good->id }}">
                                                                <input type="hidden" name="location" value="Gudang Utama">

                                                                <div style="margin-bottom: 0.55rem;">
                                                                    <label for="notes-{{ $good->id }}"
                                                                           class="meta-note"
                                                                           style="display: block; margin-bottom: 0.25rem;">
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

                                                        <div>
                                                            @if ($validation->status === 'approved')
                                                                <span class="status-pill status-completed">
                                                                    APPROVED
                                                                </span>
                                                            @elseif ($validation->status === 'rejected')
                                                                <span class="status-pill status-rejected">
                                                                    REJECTED
                                                                </span>
                                                            @endif
                                                        </div>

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

                                        @if ($req->status === 'completed')
                                            <div>
                                                <span class="status-pill status-completed">
                                                    Selesai
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="empty-row">
                                    Belum ada pengajuan barang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-box">
                {{ $incomingRequests->links() }}
            </div>
        </section>
    </div>
@endsection