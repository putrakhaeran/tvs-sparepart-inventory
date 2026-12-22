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
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .incoming-table th,
    .incoming-table td {
        padding: 0.7rem 0.65rem;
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
    }

    .status-pill {
        display: inline-block;
        padding: 0.22rem 0.55rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        background: rgba(148, 163, 184, 0.16);
        color: var(--text-primary);
    }

    .status-pending {
        background: rgba(245, 158, 11, 0.16);
        color: #fcd34d;
    }

    .status-completed {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
    }

    .detail-list {
        padding-left: 1.1rem;
        margin: 0;
    }

    .empty-row {
        text-align: center !important;
        color: var(--text-secondary);
        padding: 1.6rem 0.75rem !important;
    }

    .pagination-box {
        margin-top: 1rem;
    }

        .incoming-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-upload-ocr {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #dc2626;
        color: white;
        padding: 0.65rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-upload-ocr:hover {
        background: #b91c1c;
        color: white;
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

            <a href="{{ route('incoming.ocr.create') }}" class="btn-upload-ocr">
                Upload Faktur OCR
            </a>
        </div>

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
                                $badgeClass = match (strtolower($req->status)) {
                                    'pending' => 'status-pill status-pending',
                                    'completed' => 'status-pill status-completed',
                                    default => 'status-pill',
                                };
                            @endphp

                            <tr>
                                <td>{{ $incomingRequests->firstItem() + $index }}</td>

                                <td>
                                    <strong>{{ $req->request_code }}</strong>
                                </td>

                                <td>
                                    <strong>{{ $req->invoice_number ?? '-' }}</strong>
                                </td>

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
                                {{-- Form penerimaan barang --}}
                                @if ($req->status === 'pending')
                                    @foreach ($req->items as $item)
                                        @php
                                            $received = $item->incomingGoods
                                                ->filter(function ($good) {
                                                    return !$good->validations->contains(
                                                        'status', 'rejected'
                                                    );
                                                })
                                                ->sum('quantity_received');

                                            $remaining = $item->quantity_requested - $received;
                                        @endphp

                                        @if ($remaining > 0)
                                            <form method="POST"
                                                action="{{ route('incoming.receive') }}"
                                                style="margin-bottom: 12px;">

                                                @csrf

                                                <input type="hidden"
                                                    name="incoming_request_item_id"
                                                    value="{{ $item->id }}">

                                                <strong>{{ $item->sparepart?->name }}</strong>

                                                <p>Sisa: {{ $remaining }}</p>

                                                <input type="number"
                                                    name="quantity_received"
                                                    min="1"
                                                    max="{{ $remaining }}"
                                                    required
                                                    style="width: 75px; padding: 5px;">

                                                <button type="submit"
                                                        class="btn-upload-ocr"
                                                        style="border: none; cursor: pointer;">
                                                    Terima
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach
                                @endif

                                {{-- Riwayat penerimaan dan validasi --}}
                                @foreach ($req->items as $item)
                                    @foreach ($item->incomingGoods as $good)

                                        <div style="margin-top: 10px; padding: 10px;
                                                    border: 1px solid var(--border-subtle);
                                                    border-radius: 8px;">

                                            <strong>{{ $item->sparepart?->name }}</strong>

                                            <p>
                                                Diterima: {{ $good->quantity_received }}
                                                {{ $item->sparepart?->unit }}
                                            </p>

                                            @if ($good->validations->isEmpty())

                                                <span class="status-pill status-pending">
                                                    MENUNGGU VALIDASI
                                                </span>

                                                @if ($req->status === 'pending')
                                                    <form method="POST"
                                                        action="{{ route('incoming.validate') }}"
                                                        style="margin-top: 10px;">

                                                        @csrf

                                                        <input type="hidden"
                                                            name="incoming_good_id"
                                                            value="{{ $good->id }}">

                                                        <input type="hidden"
                                                            name="location"
                                                            value="Gudang Utama">
                                                        <div style="margin-bottom: 10px;">
                                                            <label for="notes-{{ $good->id }}"
                                                                style="display: block; margin-bottom: 5px;">
                                                                Catatan Validasi
                                                            </label>

                                                            <textarea
                                                                id="notes-{{ $good->id }}"
                                                                name="notes"
                                                                rows="3"
                                                                placeholder="Masukkan catatan validasi..."
                                                                style="width: 100%; padding: 8px; border-radius: 6px;
                                                                    border: 1px solid var(--border-subtle);">
                                                            </textarea>
                                                        </div>

                                                        <button type="submit"
                                                                name="status"
                                                                value="approved"
                                                                class="btn-upload-ocr"
                                                                style="background: #16a34a;
                                                                    border: none; cursor: pointer;">
                                                            Approve
                                                        </button>

                                                        <button type="submit"
                                                                name="status"
                                                                value="rejected"
                                                                class="btn-upload-ocr"
                                                                style="border: none; cursor: pointer;">
                                                            Reject
                                                        </button>
                                                    </form>
                                                @endif

                                            @else
                                                @php
                                                    $validation = $good->validations->first();
                                                @endphp

                                                @if ($validation->status === 'approved')
                                                    <span class="status-pill status-completed">
                                                        APPROVED
                                                    </span>
                                                @elseif ($validation->status === 'rejected')
                                                    <span class="status-pill"
                                                        style="background: #dc2626; color: white;">
                                                        REJECTED
                                                    </span>
                                                @endif

                                                <p>
                                                    Validasi:
                                                    {{ $validation->validated_at?->format('d M Y H:i') ?? '-' }}
                                                </p>

                                                @if ($validation->notes)
                                                    <p>
                                                        <strong>Catatan:</strong>
                                                        {{ $validation->notes }}
                                                    </p>
                                                @endif
                                            @endif

                                        </div>

                                    @endforeach
                                @endforeach

                                @if ($req->status === 'completed')
                                    <span class="status-pill status-completed">
                                        Selesai
                                    </span>
                                @endif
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
