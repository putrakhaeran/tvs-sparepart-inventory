@extends('layouts.app')

@section('title', 'Data Sparepart — TVS Sparepart System')
@section('page-title', 'Data Sparepart')

@push('styles')
<style>
    .sparepart-stack {
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    .page-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding-bottom: 0.25rem;
    }

    .page-heading {
        font-size: 1.32rem;
        font-weight: 700;
        letter-spacing: -0.015em;
        color: var(--text-primary);
        margin: 0;
    }

    .page-subheading {
        font-size: 0.84rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 0.9rem;
    }

    .kpi-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.025), rgba(255, 255, 255, 0.005)), var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1rem 1.15rem;
    }

    .kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #dc2626, rgba(220, 38, 38, 0.15));
    }

    .kpi-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-secondary);
    }

    .kpi-value {
        margin-top: 0.45rem;
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.1;
    }

    .kpi-meta {
        margin-top: 0.35rem;
        font-size: 0.76rem;
        color: var(--text-secondary);
    }

    .surface-card {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.018), transparent), var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.18);
    }

    .card-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-subtle);
        background: rgba(255, 255, 255, 0.015);
    }

    .card-heading {
        font-size: 0.98rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-heading::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #ef4444;
    }

    .card-body {
        padding: 1.1rem 1.25rem;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.6rem 1rem;
        border-radius: 9px;
        border: 1px solid var(--border-subtle);
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s ease, transform 0.12s ease, border-color 0.15s ease;
    }

    .btn-ui:active {
        transform: translateY(1px);
    }

    .btn-primary {
        background: linear-gradient(135deg, #ef4444, #b91c1c);
        color: #ffffff;
        border-color: rgba(239, 68, 68, 0.55);
        box-shadow: 0 6px 18px rgba(220, 38, 38, 0.25);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #dc2626, #991b1b);
    }

    .btn-ghost {
        background: var(--bg-surface);
        color: var(--text-primary);
    }

    .btn-ghost:hover {
        border-color: rgba(148, 163, 184, 0.4);
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 0.85rem;
    }

    .category-form {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }

    .category-form label {
        display: block;
        color: var(--text-primary);
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 0.35rem;
    }

    .category-input {
        width: 100%;
        box-sizing: border-box;
        padding: 0.65rem 0.78rem;
        border: 1px solid var(--border-subtle);
        border-radius: 9px;
        background: var(--bg-surface);
        color: var(--text-primary);
        font-size: 0.84rem;
    }

    .category-input:focus {
        outline: none;
        border-color: rgba(239, 68, 68, 0.7);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.14);
    }

    .field-hint {
        margin-top: 0.3rem;
        font-size: 0.74rem;
        color: var(--text-secondary);
    }

    .form-actions {
        display: flex;
        gap: 0.6rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .sparepart-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
        font-size: 0.83rem;
    }

    .sparepart-table th,
    .sparepart-table td {
        padding: 0.78rem 0.85rem;
        border-bottom: 1px solid var(--border-subtle);
        text-align: left;
        vertical-align: middle;
    }

    .sparepart-table th {
        background: var(--bg-surface);
        color: var(--text-secondary);
        font-size: 0.71rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sparepart-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.025);
    }

    .sparepart-table tbody tr:last-child td {
        border-bottom: none;
    }

    .code-chip {
        display: inline-block;
        padding: 0.22rem 0.55rem;
        border-radius: 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--text-primary);
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--border-subtle);
    }

    .code-chip-legacy {
        border-color: rgba(245, 158, 11, 0.35);
        color: #fcd34d;
    }

    .count-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.24rem 0.65rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        background: rgba(148, 163, 184, 0.14);
        color: var(--text-primary);
        white-space: nowrap;
    }

    .stock-empty {
        background: rgba(239, 68, 68, 0.16);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.28);
    }

    .stock-ready {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.28);
    }

    .empty-row {
        text-align: center !important;
        color: var(--text-secondary);
        padding: 1.8rem 0.75rem !important;
    }

    .alert-success {
        padding: 0.85rem 1.05rem;
        border: 1px solid rgba(22, 163, 74, 0.55);
        border-radius: 10px;
        background: rgba(22, 163, 74, 0.13);
        color: #86efac;
        font-size: 0.83rem;
    }

    .alert-error {
        color: #fca5a5;
        font-size: 0.78rem;
        margin-top: 0.3rem;
    }
