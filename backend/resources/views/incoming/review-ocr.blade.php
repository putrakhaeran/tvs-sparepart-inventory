@extends('layouts.app')

@section('title', 'Review OCR - TVS Sparepart System')
@section('page-title', 'Review Hasil OCR')

@push('styles')
<style>
    .review-stack {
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
        margin-bottom: 0.9rem;
    }

    .meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 0.75rem;
    }

    .meta-box {
        padding: 0.75rem 0.85rem;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        background: var(--bg-surface);
    }

    .meta-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        color: var(--text-secondary);
        margin-bottom: 0.25rem;
    }

    .meta-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .summary-row {
        display: flex;
        gap: 0.65rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .status-pill {
        display: inline-block;
        padding: 0.26rem 0.68rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        background: rgba(148, 163, 184, 0.16);
        color: var(--text-primary);
    }

    .pill-valid {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
    }

    .pill-invalid {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }

    .pill-matched {
        background: rgba(34, 197, 94, 0.16);
        color: #86efac;
    }

    .pill-unmatched {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .review-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .review-table th,
    .review-table td {
        padding: 0.7rem 0.65rem;
        border-bottom: 1px solid var(--border-subtle);
        text-align: left;
        vertical-align: middle;
    }

    .review-table th {
        background: var(--bg-surface);
        color: var(--text-secondary);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .alert-error {
        padding: 0.8rem 1rem;
        border-radius: 8px;
        border: 1px solid #ef4444;
        background: rgba(239, 68, 68, 0.12);
        color: #fca5a5;
        font-size: 0.82rem;
    }

    .action-bar {
        display: flex;
        gap: 0.65rem;
        flex-wrap: wrap;
        align-items: center;
        margin-top: 0.9rem;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.58rem 1rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        font-size: 0.83rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .btn-primary:hover {
        background: #b91c1c;
    }

    .btn-secondary {
        background: var(--bg-surface);
        color: var(--text-primary);
    }

    .muted-note {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin: 0.35rem 0 0;
    }
</style>
@endpush

@section('content')
    <div class="review-stack">
        <div>
            <h1 class="page-heading">Review Hasil OCR/RAG</h1>
            <p class="page-subheading">Periksa data faktur sebelum mengonfirmasi pengajuan.</p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="surface-card">
            <h2 class="card-heading">Informasi Faktur</h2>

            <div class="meta-grid">
                <div class="meta-box">
                    <div class="meta-label">Nomor Faktur</div>
                    <div class="meta-value">{{ data_get($result, 'invoice.invoice_number', '-') }}</div>
                </div>

                <div class="meta-box">
                    <div class="meta-label">Tanggal</div>
                    <div class="meta-value">{{ data_get($result, 'invoice.date', '-') }}</div>
                </div>

                <div class="meta-box">
                    <div class="meta-label">Supplier OCR</div>
                    <div class="meta-value">{{ data_get($result, 'invoice.supplier', '-') }}</div>
                </div>

                <div class="meta-box">
                    <div class="meta-label">Total Barang</div>
                    <div class="meta-value">{{ data_get($result, 'invoice.total_quantity', 0) }}</div>
                </div>

                <div class="meta-box">
                    <div class="meta-label">Total Pembelian</div>
                    <div class="meta-value">
                        Rp{{ number_format(data_get($result, 'invoice.total_amount', 0), 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </section>

        <section class="surface-card">
            <h2 class="card-heading">Hasil Validasi &amp; Matching Kategori</h2>

            @php
                $categoryMatched = 0;
                $categoryUnmatched = 0;

                foreach (data_get($result, 'invoice.items', []) as $invoiceItem) {
                    $name = mb_strtolower(trim((string) data_get($invoiceItem, 'name', '')));

                    $found = $categories->contains(function ($category) use ($name) {
                        $categoryName = mb_strtolower(trim($category->name));

                        return $categoryName !== '' &&
                            str_contains($name, $categoryName);
                    });

                    if ($found) {
                        $categoryMatched++;
                    } else {
                        $categoryUnmatched++;
                    }
                }

                $isValid = (bool) data_get($result, 'validation.is_valid');
            @endphp

            <div class="summary-row">
                <span class="status-pill {{ $isValid ? 'pill-valid' : 'pill-invalid' }}">
                    Validasi Faktur: {{ $isValid ? 'Valid' : 'Tidak Valid' }}
                </span>

                <span class="status-pill pill-matched">
                    Matched: {{ $categoryMatched }}
                </span>

                <span class="status-pill pill-unmatched">
                    Unmatched: {{ $categoryUnmatched }}
                </span>
            </div>

            <p class="muted-note">
                Status Matched/Unmatched per item terpisah dari validasi admin dan stok baru bertambah setelah disetujui.
            </p>
        </section>

        <section class="surface-card">
            <h2 class="card-heading">Detail Sparepart</h2>

            @php
                $matched = data_get($result, 'rag_matching.matched_items', []);
                $suggested = data_get($result, 'rag_matching.suggested_items', []);
                $unmatched = data_get($result, 'rag_matching.unmatched_items', []);

                $allItems = array_merge($matched, $suggested, $unmatched);

                if (empty($allItems)) {
                    $allItems = collect(data_get($result, 'invoice.items', []))
                        ->map(function ($invoiceItem) {
                            return [
                                'invoice_item' => $invoiceItem,
                                'sparepart' => null,
                                'status' => 'not_found',
                            ];
                        })
                        ->values()
                        ->all();
                }
            @endphp

            <div class="table-wrap">
                <table class="review-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Faktur</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                            <th>Status Matching</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($allItems as $item)
                            @php
                                $ocrName = mb_strtolower(
                                    trim((string) data_get($item, 'invoice_item.name', ''))
                                );

                                $matchedCategory = $categories
                                    ->sortByDesc(fn ($c) => mb_strlen($c->name))
                                    ->first(function ($c) use ($ocrName) {
                                        $name = mb_strtolower(trim($c->name));

                                        return $name !== '' && str_contains($ocrName, $name);
                                    });

                                $categoryName = $matchedCategory?->name ?? 'Tidak ditemukan';
                                $isMatched = (bool) $matchedCategory;
                            @endphp

                            <tr>
                                <td>{{ data_get($item, 'invoice_item.code') ?: '-' }}</td>
                                <td>{{ data_get($item, 'invoice_item.name') ?: '-' }}</td>
                                <td>{{ data_get($item, 'invoice_item.quantity', 0) }}</td>
                                <td>
                                    Rp{{ number_format(data_get($item, 'invoice_item.unit_price', 0), 0, ',', '.') }}
                                </td>
                                <td>
                                    Rp{{ number_format(data_get($item, 'invoice_item.subtotal', 0), 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="status-pill {{ $isMatched ? 'pill-matched' : 'pill-unmatched' }}">
                                        {{ $isMatched ? 'Matched' : 'Unmatched' }}
                                    </span>
                                </td>
                                <td>{{ $categoryName }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="muted-note" style="text-align: center; padding: 1.4rem;">
                                    Tidak ada item hasil OCR.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="surface-card">
            <h2 class="card-heading">Konfirmasi Pengajuan</h2>

            <form id="ocr-confirm-form"
                  action="{{ route('incoming.ocr.confirm') }}"
                  method="POST">
                @csrf

                <div class="meta-value">
                    Supplier: {{ data_get($result, 'invoice.supplier', '-') }}
                </div>
                <p class="muted-note">
                    Nama supplier otomatis diambil dari hasil OCR faktur.
                </p>

                <div class="action-bar">
                    <button type="submit" class="btn-ui btn-primary">
                        Konfirmasi Pengajuan
                    </button>

                    <a href="{{ route('incoming.ocr.create') }}" class="btn-ui btn-secondary">
                        Upload Ulang
                    </a>
                </div>
            </form>
        </section>
    </div>
@endsection