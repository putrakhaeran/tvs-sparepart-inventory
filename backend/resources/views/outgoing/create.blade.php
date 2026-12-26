@extends('layouts.app')

@section('title', 'Ajukan Barang Keluar — TVS Sparepart System')
@section('page-title', 'Ajukan Barang Keluar')

@push('styles')
<style>
    .create-stack {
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
        line-height: 1.3;
    }

    .page-subheading {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin-top: 0.2rem;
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
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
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
        background-color: var(--bg-card);
        color: var(--text-primary);
    }

    .btn-ui-ghost:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }

    .btn-ui-blue {
        background-color: rgba(59, 130, 246, 0.16);
        border-color: rgba(59, 130, 246, 0.4);
        color: #93c5fd;
    }

    .btn-ui-blue:hover {
        background-color: rgba(59, 130, 246, 0.26);
    }

    .btn-ui-danger {
        background-color: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    .btn-ui-danger:hover {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
        color: #ffffff;
    }

    .surface-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.25rem;
    }

    .alert-box-error {
        background-color: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #fca5a5;
        border-radius: 10px;
        padding: 0.8rem 1rem;
        font-size: 0.84rem;
    }

    .alert-box-error ul {
        padding-left: 1.15rem;
    }

    .form-section {
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .field-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .field-control {
        width: 100%;
        padding: 0.6rem 0.78rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background-color: var(--bg-body);
        color: var(--text-primary);
        font-size: 0.84rem;
        font-family: inherit;
    }

    .field-control:focus {
        outline: none;
        border-color: var(--accent-red);
    }

    textarea.field-control {
        min-height: 76px;
        resize: vertical;
    }

    .items-box {
        border: 1px solid var(--border-subtle);
        background-color: var(--bg-surface);
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .item-row {
        display: grid;
        grid-template-columns: minmax(200px, 2fr) minmax(110px, 0.8fr) minmax(160px, 1.4fr) auto;
        gap: 0.75rem;
        align-items: end;
    }

    .item-col {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .item-col-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--text-secondary);
    }

    .form-footer-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
        margin-top: 0.25rem;
    }

    @media (max-width: 820px) {
        .item-row {
            grid-template-columns: 1fr;
            align-items: stretch;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid var(--border-subtle);
        }

        .item-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
    }
</style>
@endpush

