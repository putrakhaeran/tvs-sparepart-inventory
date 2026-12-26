@extends('layouts.app')

@section('title', 'Review OCR — TVS Sparepart System')
@section('page-title', 'Review Hasil OCR')

@push('styles')
<style>
    .review-stack {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .review-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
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

    .summary-two-col {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .step-strip {
        display: flex;
        align-items: center;
        gap: 0;
    }

    .step-item {
        flex: 1 1 0;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border-subtle);
        border-radius: 10px;
        padding: 0.72rem 0.95rem;
        font-size: 0.79rem;
        color: var(--text-secondary);
    }

    .step-item.is-active {
        border-color: var(--accent-red);
        color: #ffffff;
        box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.25);
    }

    .step-item.is-done {
        border-color: rgba(16, 185, 129, 0.55);
        color: #cbd5e1;
    }

    .step-connector {
        width: 32px;
        height: 2px;
        background: var(--border-subtle);
        flex-shrink: 0;
    }

    .step-connector.is-done {
        background: #10b981;
    }

    .step-connector.is-active {
        background: var(--accent-red);
    }

    .step-num {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: var(--bg-surface);
        border: 1.5px solid var(--border-subtle);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .step-item.is-active .step-num {
        background: rgba(239, 68, 68, 0.16);
        border-color: var(--accent-red);
        color: #f87171;
    }

    .step-item.is-done .step-num {
        background: rgba(16, 185, 129, 0.16);
        border-color: #10b981;
        color: #34d399;
    }

    .surface-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.25rem;
    }

    .card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 0.9rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 140px 1fr;
        gap: 0.5rem 0.75rem;
        font-size: 0.83rem;
    }

    .info-label {
        color: var(--text-muted);
    }

    .info-val {
        color: #ffffff;
        font-weight: 500;
    }

    .badge-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.24rem 0.6rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
    }

    .badge-valid { background: rgba(16, 185, 129, 0.16); color: #34d399; }
    .badge-invalid { background: rgba(239, 68, 68, 0.16); color: #f87171; }

    .validation-stats {
        display: flex;
        gap: 0.75rem;
        margin-top: 1rem;
        flex-wrap: wrap;
    }

    .v-stat-box {
        flex: 1 1 120px;
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 9px;
        padding: 0.75rem 0.9rem;
    }

    .v-stat-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
    }

    .v-stat-num {
        font-size: 1.35rem;
        font-weight: 800;
        margin-top: 0.2rem;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .ocr-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .ocr-table th {
        text-align: left;
        font-size: 0.69rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--text-muted);
        padding: 0.7rem 0.75rem;
        border-bottom: 1px solid var(--border-subtle);
        white-space: nowrap;
    }

    .ocr-table td {
        padding: 0.78rem 0.75rem;
        border-bottom: 1px solid rgba(30, 41, 59, 0.65);
        color: #e2e8f0;
    }

    .ocr-table tr:last-child td {
        border-bottom: none;
    }

    .alert-box-error {
        background-color: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
        border-radius: 10px;
        padding: 0.8rem 1rem;
        font-size: 0.83rem;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.58rem 1.05rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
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
        background-color: var(--bg-surface);
        color: var(--text-primary);
    }

    .btn-ui-ghost:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }

    .confirm-actions {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-top: 1rem;
        flex-wrap: wrap;
    }

    .invoice-photo-card {
        display: none;
    }

    .invoice-photo-wrap {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        padding: 0.75rem;
        display: flex;
        justify-content: center;
    }

    .invoice-photo-img {
        max-width: 100%;
        max-height: 360px;
        border-radius: 8px;
        object-fit: contain;
        cursor: zoom-in;
    }

    .photo-lightbox {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.88);
        z-index: 80;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        cursor: zoom-out;
    }

    .photo-lightbox.is-open {
        display: flex;
    }

    .photo-lightbox img {
        max-width: 95vw;
        max-height: 92vh;
        border-radius: 10px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7);
    }

    @media (max-width: 820px) {
        .summary-two-col {
            grid-template-columns: 1fr;
        }

        .step-strip {
            flex-direction: column;
            align-items: stretch;
        }

        .step-connector {
            width: 2px;
            height: 16px;
            margin: 0 auto;
        }
    }