</style>
@endpush

@section('content')
    @php
        $totalCategories = $categories->count();
        $totalSpareparts = $spareparts->count();
        $emptyStockCount = $spareparts->filter(fn ($item) => (int) $item->inventories->sum('quantity') <= 0)->count();
    @endphp

    <div class="sparepart-stack">
        <div class="page-header-bar">
            <div>
                <h1 class="page-heading">Data Sparepart</h1>
                <p class="page-subheading">
                    Kelola kategori dan pantau stok sparepart TVS
                </p>
            </div>

            <button type="button"
                    class="btn-ui btn-primary"
                    onclick="document.getElementById('form-kategori').hidden = false">
                + Tambah Kategori
            </button>
        </div>

        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Total Kategori</div>
                <div class="kpi-value">{{ $totalCategories }}</div>
                <div class="kpi-meta">Master kategori aktif</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">Total Sparepart</div>
                <div class="kpi-value">{{ $totalSpareparts }}</div>
                <div class="kpi-meta">Item terdaftar di katalog</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">Stok Kosong</div>
                <div class="kpi-value">{{ $emptyStockCount }}</div>
                <div class="kpi-meta">Perlu penerimaan barang masuk</div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="surface-card" id="form-kategori"
                 @if (!$errors->any()) hidden @endif>
            <div class="card-header-bar">
                <h2 class="card-heading">Tambah Kategori</h2>
            </div>

            <div class="card-body">
                <form method="POST"
                      action="{{ route('sparepart.category.store') }}"
                      class="category-form">
                    @csrf

                    <div class="category-grid">
                        <div>
                            <label for="category_code">Kode Kategori</label>
                            <input class="category-input"
                                   id="category_code"
                                   name="category_code"
                                   value="{{ old('category_code') }}"
                                   placeholder="Contoh: TVS-CAT-001"
                                   maxlength="255"
                                   required>
                            <div class="field-hint">Disarankan pakai awalan TVS agar selaras dengan kode sparepart.</div>
                            @error('category_code')
                                <div class="alert-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="category_name">Nama Kategori</label>
                            <input class="category-input"
                                   id="category_name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Rantai"
                                   maxlength="255"
                                   required>
                            @error('name')
                                <div class="alert-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description">Deskripsi (Opsional)</label>
                        <textarea class="category-input"
                                  id="description"
                                  name="description"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Deskripsi kategori">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="alert-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-ui btn-primary">
                            Simpan Kategori
                        </button>

                        <button type="button"
                                class="btn-ui btn-ghost"
                                onclick="document.getElementById('form-kategori').hidden = true">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <section class="surface-card">
            <div class="card-header-bar">
                <h2 class="card-heading">Daftar Kategori</h2>
                <span class="count-pill">{{ $totalCategories }} kategori</span>
            </div>

            <div class="table-wrap">
                <table class="sparepart-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Sparepart</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            @php
                                $code = (string) $category->category_code;
                                $isLegacyPrefix = str_starts_with(strtoupper($code), 'CAT-');
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="code-chip {{ $isLegacyPrefix ? 'code-chip-legacy' : '' }}">
                                        {{ $code }}
                                    </span>
                                </td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>{{ $category->description ?: '-' }}</td>
                                <td>
                                    <span class="count-pill">
                                        {{ $category->spareparts_count }} item
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-row">
                                    Belum ada kategori sparepart.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="surface-card">
            <div class="card-header-bar">
                <h2 class="card-heading">Daftar Sparepart</h2>
                <span class="count-pill">{{ $totalSpareparts }} sparepart</span>
            </div>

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
                        @forelse ($spareparts as $item)
                            @php
                                $totalStock = (int) $item->inventories->sum('quantity');
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="code-chip">{{ $item->part_number ?? '-' }}</span>
                                </td>
                                <td><strong>{{ $item->name ?? '-' }}</strong></td>
                                <td>{{ $item->category?->name ?? '-' }}</td>
                                <td>{{ $item->unit ?? '-' }}</td>
                                <td>
                                    <span class="count-pill {{ $totalStock > 0 ? 'stock-ready' : 'stock-empty' }}">
                                        {{ $totalStock }} {{ $item->unit }}
                                    </span>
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