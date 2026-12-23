@extends('layouts.app')

@section('title', 'Barang Masuk - TVS Sparepart System')
@section('page-title', 'Barang Masuk')

@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: {
      extend: {
        fontFamily: {
          sans: ['Inter', 'system-ui', 'sans-serif'],
          mono: ['JetBrains Mono', 'ui-monospace', 'SFMono-Regular', 'monospace'],
        },
        colors: {
          bgBase: '#090E1A',
          surface: '#0A1220',
          elevated: '#101B2E',
          hairline: '#1E2D45',
          racingRed: '#D9232E',
          racingRedHover: '#D91E2A',
        },
      },
    },
  };
</script>
<style>
  .tabular-nums { font-variant-numeric: tabular-nums; }
  .tvs-drawer-backdrop.is-open { display: block; }
  .tvs-drawer.is-open { transform: translateX(0); }
</style>
@endpush

@section('content')
@php
    $collection = $incomingRequests->getCollection();
    $totalRequests = method_exists($incomingRequests, 'total') ? $incomingRequests->total() : $collection->count();

    $pendingRequests = 0;
    $completedRequests = 0;
    $pendingValidationCount = 0;
    $totalItemsCount = 0;
    $totalQtyCount = 0;
    $remainingQtyCount = 0;
    $approvedQtyCount = 0;

    foreach ($collection as $r) {
        $st = strtolower((string) $r->status);
        if ($st === 'pending') {
            $pendingRequests++;
        } elseif ($st === 'completed') {
            $completedRequests++;
        }

        foreach ($r->items as $i) {
            $totalItemsCount++;
            $reqQty = (int) $i->quantity_requested;
            $totalQtyCount += $reqQty;

            $received = 0;
            foreach ($i->incomingGoods as $g) {
                $validation = $g->validations->first();
                if (!$validation) {
                    $pendingValidationCount++;
                } elseif ($validation->status === 'approved') {
                    $approvedQtyCount += (int) $g->quantity_received;
                }
                if (!$g->validations->contains('status', 'rejected')) {
                    $received += (int) $g->quantity_received;
                }
            }
            $remainingQtyCount += max(0, $reqQty - $received);
        }
    }
@endphp

