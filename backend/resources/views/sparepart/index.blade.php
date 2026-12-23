@extends('layouts.app')

@section('title', 'Data Sparepart — TVS Sparepart System')
@section('page-title', 'Data Sparepart')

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
</style>
@endpush

@section('content')
@php
    $categoryList = $categories ?? collect();
    $sparepartList = $spareparts ?? collect();

    $totalCategories = method_exists($categoryList, 'total') ? $categoryList->total() : $categoryList->count();
    $totalSpareparts = method_exists($sparepartList, 'total') ? $sparepartList->total() : $sparepartList->count();

    $totalUnits = 0;
    $habisCount = 0;
    $menipisCount = 0;
    $amanCount = 0;

    foreach ($sparepartList as $sp) {
        $stok = (int) ($sp->inventories?->sum('quantity') ?? 0);
        $totalUnits += $stok;
        if ($stok <= 0) {
            $habisCount++;
        } elseif ($stok <= 18) {
            $menipisCount++;
        } else {
            $amanCount++;
        }
    }

    $pageCount = $sparepartList->count();
    $habisPct = $pageCount > 0 ? round(($habisCount / $pageCount) * 100) : 0;
    $menipisPct = $pageCount > 0 ? round(($menipisCount / $pageCount) * 100) : 0;
    $amanPct = $pageCount > 0 ? max(0, 100 - $habisPct - $menipisPct) : 0;
@endphp

