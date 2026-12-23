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
        cursor: pointer;
        text-decoration: none;
    }

    .btn-primary {
        background: #dc2626;
        color: white;
        border-color: #dc2626;
    }

    .btn-primary:hover {
        background: #b91c1c;
    }

    .btn-ghost {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .category-form {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        margin-top: 1rem;
    }

    .category-form label {
        display: block;
        color: var(--text-primary);
        font-size: 0.85rem;
        margin-bottom: 0.35rem;
    }

    .category-input {
        width: 100%;
        box-sizing: border-box;
        padding: 0.65rem;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        background: var(--bg-surface);
        color: var(--text-primary);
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
        background: var(--bg-surface);
        color: var(--text-secondary);
        font-size: 0.72rem;
        text-transform: uppercase;
    }

    .empty-row {
        text-align: center !important;
        color: var(--text-secondary);
        padding: 1.6rem 0.75rem !important;
    }

    .alert-success {
        padding: 0.8rem;
        border: 1px solid #16a34a;
        border-radius: 8px;
        color: #16a34a;
    }

    .alert-error {
        color: #ef4444;
        font-size: 0.82rem;
    }
</style>
@endpush

@section('content')
    <div class="sparepart-stack">

        <div class="page-header-bar">
            <div>
                <h1 class="page-heading">TVS Sparepart Inventory</h1>
                <p class="page-subheading">
                    Sistem Pencatatan Stok Sparepart
                </p>
            </div>

            <button type="button"
                class="btn-ui btn-primary"
                onclick="document.getElementById('form-kategori').hidden = false">
                + Tambah Kategori
            </button>
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="surface-card" id="form-kategori"
            @if (!$errors->any()) hidden @endif>

            <h2 class="card-heading">Tambah Kategori</h2>

            <form method="POST"
                action="{{ route('sparepart.category.store') }}"
                class="category-form">

                @csrf

                <div>
                    <label for="category_code">Kode Kategori</label>
                    <input class="category-input"
                        id="category_code"
                        name="category_code"
                        value="{{ old('category_code') }}"
                        placeholder="Contoh: KAT-001"
                        maxlength="255"
                        required>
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

                <div>
                    <button type="submit" class="btn-ui btn-primary">
                        Simpan Kategori
                    </button>

                    <button type="button" class="btn-ui btn-ghost"
                        onclick="document.getElementById('form-kategori').hidden = true">
                        Batal
                    </button>
                </div>
            </form>
        </section>

        <section class="surface-card">
            <h2 class="card-heading">Daftar Kategori</h2>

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
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->category_code }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->description ?: '-' }}</td>
                                <td>{{ $category->spareparts_count }}</td>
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
                        @forelse ($spareparts as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->part_number ?? '-' }}</td>
                                <td>{{ $item->name ?? '-' }}</td>
                                <td>{{ $item->category?->name ?? '-' }}</td>
                                <td>{{ $item->unit ?? '-' }}</td>
                                <td>
                                    {{ $item->inventories->sum('quantity') }}
                                    {{ $item->unit }}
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