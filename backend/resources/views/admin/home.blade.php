@extends('layouts.app')

@section('title', 'Home Admin — TVS Sparepart System')
@section('page-title', 'Home Admin')

@push('styles')
<style>
    .admin-hero {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
    }

    .admin-hero-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .admin-badge-avatar {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background-color: rgba(239, 68, 68, 0.16);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #f87171;
        font-size: 1.1rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .admin-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.02em;
    }

    .admin-subtitle {
        font-size: 0.84rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .admin-role-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        background-color: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #34d399;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .admin-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.25rem;
    }

    .admin-card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 0.35rem;
    }

    .admin-card-desc {
        font-size: 0.8rem;
        color: var(--text-secondary);
        margin-bottom: 1rem;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.65rem 0.8rem;
        border-radius: 8px;
        background-color: var(--bg-surface);
        border: 1px solid rgba(30, 41, 59, 0.8);
        font-size: 0.82rem;
    }

    .info-label {
        color: var(--text-muted);
    }

    .info-value {
        color: #ffffff;
        font-weight: 600;
        text-align: right;
    }

    .shortcut-list {
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }

    .shortcut-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.8rem 0.95rem;
        border-radius: 10px;
        background-color: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        color: #ffffff;
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 600;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .shortcut-link:hover {
        border-color: var(--accent-red);
        background-color: rgba(239, 68, 68, 0.08);
    }

    .shortcut-sub {
        display: block;
        font-size: 0.74rem;
        font-weight: 400;
        color: var(--text-secondary);
        margin-top: 0.15rem;
    }

    .shortcut-arrow {
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    @media (max-width: 900px) {
        .admin-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    @php
        $user = auth()->user();
        $initials = $user ? strtoupper(substr($user->name, 0, 2)) : 'AD';
    @endphp

    <section class="admin-hero" aria-label="Profil Administrator">
        <div class="admin-hero-left">
            <div class="admin-badge-avatar">{{ $initials }}</div>
            <div>
                <h1 class="admin-title">Selamat Datang, {{ $user->name ?? 'Administrator' }}</h1>
                <p class="admin-subtitle">
                    Pusat ringkasan akun dan akses cepat modul TVS Sparepart Inventory
                </p>
            </div>
        </div>

        <span class="admin-role-pill">
            <span>{{ ucfirst($user->role ?? 'Administrator') }}</span>
        </span>
    </section>

    <section class="admin-grid" aria-label="Informasi Akun dan Pintasan">
        <div class="admin-card">
            <h2 class="admin-card-title">Informasi Akun Aktif</h2>
            <p class="admin-card-desc">Detail sesi administrator yang sedang login saat ini</p>

            <div class="info-list">
                <div class="info-row">
                    <span class="info-label">Nama Akun</span>
                    <span class="info-value">{{ $user->name ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Username</span>
                    <span class="info-value">{{ $user->username ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Role</span>
                    <span class="info-value">{{ ucfirst($user->role ?? 'Administrator') }}</span>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <h2 class="admin-card-title">Akses Cepat Modul</h2>
            <p class="admin-card-desc">Buka halaman operasional utama secara langsung</p>

            <div class="shortcut-list">
                <a href="{{ route('dashboard') }}" class="shortcut-link">
                    <div>
                        <span>Dashboard Operasional</span>
                        <span class="shortcut-sub">Lihat metrik stok, grafik 6 bulan, stok kritis &amp; transaksi</span>
                    </div>
                    <span class="shortcut-arrow">&rarr;</span>
                </a>

                <a href="{{ route('sparepart.index') }}" class="shortcut-link">
                    <div>
                        <span>Data Sparepart</span>
                        <span class="shortcut-sub">Cek daftar dan ketersediaan stok sparepart</span>
                    </div>
                    <span class="shortcut-arrow">&rarr;</span>
                </a>

                <a href="{{ route('outgoing.index') }}" class="shortcut-link">
                    <div>
                        <span>Barang Keluar</span>
                        <span class="shortcut-sub">Kelola permintaan dan pengeluaran barang sparepart</span>
                    </div>
                    <span class="shortcut-arrow">&rarr;</span>
                </a>
            </div>
        </div>
    </section>
@endsection