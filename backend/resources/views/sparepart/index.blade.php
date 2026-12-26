@extends('layouts.app')

@section('title', 'Data Sparepart — TVS Sparepart System')
@section('page-title', 'Data Sparepart')

@push('styles')
<style>
    .sparepart-stack {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .page-header-bar {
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

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .summary-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1rem 1.2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .summary-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-secondary);
        margin-bottom: 0.35rem;
    }

    .summary-value {
        font-size: 1.55rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.1;
    }

    .summary-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .icon-blue { background: rgba(59, 130, 246, 0.16); color: #3b82f6; }
    .icon-green { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .icon-rose { background: rgba(244, 63, 94, 0.16); color: #f43f5e; }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.55rem 1rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .btn-primary {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
        color: #ffffff;
    }

    .btn-primary:hover {
        background-color: var(--accent-red-hover);
        border-color: var(--accent-red-hover);
    }

    .btn-ghost {
        background-color: var(--bg-surface);
        color: var(--text-primary);
    }

    .btn-ghost:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.4);
        border-radius: 10px;
        padding: 0.8rem 1rem;
        color: #6ee7b7;
        font-size: 0.83rem;
    }

    .alert-error {
        color: #fca5a5;
        font-size: 0.78rem;
        margin-top: 0.3rem;
    }

    .surface-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.25rem;
    }

    .card-heading {
        font-size: 0.95rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 1rem;
    }

    .category-form {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }

    .form-two-col {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .field-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 0.4rem;
    }

    .category-input {
        width: 100%;
        padding: 0.6rem 0.8rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-surface);
        color: #ffffff;
        font-family: inherit;
        font-size: 0.83rem;
        outline: none;
    }

    .category-input:focus {
        border-color: var(--accent-red);
    }

    .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.6rem;
        margin-top: 0.35rem;
    }

    /* Floating Modal */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.72);
        backdrop-filter: blur(4px);
        z-index: 60;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .modal-backdrop.is-open {
        display: flex;
    }

    .modal-card {
        width: 100%;
        max-width: 520px;
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 14px;
        padding: 1.4rem;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .modal-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-surface);
        color: var(--text-secondary);
        font-size: 1.1rem;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close:hover {
        color: #ffffff;
        border-color: rgba(148, 163, 184, 0.45);
    }

    /* Tabs + Toolbar */
    .tab-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        margin-bottom: 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    .tab-group {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: var(--bg-surface);
        padding: 4px;
        border-radius: 10px;
        border: 1px solid var(--border-subtle);
    }

    .tab-btn {
        border: none;
        background: transparent;
        color: var(--text-secondary);
        padding: 0.45rem 0.9rem;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .tab-btn:hover {
        color: #ffffff;
    }

    .tab-btn.is-active {
        background: var(--accent-red);
        color: #ffffff;
    }

    .tab-count {
        font-size: 0.68rem;
        padding: 1px 6px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
    }

    .filter-controls {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        flex-wrap: wrap;
    }

    .filter-input {
        height: 36px;
        padding: 0 0.8rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background: var(--bg-surface);
        color: #ffffff;
        font-size: 0.8rem;
        outline: none;
    }

    .filter-input:focus {
        border-color: var(--accent-red);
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

    .sparepart-table th {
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

    .sparepart-table td {
        padding: 0.82rem 0.75rem;
        border-bottom: 1px solid rgba(30, 41, 59, 0.65);
        color: #e2e8f0;
        vertical-align: middle;
    }

    .sparepart-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.025);
    }

    .sparepart-table tr:last-child td {
        border-bottom: none;
    }

    .code-pill {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        color: #cbd5e1;
    }

    .cat-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        background: rgba(59, 130, 246, 0.14);
        color: #93c5fd;
    }

    .stock-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.24rem 0.65rem;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .stock-ok { background: rgba(16, 185, 129, 0.16); color: #34d399; }
    .stock-low { background: rgba(245, 158, 11, 0.16); color: #fbbf24; }
    .stock-empty { background: rgba(239, 68, 68, 0.16); color: #f87171; }

    .empty-row {
        text-align: center !important;
        color: var(--text-muted);
        padding: 1.8rem 1rem !important;
    }

    @media (max-width: 820px) {
        .summary-grid,
        .form-two-col {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    @php
        $totalStockAll = (int) $spareparts->sum(fn ($sp) => $sp->inventories->sum('quantity'));
    @endphp

    <div class="sparepart-stack">
        <div class="page-header-bar">
            <div>
                <h1 class="page-heading">Data Sparepart</h1>
                <p class="page-subheading">
                    Master data stok sparepart dan kategori PT TVS Company Indonesia
                </p>
            </div>

            <button
                type="button"
                class="btn-ui btn-primary"
                onclick="toggleCategoryForm(true)"
            >
                + Tambah Kategori
            </button>
        </div>

        <section class="summary-grid" aria-label="Ringkasan Sparepart">
            <div class="summary-card">
                <div>
                    <div class="summary-label">Total Jenis Sparepart</div>
                    <div class="summary-value">{{ number_format($spareparts->count(), 0, ',', '.') }}</div>
                </div>
                <div class="summary-icon icon-blue">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Total Stok Gudang</div>
                    <div class="summary-value">{{ number_format($totalStockAll, 0, ',', '.') }}</div>
                </div>
                <div class="summary-icon icon-green">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    </svg>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Total Kategori</div>
                    <div class="summary-value">{{ number_format($categories->count(), 0, ',', '.') }}</div>
                </div>
                <div class="summary-icon icon-rose">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z" />
                    </svg>
                </div>
            </div>
        </section>

        @if (session('success'))
            <div class="alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div
            id="form-kategori"
            class="modal-backdrop {{ $errors->any() ? 'is-open' : '' }}"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modalKategoriTitle"
        >
            <div class="modal-card">
                <div class="modal-header">
                    <h2 id="modalKategoriTitle" class="card-heading" style="margin-bottom: 0;">Tambah Kategori Baru</h2>
                    <button type="button" class="modal-close" onclick="toggleCategoryForm(false)" aria-label="Tutup">&times;</button>
                </div>

                <form method="POST" action="{{ route('sparepart.category.store') }}" class="category-form">
                    @csrf

                    <div class="form-two-col">
                        <div>
                            <label for="category_code" class="field-label">Kode Kategori</label>
                            <input
                                class="category-input"
                                id="category_code"
                                name="category_code"
                                value="{{ old('category_code') }}"
                                placeholder="Contoh: KAT-001"
                                maxlength="255"
                                required
                            >
                            @error('category_code')
                                <div class="alert-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="category_name" class="field-label">Nama Kategori</label>
                            <input
                                class="category-input"
                                id="category_name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Rantai"
                                maxlength="255"
                                required
                            >
                            @error('name')
                                <div class="alert-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="field-label">Deskripsi (Opsional)</label>
                        <textarea
                            class="category-input"
                            id="description"
                            name="description"
                            rows="3"
                            maxlength="1000"
                            placeholder="Deskripsi singkat kategori..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="alert-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-ui btn-ghost" onclick="toggleCategoryForm(false)">Batal</button>
                        <button type="submit" class="btn-ui btn-primary">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>

        <section class="surface-card">
            <div class="tab-toolbar">
                <div class="tab-group" role="tablist">
                    <button
                        type="button"
                        id="tabSparepartBtn"
                        class="tab-btn is-active"
                        onclick="switchTab('sparepart')"
                    >
                        <span>Daftar Sparepart</span>
                        <span class="tab-count">{{ $spareparts->count() }}</span>
                    </button>
                    <button
                        type="button"
                        id="tabCategoryBtn"
                        class="tab-btn"
                        onclick="switchTab('category')"
                    >
                        <span>Daftar Kategori</span>
                        <span class="tab-count">{{ $categories->count() }}</span>
                    </button>
                </div>

                <div id="sparepartFilters" class="filter-controls">
                    <input
                        type="search"
                        id="sparepartSearch"
                        class="filter-input"
                        placeholder="Cari kode atau nama sparepart..."
                    >
                    <select id="categoryFilter" class="filter-input">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ strtolower($category->name) }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Panel 1: Daftar Sparepart --}}
            <div id="panelSparepart" class="table-wrap">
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
                    <tbody id="sparepartTableBody">
                        @forelse ($spareparts as $item)
                            @php
                                $qty = (int) $item->inventories->sum('quantity');
                                $stockClass = $qty <= 0 ? 'stock-empty' : ($qty <= 5 ? 'stock-low' : 'stock-ok');
                            @endphp
                            <tr
                                data-search="{{ strtolower(($item->part_number ?? '') . ' ' . ($item->name ?? '') . ' ' . ($item->category?->name ?? '')) }}"
                                data-category="{{ strtolower($item->category?->name ?? '') }}"
                            >
                                <td>{{ $loop->iteration }}</td>
                                <td><span class="code-pill">{{ $item->part_number ?? '-' }}</span></td>
                                <td><strong>{{ $item->name ?? '-' }}</strong></td>
                                <td><span class="cat-pill">{{ $item->category?->name ?? '-' }}</span></td>
                                <td>{{ $item->unit ?? '-' }}</td>
                                <td>
                                    <span class="stock-pill {{ $stockClass }}">
                                        {{ $qty }} {{ $item->unit }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-row">Belum ada data sparepart.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Panel 2: Daftar Kategori --}}
            <div id="panelCategory" class="table-wrap" hidden>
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
                                <td><span class="code-pill">{{ $category->category_code }}</span></td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>{{ $category->description ?: '-' }}</td>
                                <td>
                                    <span class="cat-pill">{{ $category->spareparts_count }} item</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-row">Belum ada kategori sparepart.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    function toggleCategoryForm(show) {
        const modal = document.getElementById('form-kategori');
        if (!modal) return;
        modal.classList.toggle('is-open', show);
        if (show) {
            document.getElementById('category_code')?.focus();
        }
    }

    document.getElementById('form-kategori')?.addEventListener('click', function (event) {
        if (event.target === this) {
            toggleCategoryForm(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            toggleCategoryForm(false);
        }
    });

    function switchTab(tab) {
        const isSparepart = tab === 'sparepart';
        document.getElementById('panelSparepart').hidden = !isSparepart;
        document.getElementById('panelCategory').hidden = isSparepart;
        document.getElementById('sparepartFilters').style.display = isSparepart ? 'flex' : 'none';
        document.getElementById('tabSparepartBtn').classList.toggle('is-active', isSparepart);
        document.getElementById('tabCategoryBtn').classList.toggle('is-active', !isSparepart);
    }

    (function () {
        const searchInput = document.getElementById('sparepartSearch');
        const categorySelect = document.getElementById('categoryFilter');
        const rows = Array.from(document.querySelectorAll('#sparepartTableBody tr[data-search]'));

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const cat = (categorySelect?.value || '').trim().toLowerCase();

            rows.forEach(function (row) {
                const matchText = q === '' || (row.dataset.search || '').includes(q);
                const matchCat = cat === '' || (row.dataset.category || '') === cat;
                row.style.display = (matchText && matchCat) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', applyFilters);
        categorySelect?.addEventListener('change', applyFilters);
    })();
</script>
@endpush