</style>
@endpush

@section('content')
    <div class="review-stack">
        <div class="review-header">
            <div>
                <h1 class="page-heading">Review Hasil OCR/RAG</h1>
                <p class="page-subheading">Periksa data faktur dan status matching sebelum mengonfirmasi pengajuan.</p>
            </div>

            <a href="{{ route('incoming.ocr.create') }}" class="btn-ui btn-ui-ghost">Upload Ulang</a>
        </div>

        <div class="step-strip" aria-label="Alur Upload OCR">
            <div class="step-item is-done">
                <span class="step-num">✓</span>
                <span>Pilih / Foto Faktur</span>
            </div>
            <div class="step-connector is-done" aria-hidden="true"></div>
            <div class="step-item is-done">
                <span class="step-num">✓</span>
                <span>Pemindaian AI OCR</span>
            </div>
            <div class="step-connector is-active" aria-hidden="true"></div>
            <div class="step-item is-active">
                <span class="step-num">3</span>
                <span>Review &amp; Konfirmasi</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert-box-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @php
            $categoryMatched = 0;
            $categoryUnmatched = 0;

            foreach (data_get($result, 'invoice.items', []) as $invoiceItem) {
                $name = mb_strtolower(trim((string) data_get($invoiceItem, 'name', '')));

                $found = $categories->contains(function ($category) use ($name) {
                    $categoryName = mb_strtolower(trim($category->name));

                    return $categoryName !== '' && str_contains($name, $categoryName);
                });

                if ($found) {
                    $categoryMatched++;
                } else {
                    $categoryUnmatched++;
                }
            }
        @endphp

        <div class="summary-two-col">
            <section class="surface-card">
                <h2 class="card-title">Informasi Faktur</h2>
                <div class="info-grid">
                    <span class="info-label">Nomor Faktur</span>
                    <span class="info-val">{{ data_get($result, 'invoice.invoice_number', '-') }}</span>

                    <span class="info-label">Tanggal</span>
                    <span class="info-val">{{ data_get($result, 'invoice.date', '-') }}</span>

                    <span class="info-label">Supplier OCR</span>
                    <span class="info-val">{{ data_get($result, 'invoice.supplier', '-') }}</span>

                    <span class="info-label">Total Barang</span>
                    <span class="info-val">{{ data_get($result, 'invoice.total_quantity', 0) }} unit</span>

                    <span class="info-label">Total Pembelian</span>
                    <span class="info-val">Rp{{ number_format(data_get($result, 'invoice.total_amount', 0), 0, ',', '.') }}</span>
                </div>
            </section>

            <section class="surface-card">
                <h2 class="card-title">Hasil Validasi &amp; Matching</h2>
                <div style="display: flex; align-items: center; gap: 0.6rem; font-size: 0.84rem;">
                    <span class="info-label">Status Faktur:</span>
                    @if (data_get($result, 'validation.is_valid'))
                        <span class="badge-pill badge-valid">VALID</span>
                    @else
                        <span class="badge-pill badge-invalid">PERLU PERIKSA</span>
                    @endif
                </div>

                <div class="validation-stats">
                    <div class="v-stat-box">
                        <div class="v-stat-label">Matched</div>
                        <div class="v-stat-num" style="color: #34d399;">{{ $categoryMatched }}</div>
                    </div>
                    <div class="v-stat-box">
                        <div class="v-stat-label">Unmatched</div>
                        <div class="v-stat-num" style="color: #f87171;">{{ $categoryUnmatched }}</div>
                    </div>
                </div>
            </section>
        </div>

        <section id="invoicePhotoCard" class="surface-card invoice-photo-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.85rem;">
                <h2 class="card-title" style="margin-bottom: 0;">Foto Faktur yang Dipindai</h2>
                <span style="font-size: 0.74rem; color: var(--text-muted);">Klik gambar untuk memperbesar</span>
            </div>
            <div class="invoice-photo-wrap">
                <img id="reviewInvoicePhoto" alt="Foto faktur hasil upload" class="invoice-photo-img">
            </div>
        </section>

        <section class="surface-card">
            <h2 class="card-title">Detail Sparepart Hasil OCR</h2>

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
                <table class="ocr-table">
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
                                $ocrName = mb_strtolower(trim((string) data_get($item, 'invoice_item.name', '')));

                                $matchedCategory = $categories
                                    ->sortByDesc(fn ($c) => mb_strlen($c->name))
                                    ->first(function ($c) use ($ocrName) {
                                        $name = mb_strtolower(trim($c->name));

                                        return $name !== '' && str_contains($ocrName, $name);
                                    });

                                $categoryName = $matchedCategory?->name ?? 'Tidak ditemukan';
                            @endphp

                            <tr>
                                <td><strong>{{ data_get($item, 'invoice_item.code') ?: '-' }}</strong></td>
                                <td>{{ data_get($item, 'invoice_item.name') ?: '-' }}</td>
                                <td>{{ data_get($item, 'invoice_item.quantity', 0) }}</td>
                                <td>Rp{{ number_format(data_get($item, 'invoice_item.unit_price', 0), 0, ',', '.') }}</td>
                                <td>Rp{{ number_format(data_get($item, 'invoice_item.subtotal', 0), 0, ',', '.') }}</td>
                                <td>
                                    @if ($matchedCategory)
                                        <span class="badge-pill badge-valid">Matched</span>
                                    @else
                                        <span class="badge-pill badge-invalid">Unmatched</span>
                                    @endif
                                </td>
                                <td>{{ $categoryName }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 1.5rem;">
                                    Tidak ada item hasil OCR.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="surface-card">
            <h2 class="card-title">Konfirmasi Pengajuan</h2>

            <form id="ocr-confirm-form" action="{{ route('incoming.ocr.confirm') }}" method="POST">
                @csrf

                <div class="info-grid" style="margin-bottom: 0.5rem;">
                    <span class="info-label">Supplier</span>
                    <span class="info-val">{{ data_get($result, 'invoice.supplier', '-') }}</span>
                </div>

                <p class="page-subheading">
                    Nama supplier otomatis diambil dari hasil OCR faktur. Stok baru akan bertambah setelah penerimaan divalidasi admin.
                </p>

                <div class="confirm-actions">
                    <button type="submit" class="btn-ui btn-ui-primary">
                        Konfirmasi Pengajuan
                    </button>
                    <a href="{{ route('incoming.ocr.create') }}" class="btn-ui btn-ui-ghost">
                        Upload Ulang
                    </a>
                </div>
            </form>
        </section>
    </div>

    <div id="photoLightbox" class="photo-lightbox" onclick="this.classList.remove('is-open')">
        <img id="photoLightboxImg" alt="Perbesar foto faktur">
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const previewData = sessionStorage.getItem('incoming_ocr_preview');
        const card = document.getElementById('invoicePhotoCard');
        const img = document.getElementById('reviewInvoicePhoto');
        const lightbox = document.getElementById('photoLightbox');
        const lightboxImg = document.getElementById('photoLightboxImg');

        if (previewData && card && img) {
            img.src = previewData;
            card.style.display = 'block';
            img.addEventListener('click', function () {
                if (lightbox && lightboxImg) {
                    lightboxImg.src = previewData;
                    lightbox.classList.add('is-open');
                }
            });
        }

        document.getElementById('ocr-confirm-form')?.addEventListener('submit', function () {
            sessionStorage.removeItem('incoming_ocr_preview');
        });
    })();
</script>
@endpush
