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

            <p>
                <strong>Validasi Faktur:</strong>
                {{ data_get($result, 'validation.is_valid') ? 'Valid' : 'Tidak Valid' }}
            </p>

            <p>
                <strong>Sparepart Cocok:</strong>
                {{ data_get($result, 'rag_matching.total_matched', 0) }}
            </p>

            <p>
                <strong>Suggested:</strong>
                {{ data_get($result, 'rag_matching.total_suggested', 0) }}
            </p>

            <p>
                <strong>Unmatched:</strong>
                {{ data_get($result, 'rag_matching.total_unmatched', 0) }}
            </p>

        </section>

        <section style="padding: 1.25rem; border: 1px solid var(--border-subtle); border-radius: 12px; background: var(--bg-card); overflow-x: auto;">

            <h2>Detail Sparepart</h2>

            <table style="width: 100%; border-collapse: collapse;">

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Faktur</th>
                        <th>Nama Database</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach (data_get($result, 'rag_matching.matched_items', []) as $item)
                        <tr>
                            <td>{{ data_get($item, 'invoice_item.code') }}</td>

                            <td>{{ data_get($item, 'invoice_item.name') }}</td>

                            <td>{{ data_get($item, 'sparepart.name') }}</td>

                            <td>{{ data_get($item, 'invoice_item.quantity') }}</td>

                            <td>
                                Rp{{ number_format(data_get($item, 'invoice_item.unit_price', 0), 0, ',', '.') }}
                            </td>

                            <td>
                                Rp{{ number_format(data_get($item, 'invoice_item.subtotal', 0), 0, ',', '.') }}
                            </td>

                            <td style="color: #22c55e;">
                                Matched
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </section>

        <section style="padding: 1.25rem; border: 1px solid var(--border-subtle); border-radius: 12px; background: var(--bg-card);">

            <h2>Konfirmasi Pengajuan</h2>

            <form action="{{ route('incoming.ocr.confirm') }}" method="POST">

                @csrf

                <label for="supplier_id">Supplier</label>

                <select name="supplier_id" id="supplier_id" required>

                    <option value="">Pilih Supplier</option>

                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            @selected(
                                old('supplier_id', $matchedSupplier?->id) == $supplier->id
                            )>
                            {{ $supplier->name }}
                        </option>
                    @endforeach

                </select>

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