<div class="space-y-5 text-slate-100">
    {{-- Header + Primary CTA --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Barang Masuk</h2>
            <p class="mt-0.5 text-sm text-slate-400">Daftar pengajuan dan penerimaan sparepart TVS</p>
        </div>

        <a
            href="{{ route('incoming.ocr.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-[#D9232E] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#D91E2A]"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Upload Faktur OCR</span>
        </a>
    </div>

    {{-- KPI Summary Strip --}}
    <section class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-xl border border-[#1E2D45] bg-[#0A1220] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Pengajuan</p>
            <p class="mt-1.5 text-2xl font-bold text-white tabular-nums">{{ $totalRequests }}</p>
            <p class="mt-1 text-xs text-slate-500">Halaman {{ $incomingRequests->currentPage() }}</p>
        </div>
        <div class="rounded-xl border border-[#1E2D45] bg-[#0A1220] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-400/90">Pending</p>
            <p class="mt-1.5 text-2xl font-bold text-amber-300 tabular-nums">{{ $pendingRequests }}</p>
            <p class="mt-1 text-xs text-slate-500 tabular-nums">Sisa {{ $remainingQtyCount }} Pcs</p>
        </div>
        <div class="rounded-xl border border-[#1E2D45] bg-[#0A1220] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-400/90">Approved / Selesai</p>
            <p class="mt-1.5 text-2xl font-bold text-emerald-300 tabular-nums">{{ $completedRequests }}</p>
            <p class="mt-1 text-xs text-slate-500 tabular-nums">{{ $approvedQtyCount }} Pcs tervalidasi</p>
        </div>
        <div class="rounded-xl border border-[#1E2D45] bg-[#0A1220] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Item</p>
            <p class="mt-1.5 text-2xl font-bold text-white tabular-nums">{{ $totalItemsCount }}</p>
            <p class="mt-1 text-xs text-slate-500 tabular-nums">{{ $pendingValidationCount }} tunggu validasi</p>
        </div>
    </section>

    {{-- Main Card Table --}}
    <section class="rounded-xl border border-[#1E2D45] bg-[#0A1220] shadow-lg">
        <div class="flex flex-col gap-4 border-b border-[#1E2D45] p-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-base font-semibold text-white">Daftar Pengajuan Barang Masuk</h3>
                <p class="text-xs text-slate-400">Klik <span class="font-medium text-slate-200">Verifikasi</span> untuk memproses penerimaan &amp; validasi per sparepart.</p>
            </div>

            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35" stroke-linecap="round"/>
                    </svg>
                    <input
                        id="tvsSearchInput"
                        type="text"
                        placeholder="Cari kode, faktur, supplier..."
                        class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] py-2 pl-9 pr-3 text-xs text-white placeholder-slate-500 outline-none transition focus:border-[#D9232E] sm:w-56"
                    />
                </div>

                <div class="inline-flex rounded-lg border border-[#1E2D45] bg-[#090E1A] p-1 text-xs">
                    <button type="button" data-filter="ALL" class="tvs-filter-btn rounded-md bg-[#101B2E] px-3 py-1.5 font-medium text-white transition">Semua</button>
                    <button type="button" data-filter="pending" class="tvs-filter-btn rounded-md px-3 py-1.5 font-medium text-slate-400 transition hover:text-white">Pending</button>
                    <button type="button" data-filter="completed" class="tvs-filter-btn rounded-md px-3 py-1.5 font-medium text-slate-400 transition hover:text-white">Completed</button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="tvsIncomingTable" class="w-full min-w-[980px] border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-[#1E2D45] bg-[#101B2E]/90 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="px-4 py-3.5 w-14">NO</th>
                        <th class="px-4 py-3.5 w-48">KODE</th>
                        <th class="px-4 py-3.5 w-36">NO. FAKTUR</th>
                        <th class="px-4 py-3.5 w-32">TGL FAKTUR</th>
                        <th class="px-4 py-3.5 w-32">TGL AJUAN</th>
                        <th class="px-4 py-3.5 w-48">SUPPLIER</th>
                        <th class="px-4 py-3.5">SPAREPART &amp; JUMLAH</th>
                        <th class="px-4 py-3.5 w-28">STATUS</th>
                        <th class="px-4 py-3.5 w-44">CATATAN</th>
                        <th class="px-4 py-3.5 w-36 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1E2D45]">
                    @forelse ($incomingRequests as $index => $req)
                        @php
                            $statusLower = strtolower((string) $req->status);
                            $supplierLabel = $req->supplier_name ?: ($req->supplier?->name ?? '-');
                            $searchBlob = strtolower(
                                $req->request_code . ' ' .
                                ($req->invoice_number ?? '') . ' ' .
                                $supplierLabel . ' ' .
                                ($req->notes ?? '')
                            );

                            $pendingItemsCount = 0;
                            $unvalidatedCount = 0;
                            foreach ($req->items as $item) {
                                $received = 0;
                                foreach ($item->incomingGoods as $good) {
                                    if ($good->validations->isEmpty()) {
                                        $unvalidatedCount++;
                                    }
                                    if (!$good->validations->contains('status', 'rejected')) {
                                        $received += (int) $good->quantity_received;
                                    }
                                }
                                if (((int) $item->quantity_requested - $received) > 0) {
                                    $pendingItemsCount++;
                                }
                            }
                            $badgeCount = $pendingItemsCount + $unvalidatedCount;
                        @endphp
                        <tr data-status="{{ $statusLower }}" data-search="{{ $searchBlob }}" class="transition hover:bg-[#101B2E]/55">
                            <td class="px-4 py-4 font-medium text-slate-300 tabular-nums">{{ $incomingRequests->firstItem() + $index }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-1.5">
                                    <span class="max-w-[140px] truncate font-mono text-xs text-slate-200" title="{{ $req->request_code }}">
                                        {{ $req->request_code }}
                                    </span>
                                    <button
                                        type="button"
                                        onclick="tvsCopyCode(@js($req->request_code), this)"
                                        class="rounded border border-[#1E2D45] bg-[#101B2E] px-1.5 py-0.5 text-[10px] text-slate-300 hover:border-slate-500 hover:text-white"
                                    >
                                        Salin
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap font-mono text-xs font-medium text-white">{{ $req->invoice_number ?? '-' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-xs text-slate-300 tabular-nums">
                                {{ $req->invoice_date ? \Carbon\Carbon::parse($req->invoice_date)->format('d M Y') : '-' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-xs text-slate-300 tabular-nums">
                                {{ $req->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-4 text-xs font-medium text-slate-200">{{ $supplierLabel }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5 max-w-[300px]">
                                    @foreach ($req->items as $item)
                                        <span class="inline-flex items-center gap-1.5 rounded-md border border-[#1E2D45] bg-[#101B2E] px-2 py-0.5 text-xs text-slate-200">
                                            {{ $item->sparepart?->name ?? '-' }}
                                            <strong class="tabular-nums font-semibold">{{ $item->quantity_requested }} {{ $item->sparepart?->unit ?? '' }}</strong>
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if ($statusLower === 'pending')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/35 bg-amber-500/15 px-2.5 py-1 text-[11px] font-semibold text-amber-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>PENDING
                                    </span>
                                @elseif ($statusLower === 'completed')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/35 bg-emerald-500/15 px-2.5 py-1 text-[11px] font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>COMPLETED
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-slate-500/35 bg-slate-500/15 px-2.5 py-1 text-[11px] font-semibold text-slate-300">
                                        {{ strtoupper($req->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-400">{{ $req->notes ?? '-' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-right">
                                <button
                                    type="button"
                                    onclick="openTvsDrawer({{ $req->id }})"
                                    class="inline-flex items-center gap-1.5 rounded-lg {{ $statusLower === 'pending' ? 'bg-[#D9232E] text-white hover:bg-[#D91E2A]' : 'border border-[#1E2D45] bg-[#101B2E] text-slate-200 hover:bg-[#16243D]' }} px-3 py-1.5 text-xs font-semibold transition"
                                >
                                    <span>{{ $statusLower === 'pending' ? 'Verifikasi' : 'Detail' }}</span>
                                    @if ($badgeCount > 0)
                                        <span class="rounded-full bg-black/30 px-1.5 py-0.5 text-[10px] tabular-nums">{{ $badgeCount }}</span>
                                    @endif
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-5 py-10 text-center text-sm text-slate-400">
                                Belum ada pengajuan barang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-[#1E2D45] px-5 py-3 text-xs text-slate-400">
            {{ $incomingRequests->links() }}
        </div>
    </section>
</div>

{{-- Drawer Backdrop --}}
<div id="tvsDrawerBackdrop" onclick="closeAllTvsDrawers()" class="tvs-drawer-backdrop fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-xs"></div>

{{-- Slide-Over Drawers per Pengajuan --}}
@foreach ($incomingRequests as $req)
    @php $supplierLabel = $req->supplier_name ?: ($req->supplier?->name ?? '-'); @endphp
    <aside id="tvsDrawer-{{ $req->id }}" class="tvs-drawer fixed inset-y-0 right-0 z-[60] flex w-full max-w-lg translate-x-full flex-col border-l border-[#1E2D45] bg-[#0A1220] shadow-2xl transition-transform duration-200">
        <div class="flex items-start justify-between border-b border-[#1E2D45] px-5 py-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="rounded bg-[#D9232E]/15 px-2 py-0.5 font-mono text-xs font-semibold text-[#D9232E]">
                        {{ $req->invoice_number ?? $req->request_code }}
                    </span>
                    <span class="rounded-full border border-[#1E2D45] bg-[#101B2E] px-2.5 py-0.5 text-[11px] font-semibold text-slate-200 uppercase">
                        {{ $req->status }}
                    </span>
                </div>
                <h3 class="mt-1.5 text-base font-semibold text-white">Verifikasi Penerimaan Sparepart</h3>
                <p class="text-xs text-slate-400">{{ $supplierLabel }} &bull; {{ $req->request_code }}</p>
            </div>
            <button type="button" onclick="closeAllTvsDrawers()" class="rounded-lg p-1.5 text-slate-400 hover:bg-[#101B2E] hover:text-white" aria-label="Tutup drawer">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div class="flex-1 space-y-5 overflow-y-auto p-5">
            @if ($req->status === 'pending')
                <div class="space-y-3">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-amber-300">Menunggu Penerimaan</h4>
                    @foreach ($req->items as $item)
                        @php
                            $received = 0;
                            foreach ($item->incomingGoods as $good) {
                                if (!$good->validations->contains('status', 'rejected')) {
                                    $received += (int) $good->quantity_received;
                                }
                            }
                            $remaining = (int) $item->quantity_requested - $received;
                        @endphp
                        @if ($remaining > 0)
                            <form method="POST" action="{{ route('incoming.receive') }}" class="rounded-xl border border-[#1E2D45] bg-[#101B2E]/80 p-4 space-y-3">
                                @csrf
                                <input type="hidden" name="incoming_request_item_id" value="{{ $item->id }}">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $item->sparepart?->name ?? '-' }}</p>
                                        <p class="text-xs text-slate-400 tabular-nums">
                                            Sisa: <span class="font-semibold text-amber-300">{{ $remaining }}</span> / {{ $item->quantity_requested }} {{ $item->sparepart?->unit ?? '' }}
                                        </p>
                                    </div>
                                    <span class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-semibold text-amber-300">PENDING</span>
                                </div>

                                <div class="flex flex-col gap-2 sm:flex-row">
                                    <input
                                        type="number"
                                        name="quantity_received"
                                        min="1"
                                        max="{{ $remaining }}"
                                        required
                                        class="w-full rounded-lg border border-[#1E2D45] bg-[#090E1A] px-3 py-2 text-xs font-semibold text-white tabular-nums outline-none focus:border-[#D9232E] sm:w-28"
                                    />
                                    <button type="submit" class="rounded-lg bg-[#D9232E] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#D91E2A]">
                                        Terima
                                    </button>
                                </div>
                            </form>
                        @endif
                    @endforeach
                </div>
            @endif

            <div class="space-y-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-emerald-300">Riwayat Penerimaan &amp; Validasi</h4>
                @php $hasGoods = false; @endphp
                @foreach ($req->items as $item)
                    @foreach ($item->incomingGoods as $good)
                        @php
                            $hasGoods = true;
                            $validation = $good->validations->first();
                        @endphp
                        <div class="rounded-xl border border-[#1E2D45] bg-[#090E1A] p-3.5 text-xs space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-white">{{ $item->sparepart?->name ?? '-' }}</p>
                                    <p class="text-slate-300 tabular-nums">
                                        Diterima: <span class="font-semibold text-white">{{ $good->quantity_received }} {{ $item->sparepart?->unit ?? '' }}</span>
                                    </p>
                                </div>
                                @if (!$validation)
                                    <span class="rounded bg-amber-500/15 px-2 py-0.5 text-[10px] font-semibold text-amber-300">MENUNGGU VALIDASI</span>
                                @elseif ($validation->status === 'approved')
                                    <span class="rounded bg-emerald-500/15 px-2 py-0.5 text-[10px] font-semibold text-emerald-300">APPROVED</span>
                                @else
                                    <span class="rounded bg-[#D9232E]/20 px-2 py-0.5 text-[10px] font-semibold text-red-200">REJECTED</span>
                                @endif
                            </div>

                            @if (!$validation && $req->status === 'pending')
                                <form method="POST" action="{{ route('incoming.validate') }}" class="mt-2 border-t border-[#1E2D45] pt-3 space-y-2.5">
                                    @csrf
                                    <input type="hidden" name="incoming_good_id" value="{{ $good->id }}">
                                    <input type="hidden" name="location" value="Gudang Utama">

                                    <div>
                                        <label for="notes-{{ $good->id }}" class="mb-1 block text-[11px] text-slate-400">Catatan Validasi</label>
                                        <textarea
                                            id="notes-{{ $good->id }}"
                                            name="notes"
                                            rows="2"
                                            placeholder="Masukkan catatan validasi..."
                                            class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 text-xs text-white placeholder-slate-500 outline-none focus:border-[#D9232E]"
                                        ></textarea>
                                    </div>

                                    <div class="flex gap-2">
                                        <button type="submit" name="status" value="approved" class="rounded-lg bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500">
                                            Approve
                                        </button>
                                        <button type="submit" name="status" value="rejected" class="rounded-lg bg-[#D9232E] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#D91E2A]">
                                            Reject
                                        </button>
                                    </div>
                                </form>
                            @elseif ($validation)
                                <p class="text-slate-400">Validasi: {{ $validation->validated_at?->format('d M Y H:i') ?? '-' }}</p>
                                @if ($validation->notes)
                                    <p class="text-slate-300">Catatan: <span class="text-white">{{ $validation->notes }}</span></p>
                                @endif
                            @endif
                        </div>
                    @endforeach
                @endforeach

                @unless ($hasGoods)
                    <div class="rounded-xl border border-[#1E2D45] bg-[#090E1A] p-4 text-center text-xs text-slate-400">
                        Belum ada riwayat penerimaan barang.
                    </div>
                @endunless
            </div>
        </div>

        <div class="flex justify-end border-t border-[#1E2D45] bg-[#101B2E]/60 px-5 py-3.5">
            <button type="button" onclick="closeAllTvsDrawers()" class="rounded-lg border border-[#1E2D45] bg-[#0A1220] px-4 py-2 text-xs font-semibold text-white hover:bg-[#16243D]">
                Tutup
            </button>
        </div>
    </aside>
@endforeach
@endsection

@push('scripts')
<script>
    function openTvsDrawer(id) {
        closeAllTvsDrawers();
        document.getElementById('tvsDrawerBackdrop')?.classList.remove('hidden');
        requestAnimationFrame(() => {
            document.getElementById('tvsDrawer-' + id)?.classList.remove('translate-x-full');
        });
    }

    function closeAllTvsDrawers() {
        document.querySelectorAll('[id^="tvsDrawer-"]').forEach((el) => el.classList.add('translate-x-full'));
        setTimeout(() => {
            document.getElementById('tvsDrawerBackdrop')?.classList.add('hidden');
        }, 180);
    }

    function tvsCopyCode(text, btn) {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(text).then(() => {
            const old = btn.textContent;
            btn.textContent = 'Disalin!';
            setTimeout(() => { btn.textContent = old; }, 1200);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('tvsSearchInput');
        const filterBtns = document.querySelectorAll('.tvs-filter-btn');
        const rows = document.querySelectorAll('#tvsIncomingTable tbody tr[data-status]');
        let activeStatus = 'ALL';

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            rows.forEach((row) => {
                const okQ = !q || (row.dataset.search || '').includes(q);
                const okS = activeStatus === 'ALL' || row.dataset.status === activeStatus;
                row.style.display = (okQ && okS) ? '' : 'none';
            });
        }

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeStatus = btn.dataset.filter || 'ALL';
                filterBtns.forEach((b) => {
                    const active = b === btn;
                    b.className = active
                        ? 'tvs-filter-btn rounded-md bg-[#101B2E] px-3 py-1.5 font-medium text-white transition'
                        : 'tvs-filter-btn rounded-md px-3 py-1.5 font-medium text-slate-400 transition hover:text-white';
                });
                applyFilters();
            });
        });

        searchInput?.addEventListener('input', applyFilters);
    });
</script>
@endpush