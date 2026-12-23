@extends('layouts.app')

@section('title', 'Review OCR - TVS Sparepart System')
@section('page-title', 'Review Hasil OCR')

@section('content')
    <div style="display: flex; flex-direction: column; gap: 1rem;">

        <div>
            <h1>Review Hasil OCR/RAG</h1>
            <p>Periksa data faktur sebelum mengonfirmasi pengajuan.</p>
        </div>

        @if ($errors->any())
            <div style="color: #ef4444;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section style="padding: 1.25rem; border: 1px solid var(--border-subtle); border-radius: 12px; background: var(--bg-card);">

            <h2>Informasi Faktur</h2>

            <p>
                <strong>Nomor Faktur:</strong>
                {{ data_get($result, 'invoice.invoice_number', '-') }}
            </p>

            <p>
                <strong>Tanggal:</strong>
                {{ data_get($result, 'invoice.date', '-') }}
            </p>

            <p>
                <strong>Supplier OCR:</strong>
                {{ data_get($result, 'invoice.supplier', '-') }}
            </p>

            <p>
                <strong>Total Barang:</strong>
                {{ data_get($result, 'invoice.total_quantity', 0) }}
            </p>

            <p>
                <strong>Total Pembelian:</strong>
                Rp{{ number_format(data_get($result, 'invoice.total_amount', 0), 0, ',', '.') }}
            </p>

        </section>

        <section style="padding: 1.25rem; border: 1px solid var(--border-subtle); border-radius: 12px; background: var(--bg-card);">

        <h2>Hasil Validasi</h2>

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
        @endphp

        <p>
            <strong>Validasi Faktur:</strong>
            {{ data_get($result, 'validation.is_valid') ? 'Valid' : 'Tidak Valid' }}
        </p>

        <p style="color: #22c55e;">
            <strong>Matched:</strong> {{ $categoryMatched }}
        </p>

        <p style="color: #ef4444;">
            <strong>Unmatched:</strong> {{ $categoryUnmatched }}
        </p>

    </section>

        <section style="padding: 1.25rem; border: 1px solid var(--border-subtle); border-radius: 12px; background: var(--bg-card); overflow-x: auto;">

            <h2>Detail Sparepart</h2>

            @php
                $matched = data_get($result, 'rag_matching.matched_items', []);
                $suggested = data_get($result, 'rag_matching.suggested_items', []);
                $unmatched = data_get($result, 'rag_matching.unmatched_items', []);

                $allItems = array_merge($matched, $suggested, $unmatched);

                // Tampilkan data asli OCR jika hasil pencocokan kosong.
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

            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Faktur</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                        <th>Kategori</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($allItems as $index => $item)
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

                            $statusLabel = $matchedCategory ? 'Matched' : 'Unmatched';

                            $statusColor = $matchedCategory ? '#22c55e' : '#ef4444';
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
                                <span style="color: {{ $statusColor }}; font-weight: bold;">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>{{ $categoryName }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">Tidak ada item hasil OCR.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </section>

        <section style="padding: 1.25rem; border: 1px solid var(--border-subtle); border-radius: 12px; background: var(--bg-card);">

            <h2>Konfirmasi Pengajuan</h2>

            <form id="ocr-confirm-form"
            action="{{ route('incoming.ocr.confirm') }}"
            method="POST">

                @csrf

                <p>
                    <strong>Supplier:</strong>
                    {{ data_get($result, 'invoice.supplier', '-') }}
                </p>

                <p style="color: var(--text-secondary);">
                    Nama supplier otomatis diambil dari hasil OCR faktur.
                </p>

                <div style="margin-top: 1rem;">
                    <button type="submit">
                        Konfirmasi Pengajuan
                    </button>

                    <a href="{{ route('incoming.ocr.create') }}">
                        Upload Ulang
                    </a>
                </div>

            </form>

        </section>

    </div>
@endsection