@section('content')
    <div class="create-stack">
        <div class="page-header-bar">
            <div>
                <h1 class="page-heading">Ajukan Permintaan Barang Keluar</h1>
                <p class="page-subheading">Permintaan baru disimpan berstatus PENDING (stok belum terpotong)</p>
            </div>

            <a href="{{ route('outgoing.index') }}" class="btn-ui btn-ui-ghost">Kembali ke Daftar</a>
        </div>

        @if ($errors->any())
            <div class="alert-box-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="surface-card">
            <form method="POST" action="{{ route('outgoing.store') }}" class="form-section" id="outgoingCreateForm">
                @csrf

                <div class="field-group">
                    <label for="department_id" class="field-label">Departemen Tujuan</label>
                    <select name="department_id" id="department_id" class="field-control" required>
                        <option value="">-- Pilih Departemen --</option>
                        @foreach ($departments ?? [] as $department)
                            <option value="{{ $department->id }}" @selected((string) old('department_id') === (string) $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-group">
                    <label for="notes" class="field-label">Catatan Permintaan (Opsional)</label>
                    <textarea
                        name="notes"
                        id="notes"
                        class="field-control"
                        placeholder="Keperluan unit / catatan tambahan..."
                    >{{ old('notes') }}</textarea>
                </div>

                <div class="field-group">
                    <span class="field-label">Daftar Sparepart Diminta</span>

                    <div id="sparepartRows" class="items-box">
                        @php
                            $oldItems = old('items', [
                                ['sparepart_id' => '', 'quantity_requested' => 1, 'notes' => '']
                            ]);
                        @endphp

                        @foreach ($oldItems as $idx => $itemRow)
                            <div class="item-row">
                                <div class="item-col">
                                    <label class="item-col-label">Sparepart (Stok Tersedia)</label>
                                    <select name="items[{{ $idx }}][sparepart_id]" class="field-control sparepart-select" onchange="syncRowStockLimit(this)" required>
                                        <option value="" data-stock="0">-- Pilih Sparepart --</option>
                                        @foreach ($spareparts ?? [] as $sparepart)
                                            @php
                                                $stok = (int) ($sparepart->inventories?->sum('quantity') ?? $sparepart->stock ?? 0);
                                            @endphp
                                            <option
                                                value="{{ $sparepart->id }}"
                                                data-stock="{{ $stok }}"
                                                @disabled($stok <= 0)
                                                @selected((string) ($itemRow['sparepart_id'] ?? '') === (string) $sparepart->id)
                                            >
                                                {{ $sparepart->name }} ({{ $stok > 0 ? "Stok: {$stok} " . ($sparepart->unit ?? 'pcs') : 'Stok Habis' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="item-col">
                                    <label class="item-col-label">Jumlah Diminta</label>
                                    <input
                                        type="number"
                                        name="items[{{ $idx }}][quantity_requested]"
                                        value="{{ $itemRow['quantity_requested'] ?? 1 }}"
                                        min="1"
                                        class="field-control qty-input"
                                        required
                                    >
                                </div>

                                <div class="item-col">
                                    <label class="item-col-label">Catatan Item</label>
                                    <input
                                        type="text"
                                        name="items[{{ $idx }}][notes]"
                                        value="{{ $itemRow['notes'] ?? '' }}"
                                        placeholder="Opsional"
                                        class="field-control"
                                    >
                                </div>

                                <button type="button" class="btn-ui btn-ui-danger" onclick="removeItemRow(this)">Hapus</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-footer-actions">
                    <button type="button" id="addItemBtn" class="btn-ui btn-ui-blue">+ Tambah Baris Sparepart</button>
                    <button type="submit" id="submitOutgoingBtn" class="btn-ui btn-ui-primary">Simpan Permintaan</button>
                </div>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    let itemRowIndex = {{ count($oldItems) }};

    const sparepartOptionsHtml = `
        <option value="" data-stock="0">-- Pilih Sparepart --</option>
        @foreach ($spareparts ?? [] as $sparepart)
            @php
                $stok = (int) ($sparepart->inventories?->sum('quantity') ?? $sparepart->stock ?? 0);
            @endphp
            <option value="{{ $sparepart->id }}" data-stock="{{ $stok }}" {{ $stok <= 0 ? 'disabled' : '' }}>
                {{ e($sparepart->name) }} ({{ $stok > 0 ? 'Stok: ' . $stok . ' ' . e($sparepart->unit ?? 'pcs') : 'Stok Habis' }})
            </option>
        @endforeach
    `;

    function syncRowStockLimit(selectEl) {
        const row = selectEl.closest('.item-row');
        const qtyInput = row?.querySelector('.qty-input');
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const maxStock = parseInt(selectedOption?.dataset?.stock || '0', 10);

        if (!qtyInput) return;

        if (maxStock > 0) {
            qtyInput.max = String(maxStock);
            if (parseInt(qtyInput.value || '1', 10) > maxStock) {
                qtyInput.value = String(maxStock);
            }
        } else {
            qtyInput.removeAttribute('max');
        }
    }

    document.querySelectorAll('.sparepart-select').forEach(syncRowStockLimit);

    document.getElementById('addItemBtn')?.addEventListener('click', function () {
        const container = document.getElementById('sparepartRows');
        if (!container) return;

        const row = document.createElement('div');
        row.className = 'item-row';
        row.innerHTML = `
            <div class="item-col">
                <label class="item-col-label">Sparepart (Stok Tersedia)</label>
                <select name="items[${itemRowIndex}][sparepart_id]" class="field-control sparepart-select" onchange="syncRowStockLimit(this)" required>
                    ${sparepartOptionsHtml}
                </select>
            </div>
            <div class="item-col">
                <label class="item-col-label">Jumlah Diminta</label>
                <input type="number" name="items[${itemRowIndex}][quantity_requested]" value="1" min="1" class="field-control qty-input" required>
            </div>
            <div class="item-col">
                <label class="item-col-label">Catatan Item</label>
                <input type="text" name="items[${itemRowIndex}][notes]" placeholder="Opsional" class="field-control">
            </div>
            <button type="button" class="btn-ui btn-ui-danger" onclick="removeItemRow(this)">Hapus</button>
        `;

        container.appendChild(row);
        itemRowIndex++;
    });

    document.getElementById('outgoingCreateForm')?.addEventListener('submit', function () {
        const submitBtn = document.getElementById('submitOutgoingBtn');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        }
    });

    function removeItemRow(button) {
        const container = document.getElementById('sparepartRows');
        if (!container) return;

        const rows = container.querySelectorAll('.item-row');
        if (rows.length <= 1) {
            return;
        }

        button.closest('.item-row')?.remove();
    }
</script>
@endpush