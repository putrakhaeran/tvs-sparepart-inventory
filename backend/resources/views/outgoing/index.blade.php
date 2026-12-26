@extends('layouts.app')

@section('title', 'Barang Keluar — TVS Sparepart System')
@section('page-title', 'Barang Keluar')

@push('styles')
<style>
    .outgoing-stack {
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

    .header-actions {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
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

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .summary-card {
        background-color: var(--bg-card);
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

    .summary-badge {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .badge-pending { background-color: rgba(245, 158, 11, 0.16); color: #f59e0b; }
    .badge-issued { background-color: rgba(16, 185, 129, 0.16); color: #10b981; }
    .badge-rejected { background-color: rgba(239, 68, 68, 0.16); color: #ef4444; }

    .alert-box {
        border-radius: 10px;
        padding: 0.8rem 1rem;
        font-size: 0.83rem;
        line-height: 1.45;
    }

    .alert-box-success {
        background-color: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.4);
        color: #6ee7b7;
    }

    .alert-box-error {
        background-color: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    .alert-box ul {
        padding-left: 1.15rem;
    }

    .surface-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.25rem;
    }

    .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .toolbar-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #ffffff;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.55rem;
    }

    .filter-control {
        height: 38px;
        padding: 0 0.8rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background-color: var(--bg-surface);
        color: #ffffff;
        font-size: 0.82rem;
        outline: none;
    }

    .filter-control:focus {
        border-color: var(--accent-red);
    }

    .table-wrap {
        overflow-x: auto;
    }

    .outgoing-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .outgoing-table th {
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

    .outgoing-table td {
        padding: 0.85rem 0.75rem;
        border-bottom: 1px solid rgba(30, 41, 59, 0.65);
        color: #e2e8f0;
        vertical-align: top;
    }

    .outgoing-table tr:last-child td {
        border-bottom: none;
    }

    .meta-sub {
        font-size: 0.73rem;
        color: var(--text-muted);
        margin-top: 0.2rem;
    }

    .detail-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .stock-ok {
        color: #34d399;
        font-size: 0.74rem;
    }

    .stock-low {
        color: #f87171;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.24rem 0.6rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        white-space: nowrap;
    }

    .status-pending { background-color: rgba(245, 158, 11, 0.16); color: #fbbf24; }
    .status-issued { background-color: rgba(16, 185, 129, 0.16); color: #34d399; }
    .status-rejected { background-color: rgba(239, 68, 68, 0.16); color: #f87171; }

    .action-stack {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
    }

    .btn-approve {
        background-color: #10b981;
        color: #ffffff;
        border: none;
        border-radius: 7px;
        padding: 0.42rem 0.75rem;
        font-size: 0.76rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-approve:hover {
        background-color: #059669;
    }

    .btn-reject {
        background-color: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.4);
        border-radius: 7px;
        padding: 0.4rem 0.75rem;
        font-size: 0.76rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-reject:hover {
        background-color: #ef4444;
        color: #ffffff;
    }

    .muted-note {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .empty-row {
        text-align: center;
        padding: 2rem 1rem !important;
        color: var(--text-muted);
    }

    .pagination-box {
        margin-top: 1rem;
    }

    /* Reject Modal */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background-color: rgba(2, 6, 23, 0.75);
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
        max-width: 440px;
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.35rem;
    }

    .modal-title {
        font-size: 1rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 0.35rem;
    }

    .modal-desc {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 1rem;
    }

    .modal-textarea {
        width: 100%;
        min-height: 92px;
        padding: 0.7rem 0.85rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background-color: var(--bg-surface);
        color: #ffffff;
        font-family: inherit;
        font-size: 0.83rem;
        resize: vertical;
        outline: none;
        margin-bottom: 1rem;
    }

    .modal-textarea:focus {
        border-color: var(--accent-red);
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.55rem;
    }

    @media (max-width: 820px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        .no-print, .sidebar, .topbar {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="outgoing-stack">
        <div class="page-header-bar">
            <div>
                <h1 class="page-heading">Barang Keluar</h1>
                <p class="page-subheading">Pengajuan dan validasi pengeluaran sparepart departemen</p>
            </div>

            <div class="header-actions no-print">
                <a href="{{ route('outgoing.create') }}" class="btn-ui btn-ui-primary">+ Ajukan Barang Keluar</a>
                <button type="button" onclick="window.print()" class="btn-ui btn-ui-ghost">Cetak</button>
            </div>
        </div>

        <section class="summary-grid" aria-label="Ringkasan Status Barang Keluar">
            <div class="summary-card">
                <div>
                    <div class="summary-label">Menunggu Validasi</div>
                    <div class="summary-value">{{ number_format($summary['pending'] ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="summary-badge badge-pending">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Disetujui / Dikeluarkan</div>
                    <div class="summary-value">{{ number_format($summary['issued'] ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="summary-badge badge-issued">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="summary-label">Ditolak</div>
                    <div class="summary-value">{{ number_format($summary['rejected'] ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="summary-badge badge-rejected">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="15" y1="9" x2="9" y2="15" />
                        <line x1="9" y1="9" x2="15" y2="15" />
                    </svg>
                </div>
            </div>
        </section>

        @if (session('success'))
            <div class="alert-box alert-box-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-box alert-box-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="surface-card">
            <div class="toolbar">
                <h2 class="toolbar-title">Daftar Permintaan Barang Keluar</h2>

                <form method="GET" action="{{ route('outgoing.index') }}" class="filter-form no-print">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari kode / departemen / sparepart..."
                        class="filter-control"
                    >

                    <select name="status" class="filter-control">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected($status === 'pending')>Pending</option>
                        <option value="issued" @selected($status === 'issued')>Issued</option>
                        <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                    </select>

                    <button type="submit" class="btn-ui btn-ui-primary">Filter</button>
                    @if ($search !== '' || $status !== '')
                        <a href="{{ route('outgoing.index') }}" class="btn-ui btn-ui-ghost">Reset</a>
                    @endif
                </form>
            </div>

            <div class="table-wrap">
                <table class="outgoing-table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Pemohon</th>
                            <th>Departemen</th>
                            <th>Sparepart &amp; Jumlah</th>
                            <th>Status</th>
                            <th>Catatan &amp; Validasi</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $isAdmin = auth()->user()?->role === 'admin';
                        @endphp
                        @forelse ($outgoingRequests as $reqItem)
                            @php
                                $statusLower = strtolower((string) $reqItem->status);
                                $badgeClass = match ($statusLower) {
                                    'pending' => 'status-pill status-pending',
                                    'issued' => 'status-pill status-issued',
                                    'rejected' => 'status-pill status-rejected',
                                    default => 'status-pill',
                                };
                                $validation = $reqItem->validation;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $reqItem->request_code }}</strong>
                                    <div class="meta-sub">
                                        {{ $reqItem->created_at?->format('d M Y, H:i') ?? '-' }}
                                        &middot; {{ $reqItem->requester?->name ?? '-' }}
                                    </div>
                                </td>
                                <td>{{ $reqItem->department?->name ?? '-' }}</td>
                                <td>
                                    @if ($reqItem->items->isNotEmpty())
                                        <ul class="detail-list">
                                            @foreach ($reqItem->items as $detail)
                                                @php
                                                    $stokTersedia = (int) ($detail->sparepart?->inventories?->sum('quantity') ?? 0);
                                                    $stokCukup = $stokTersedia >= (int) $detail->quantity_requested;
                                                @endphp
                                                <li>
                                                    {{ $detail->sparepart?->name ?? '-' }}
                                                    <strong>({{ $detail->quantity_requested }} {{ $detail->sparepart?->unit ?? 'pcs' }})</strong>
                                                    @if ($statusLower === 'pending')
                                                        <span class="{{ $stokCukup ? 'stock-ok' : 'stock-low' }}">
                                                            &middot; stok: {{ $stokTersedia }}
                                                        </span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="muted-note">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="{{ $badgeClass }}">{{ strtoupper($reqItem->status) }}</span>
                                </td>
                                <td>
                                    <div>{{ $reqItem->notes ?: '-' }}</div>
                                    @if ($validation)
                                        <div class="meta-sub">
                                            {{ $validation->status === 'rejected' ? 'Ditolak' : 'Disetujui' }}
                                            oleh {{ $validation->validator?->name ?? 'Admin' }}
                                            ({{ $validation->validated_at?->format('d M Y H:i') ?? '-' }})
                                            @if ($validation->notes)
                                                <br>Alasan: {{ $validation->notes }}
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="no-print">
                                    @if ($statusLower === 'pending')
                                        @if ($isAdmin)
                                            <div class="action-stack">
                                                <form
                                                    method="POST"
                                                    action="{{ route('outgoing.issue', $reqItem) }}"
                                                    onsubmit="return confirm('Setujui dan keluarkan barang untuk {{ $reqItem->request_code }}? Stok akan otomatis berkurang.');"
                                                >
                                                    @csrf
                                                    <button type="submit" class="btn-approve">Setuju</button>
                                                </form>

                                                <button
                                                    type="button"
                                                    class="btn-reject"
                                                    onclick="openRejectModal('{{ route('outgoing.reject', $reqItem) }}', '{{ $reqItem->request_code }}')"
                                                >
                                                    Tolak
                                                </button>
                                            </div>
                                        @else
                                            <span class="muted-note">Menunggu admin</span>
                                        @endif
                                    @else
                                        <span class="muted-note">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-row">
                                    Belum ada data permintaan barang keluar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-box">
                {{ $outgoingRequests->links() }}
            </div>
        </section>
    </div>

    <div id="rejectModal" class="modal-backdrop no-print" role="dialog" aria-modal="true" aria-labelledby="rejectModalTitle">
        <div class="modal-card">
            <h3 id="rejectModalTitle" class="modal-title">Tolak Permintaan Barang Keluar</h3>
            <p id="rejectModalDesc" class="modal-desc">Masukkan alasan penolakan. Stok gudang tidak akan berubah.</p>

            <form id="rejectForm" method="POST" action="">
                @csrf
                <textarea
                    id="rejectNotesInput"
                    name="notes"
                    class="modal-textarea"
                    placeholder="Contoh: Jumlah melebihi kuota departemen atau salah pilih sparepart..."
                    required
                ></textarea>

                <div class="modal-actions">
                    <button type="button" class="btn-ui btn-ui-ghost" onclick="closeRejectModal()">Batal</button>
                    <button type="submit" class="btn-ui btn-ui-primary">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openRejectModal(actionUrl, requestCode) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        const desc = document.getElementById('rejectModalDesc');
        const input = document.getElementById('rejectNotesInput');

        form.action = actionUrl;
        desc.textContent = 'Alasan penolakan untuk ' + requestCode + '. Stok gudang tidak akan berubah.';
        input.value = '';
        modal.classList.add('is-open');
        input.focus();
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('is-open');
    }

    document.getElementById('rejectModal')?.addEventListener('click', function (event) {
        if (event.target === this) {
            closeRejectModal();
        }
    });
</script>
@endpush