<div class="space-y-5 text-slate-100">
    @if (session('success'))
        <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-xs font-medium text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-xs font-medium text-rose-300">
            {{ session('error') }}
        </div>
    @endif

    {{-- Bento Header --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        {{-- Stock Health Bar --}}
        <div class="lg:col-span-5 flex flex-col justify-between gap-3 rounded-2xl border border-[#1E2D45] bg-[#0A1220] p-5">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Stock Health Bar</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span id="spTotalUnits" class="text-2xl font-bold text-white tabular-nums">{{ $totalUnits }} Pcs</span>
                    <span class="text-xs text-slate-400">dari {{ $totalSpareparts }} SKU aktif</span>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex h-3 w-full overflow-hidden rounded-full bg-[#101B2E]">
                    <div id="spBarAman" class="bg-emerald-400 transition-all" style="width: {{ $amanPct }}%" title="Aman"></div>
                    <div id="spBarMenipis" class="bg-amber-400 transition-all" style="width: {{ $menipisPct }}%" title="Menipis"></div>
                    <div id="spBarHabis" class="bg-rose-500 transition-all" style="width: {{ $habisPct }}%" title="Habis"></div>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-[11px] text-slate-400">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>Aman (<span id="spCountAman" class="tabular-nums">{{ $amanCount }}</span>)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>Menipis (<span id="spCountMenipis" class="tabular-nums">{{ $menipisCount }}</span>)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>Habis (<span id="spCountHabis" class="tabular-nums">{{ $habisCount }}</span>)
                    </span>
                </div>
            </div>
        </div>

        {{-- Distribusi Kategori --}}
        <div class="lg:col-span-7 space-y-3 rounded-2xl border border-[#1E2D45] bg-[#0A1220] p-5">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Distribusi Kategori ({{ $totalCategories }})
                </p>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="spToggleCatManager"
                        onclick="toggleSpCatManager()"
                        class="text-xs font-medium text-[#ff7b82] hover:underline"
                    >
                        Kelola Kategori
                    </button>
                    <button
                        type="button"
                        onclick="openSpCatForm()"
                        class="rounded-lg border border-[#1E2D45] bg-[#101B2E] px-2.5 py-1 text-[11px] font-semibold text-slate-200 hover:border-slate-500 hover:text-white"
                    >
                        + Kategori
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    data-cat="ALL"
                    onclick="setSpCategory('ALL')"
                    class="sp-cat-pill rounded-full border border-[#D9232E] bg-[#D9232E] px-3 py-1 text-xs font-medium text-white transition"
                >
                    Semua
                </button>
                @foreach ($categoryList as $cat)
                    <button
                        type="button"
                        data-cat="{{ strtolower($cat->name) }}"
                        onclick="setSpCategory(@js(strtolower($cat->name)))"
                        class="sp-cat-pill rounded-full border border-[#1E2D45] bg-[#101B2E] px-3 py-1 text-xs font-medium text-slate-300 transition hover:border-slate-500"
                    >
                        {{ $cat->name }} <span class="ml-1 text-slate-400 tabular-nums">{{ $cat->spareparts_count ?? 0 }}</span>
                    </button>
                @endforeach
            </div>

            <div id="spCatManagerPanel" class="mt-2 hidden overflow-x-auto rounded-xl border border-[#1E2D45] bg-[#090E1A]">
                <table class="w-full min-w-[520px] border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-[#1E2D45] bg-[#101B2E]/70 text-[10px] uppercase text-slate-400">
                            <th class="px-3 py-2">No</th>
                            <th class="px-3 py-2">Kode</th>
                            <th class="px-3 py-2">Nama Kategori</th>
                            <th class="px-3 py-2">Deskripsi</th>
                            <th class="px-3 py-2 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1E2D45]">
                        @forelse ($categoryList as $cat)
                            <tr>
                                <td class="px-3 py-2 tabular-nums text-slate-400">{{ $loop->iteration }}</td>
                                <td class="px-3 py-2 font-mono text-white">{{ $cat->category_code }}</td>
                                <td class="px-3 py-2 font-medium text-white">{{ $cat->name }}</td>
                                <td class="px-3 py-2 text-slate-400">{{ $cat->description ?: '-' }}</td>
                                <td class="px-3 py-2 text-right tabular-nums text-slate-200">{{ $cat->spareparts_count ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-4 text-center text-slate-400">Belum ada kategori sparepart.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Form Tambah Kategori --}}
    <section
        id="form-kategori"
        class="{{ $errors->any() ? '' : 'hidden' }} rounded-2xl border border-[#1E2D45] bg-[#0A1220] p-5"
    >
        <div class="mb-4 flex items-center justify-between border-b border-[#1E2D45] pb-3">
            <div>
                <h2 class="text-base font-semibold text-white">Tambah Kategori</h2>
                <p class="text-xs text-slate-400">Simpan kategori baru ke master sparepart TVS</p>
            </div>
            <button type="button" onclick="closeSpCatForm()" class="text-xs text-slate-400 hover:text-white">Tutup</button>
        </div>

        <form method="POST" action="{{ route('sparepart.category.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="category_code" class="mb-1.5 block text-xs font-medium text-slate-300">Kode Kategori</label>
                    <input
                        id="category_code"
                        name="category_code"
                        value="{{ old('category_code') }}"
                        placeholder="Contoh: KAT-001"
                        maxlength="255"
                        required
                        class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 font-mono text-xs text-white outline-none focus:border-[#D9232E]"
                    >
                    @error('category_code')
                        <div class="mt-1 text-xs text-rose-400">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="category_name" class="mb-1.5 block text-xs font-medium text-slate-300">Nama Kategori</label>
                    <input
                        id="category_name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Rantai"
                        maxlength="255"
                        required
                        class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 text-xs text-white outline-none focus:border-[#D9232E]"
                    >
                    @error('name')
                        <div class="mt-1 text-xs text-rose-400">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-xs font-medium text-slate-300">Deskripsi (Opsional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="1000"
                    placeholder="Deskripsi kategori"
                    class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 text-xs text-white outline-none focus:border-[#D9232E]"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="mt-1 text-xs text-rose-400">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="submit" class="rounded-lg bg-[#D9232E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#D91E2A]">
                    Simpan Kategori
                </button>
                <button type="button" onclick="closeSpCatForm()" class="rounded-lg border border-[#1E2D45] bg-[#101B2E] px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-[#16243D]">
                    Batal
                </button>
            </div>
        </form>
    </section>

    {{-- Controls Bar (persis screenshot: Search kiri, Grid Cards/Table + + Sparepart kanan) --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <input
            id="spSearchInput"
            type="text"
            placeholder="Cari SKU, nama, atau kategori..."
            class="w-full rounded-lg border border-[#1E2D45] bg-[#0A1220] px-3.5 py-2 text-xs text-white placeholder-slate-500 outline-none focus:border-[#D9232E] sm:w-72"
        />
        <div class="flex items-center gap-2">
            <div class="inline-flex rounded-lg border border-[#1E2D45] bg-[#0A1220] p-0.5 text-xs">
                <button
                    type="button"
                    id="spBtnGrid"
                    onclick="setSpViewMode('GRID')"
                    class="rounded-md bg-[#101B2E] px-3 py-1.5 font-medium text-white transition"
                >
                    Grid Cards
                </button>
                <button
                    type="button"
                    id="spBtnTable"
                    onclick="setSpViewMode('TABLE')"
                    class="rounded-md px-3 py-1.5 font-medium text-slate-400 transition hover:text-white"
                >
                    Table
                </button>
            </div>
            @if (\Illuminate\Support\Facades\Route::has('sparepart.store'))
                <button
                    type="button"
                    onclick="openSpPartModal()"
                    class="rounded-lg bg-[#D9232E] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#D91E2A]"
                >
                    + Sparepart
                </button>
            @else
                <button
                    type="button"
                    onclick="openSpCatForm()"
                    class="rounded-lg bg-[#D9232E] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#D91E2A]"
                >
                    + Sparepart
                </button>
            @endif
        </div>
    </div>

    {{-- GRID CARDS VIEW --}}
    <div id="spGridView" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @forelse ($sparepartList as $item)
            @php
                $code = $item->part_number ?? '-';
                $name = $item->name ?? '-';
                $unit = $item->unit ?? 'Pcs';
                $stock = (int) ($item->inventories?->sum('quantity') ?? 0);
                $catName = $item->category?->name ?? '-';
                $searchBlob = strtolower($code . ' ' . $name . ' ' . $catName);

                if ($stock <= 0) {
                    $statusLabel = 'Habis';
                    $pillClass = 'border-rose-500/35 bg-rose-500/15 text-rose-300';
                    $barClass = 'bg-rose-500';
                    $pct = 0;
                } elseif ($stock <= 18) {
                    $statusLabel = 'Menipis';
                    $pillClass = 'border-amber-500/35 bg-amber-500/15 text-amber-300';
                    $barClass = 'bg-amber-400';
                    $pct = min(100, round(($stock / 30) * 100));
                } else {
                    $statusLabel = 'Aman';
                    $pillClass = 'border-emerald-500/35 bg-emerald-500/15 text-emerald-300';
                    $barClass = 'bg-emerald-400';
                    $pct = min(100, max(40, round(($stock / 30) * 100)));
                }
            @endphp
            <div
                data-cat="{{ strtolower($catName) }}"
                data-search="{{ $searchBlob }}"
                data-stock="{{ $stock }}"
                class="sp-item flex flex-col justify-between gap-4 rounded-2xl border border-[#1E2D45] bg-[#0A1220] p-4 transition hover:border-slate-600"
            >
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded bg-[#101B2E] px-2 py-0.5 font-mono text-[11px] font-medium text-slate-300">{{ $code }}</span>
                        <span class="sp-status-pill rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $pillClass }}">{{ $statusLabel }}</span>
                    </div>
                    <h3 class="mt-3 text-base font-bold text-white">{{ $name }}</h3>
                    <p class="text-xs text-slate-400">{{ $catName }}</p>
                </div>

                <div>
                    <div class="flex items-baseline justify-between">
                        <span class="sp-stock-val text-3xl font-extrabold text-white tabular-nums">{{ $stock }}</span>
                        <span class="text-xs text-slate-400">{{ $unit }}</span>
                    </div>
                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#101B2E]">
                        <div class="sp-stock-bar h-full rounded-full transition-all {{ $barClass }}" style="width: {{ $pct }}%"></div>
                    </div>

                    @if (\Illuminate\Support\Facades\Route::has('sparepart.stock.adjust'))
                        <div class="mt-3 flex items-center gap-2">
                            <form method="POST" action="{{ route('sparepart.stock.adjust') }}" class="flex-1">
                                @csrf
                                <input type="hidden" name="sparepart_id" value="{{ $item->id }}">
                                <input type="hidden" name="delta" value="-1">
                                <button type="submit" class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] py-1.5 text-xs font-bold text-slate-200 hover:bg-[#16243D]">- 1</button>
                            </form>
                            <form method="POST" action="{{ route('sparepart.stock.adjust') }}" class="flex-1">
                                @csrf
                                <input type="hidden" name="sparepart_id" value="{{ $item->id }}">
                                <input type="hidden" name="delta" value="1">
                                <button type="submit" class="w-full rounded-lg bg-[#D9232E] py-1.5 text-xs font-bold text-white hover:bg-[#D91E2A]">+ 1</button>
                            </form>
                        </div>
                    @else
                        <div class="mt-3 flex items-center gap-2">
                            <button type="button" onclick="previewAdjustStock(this, -1)" class="flex-1 rounded-lg border border-[#1E2D45] bg-[#101B2E] py-1.5 text-xs font-bold text-slate-200 hover:bg-[#16243D]">- 1</button>
                            <button type="button" onclick="previewAdjustStock(this, 1)" class="flex-1 rounded-lg bg-[#D9232E] py-1.5 text-xs font-bold text-white hover:bg-[#D91E2A]">+ 1</button>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-[#1E2D45] bg-[#0A1220] p-8 text-center text-xs text-slate-400">
                Belum ada data sparepart.
            </div>
        @endforelse
    </div>

    {{-- TABLE VIEW --}}
    <div id="spTableView" class="hidden overflow-x-auto rounded-2xl border border-[#1E2D45] bg-[#0A1220]">
        <table class="w-full min-w-[650px] border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-[#1E2D45] bg-[#101B2E]/80 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="px-4 py-3">No.</th>
                    <th class="px-4 py-3">Kode Sparepart</th>
                    <th class="px-4 py-3">Nama Sparepart</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#1E2D45]">
                @forelse ($sparepartList as $item)
                    @php
                        $code = $item->part_number ?? '-';
                        $name = $item->name ?? '-';
                        $unit = $item->unit ?? 'Pcs';
                        $stock = (int) ($item->inventories?->sum('quantity') ?? 0);
                        $catName = $item->category?->name ?? '-';
                        $searchBlob = strtolower($code . ' ' . $name . ' ' . $catName);

                        if ($stock <= 0) {
                            $statusLabel = 'Habis';
                            $pillClass = 'border-rose-500/35 bg-rose-500/15 text-rose-300';
                        } elseif ($stock <= 18) {
                            $statusLabel = 'Menipis';
                            $pillClass = 'border-amber-500/35 bg-amber-500/15 text-amber-300';
                        } else {
                            $statusLabel = 'Aman';
                            $pillClass = 'border-emerald-500/35 bg-emerald-500/15 text-emerald-300';
                        }
                    @endphp
                    <tr data-cat="{{ strtolower($catName) }}" data-search="{{ $searchBlob }}" class="sp-row transition hover:bg-[#101B2E]/50">
                        <td class="px-4 py-3 tabular-nums text-slate-400">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-white">{{ $code }}</td>
                        <td class="px-4 py-3 font-medium text-white">{{ $name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400">{{ $catName }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $pillClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-white tabular-nums">{{ $stock }} {{ $unit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-400">Belum ada data sparepart.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($sparepartList, 'links'))
        <div class="rounded-xl border border-[#1E2D45] bg-[#0A1220] px-4 py-3 text-xs text-slate-400">
            {{ $sparepartList->links() }}
        </div>
    @endif
</div>

@if (\Illuminate\Support\Facades\Route::has('sparepart.store'))
    <div id="partModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/75 p-4">
        <div class="w-full max-w-md rounded-2xl border border-[#1E2D45] bg-[#0A1220] p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#1E2D45] pb-3">
                <h3 class="text-base font-semibold text-white">Tambah Sparepart</h3>
                <button type="button" onclick="closeSpPartModal()" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form method="POST" action="{{ route('sparepart.store') }}" class="mt-4 space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs text-slate-300">Kode</label>
                        <input type="text" name="part_number" required class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 font-mono text-xs text-white">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs text-slate-300">Satuan</label>
                        <input type="text" name="unit" value="Pcs" required class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 text-xs text-white">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Nama Sparepart</label>
                    <input type="text" name="name" required class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 text-xs text-white">
                </div>
                <div>
                    <label class="mb-1 block text-xs text-slate-300">Kategori</label>
                    <select name="category_id" class="w-full rounded-lg border border-[#1E2D45] bg-[#101B2E] px-3 py-2 text-xs text-white">
                        @foreach ($categoryList as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeSpPartModal()" class="rounded-lg border border-[#1E2D45] px-4 py-2 text-xs text-slate-300">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#D9232E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#D91E2A]">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    let spActiveCategory = 'ALL';

    function openSpCatForm() {
        const sec = document.getElementById('form-kategori');
        sec?.classList.remove('hidden');
        sec?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        document.getElementById('category_code')?.focus();
    }

    function closeSpCatForm() {
        document.getElementById('form-kategori')?.classList.add('hidden');
    }

    function openSpPartModal() {
        const m = document.getElementById('partModal');
        m?.classList.remove('hidden');
        m?.classList.add('flex');
    }

    function closeSpPartModal() {
        const m = document.getElementById('partModal');
        m?.classList.add('hidden');
        m?.classList.remove('flex');
    }

    function toggleSpCatManager() {
        const panel = document.getElementById('spCatManagerPanel');
        const btn = document.getElementById('spToggleCatManager');
        const isHidden = panel?.classList.contains('hidden');
        panel?.classList.toggle('hidden');
        if (btn) btn.textContent = isHidden ? 'Tutup Manager' : 'Kelola Kategori';
    }

    function setSpViewMode(mode) {
        const grid = document.getElementById('spGridView');
        const table = document.getElementById('spTableView');
        const btnGrid = document.getElementById('spBtnGrid');
        const btnTable = document.getElementById('spBtnTable');

        if (mode === 'TABLE') {
            grid?.classList.add('hidden');
            table?.classList.remove('hidden');
            if (btnTable) btnTable.className = 'rounded-md bg-[#101B2E] px-3 py-1.5 font-medium text-white transition';
            if (btnGrid) btnGrid.className = 'rounded-md px-3 py-1.5 font-medium text-slate-400 transition hover:text-white';
        } else {
            grid?.classList.remove('hidden');
            table?.classList.add('hidden');
            if (btnGrid) btnGrid.className = 'rounded-md bg-[#101B2E] px-3 py-1.5 font-medium text-white transition';
            if (btnTable) btnTable.className = 'rounded-md px-3 py-1.5 font-medium text-slate-400 transition hover:text-white';
        }
    }

    function applySpFilters() {
        const q = (document.getElementById('spSearchInput')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.sp-item, .sp-row').forEach((el) => {
            const okQ = !q || (el.dataset.search || '').includes(q);
            const okC = spActiveCategory === 'ALL' || (el.dataset.cat || '') === spActiveCategory;
            el.style.display = (okQ && okC) ? '' : 'none';
        });
    }

    function setSpCategory(cat) {
        spActiveCategory = (spActiveCategory === cat && cat !== 'ALL') ? 'ALL' : cat;
        document.querySelectorAll('.sp-cat-pill').forEach((btn) => {
            const active = btn.dataset.cat === spActiveCategory;
            btn.className = active
                ? 'sp-cat-pill rounded-full border border-[#D9232E] bg-[#D9232E] px-3 py-1 text-xs font-medium text-white transition'
                : 'sp-cat-pill rounded-full border border-[#1E2D45] bg-[#101B2E] px-3 py-1 text-xs font-medium text-slate-300 transition hover:border-slate-500';
        });
        applySpFilters();
    }

    function refreshHealthBarPreview() {
        const cards = Array.from(document.querySelectorAll('#spGridView .sp-item'));
        if (!cards.length) return;

        let totalUnits = 0, aman = 0, menipis = 0, habis = 0;
        cards.forEach((card) => {
            const stock = Math.max(0, parseInt(card.dataset.stock || '0', 10));
            totalUnits += stock;
            if (stock <= 0) habis++;
            else if (stock <= 18) menipis++;
            else aman++;
        });

        const n = cards.length;
        const habisPct = Math.round((habis / n) * 100);
        const menipisPct = Math.round((menipis / n) * 100);
        const amanPct = Math.max(0, 100 - habisPct - menipisPct);

        const totalEl = document.getElementById('spTotalUnits');
        if (totalEl) totalEl.textContent = `${totalUnits} Pcs`;
        document.getElementById('spCountAman').textContent = aman;
        document.getElementById('spCountMenipis').textContent = menipis;
        document.getElementById('spCountHabis').textContent = habis;
        document.getElementById('spBarAman').style.width = `${amanPct}%`;
        document.getElementById('spBarMenipis').style.width = `${menipisPct}%`;
        document.getElementById('spBarHabis').style.width = `${habisPct}%`;
    }

    function previewAdjustStock(btn, delta) {
        const card = btn.closest('.sp-item');
        if (!card) return;
        const current = Math.max(0, parseInt(card.dataset.stock || '0', 10));
        const next = Math.max(0, current + delta);
        card.dataset.stock = String(next);

        const valEl = card.querySelector('.sp-stock-val');
        const pillEl = card.querySelector('.sp-status-pill');
        const barEl = card.querySelector('.sp-stock-bar');

        if (valEl) valEl.textContent = String(next);

        let label = 'Aman';
        let pillCls = 'sp-status-pill rounded-full border px-2 py-0.5 text-[10px] font-semibold border-emerald-500/35 bg-emerald-500/15 text-emerald-300';
        let barCls = 'sp-stock-bar h-full rounded-full transition-all bg-emerald-400';
        let pct = Math.min(100, Math.max(40, Math.round((next / 30) * 100)));

        if (next <= 0) {
            label = 'Habis';
            pillCls = 'sp-status-pill rounded-full border px-2 py-0.5 text-[10px] font-semibold border-rose-500/35 bg-rose-500/15 text-rose-300';
            barCls = 'sp-stock-bar h-full rounded-full transition-all bg-rose-500';
            pct = 0;
        } else if (next <= 18) {
            label = 'Menipis';
            pillCls = 'sp-status-pill rounded-full border px-2 py-0.5 text-[10px] font-semibold border-amber-500/35 bg-amber-500/15 text-amber-300';
            barCls = 'sp-stock-bar h-full rounded-full transition-all bg-amber-400';
            pct = Math.min(100, Math.round((next / 30) * 100));
        }

        if (pillEl) {
            pillEl.className = pillCls;
            pillEl.textContent = label;
        }
        if (barEl) {
            barEl.className = barCls;
            barEl.style.width = `${pct}%`;
        }
        refreshHealthBarPreview();
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('spSearchInput')?.addEventListener('input', applySpFilters);
    });
</script>
@endpush