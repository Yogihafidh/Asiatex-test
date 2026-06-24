@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="mb-8">
        <h1 class="text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">Dashboard</h1>
        <p class="mt-2 max-w-2xl text-sm text-on-surface-variant md:text-base">Ringkasan data master barang dan transaksi penjualan.</p>
    </section>

    <section class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <a href="{{ route('barangs.index') }}" class="group flex flex-col justify-between rounded-2xl border border-outline-variant bg-white p-6 shadow-soft transition-all hover:-translate-y-1 hover:border-primary-container">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Total Barang</p>
                    <h2 class="mt-3 text-4xl font-extrabold text-on-surface">{{ $totalBarang }}</h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-fixed text-primary">
                    <span class="material-symbols-outlined text-3xl">inventory</span>
                </div>
            </div>
            <div class="mt-6 flex items-center gap-2 text-sm font-bold text-secondary transition-all group-hover:gap-3">
                Manage Inventory
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </div>
        </a>

        <a href="{{ route('transaksis.index') }}" class="group flex flex-col justify-between rounded-2xl border border-outline-variant bg-white p-6 shadow-soft transition-all hover:-translate-y-1 hover:border-secondary">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Total Transaksi</p>
                    <h2 class="mt-3 text-4xl font-extrabold text-on-surface">{{ $totalTransaksi }}</h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-secondary-fixed text-secondary">
                    <span class="material-symbols-outlined text-3xl">receipt_long</span>
                </div>
            </div>
            <div class="mt-6 flex items-center gap-2 text-sm font-bold text-secondary transition-all group-hover:gap-3">
                View Sales Log
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </div>
        </a>

        <a href="{{ route('transaksis.create') }}" class="group flex flex-col justify-between rounded-2xl border border-outline-variant bg-white p-6 shadow-soft transition-all hover:-translate-y-1 hover:border-tertiary">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Total Penjualan</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-on-surface">Rp {{ number_format((float) $totalPenjualan, 0, ',', '.') }}</h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-tertiary-fixed text-tertiary">
                    <span class="material-symbols-outlined text-3xl">payments</span>
                </div>
            </div>
            <div class="mt-6 flex items-center gap-2 text-sm font-bold text-tertiary transition-all group-hover:gap-3">
                Revenue Analytics
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </div>
        </a>
    </section>

    <section class="mt-8">
        <div class="rounded-2xl border border-outline-variant bg-white p-6 shadow-soft">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-on-surface">Revenue Overview</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">Grafik pendapatan transaksi selama 7 hari terakhir.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-primary-container"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Weekly Revenue</span>
                </div>
            </div>

            <div class="relative h-56 w-full overflow-hidden rounded-2xl bg-surface/60 px-2 pb-10 pt-4">
                <svg class="absolute inset-x-2 top-4 h-44 w-[calc(100%-1rem)]" preserveAspectRatio="none" viewBox="0 0 700 200">
                    <defs>
                        <linearGradient id="chartGradient" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="#0052ff" stop-opacity="0.22"></stop>
                            <stop offset="100%" stop-color="#0052ff" stop-opacity="0"></stop>
                        </linearGradient>
                    </defs>
                    <polygon points="{{ $chartAreaPoints }}" fill="url(#chartGradient)"></polygon>
                    <polyline points="{{ $chartPoints }}" fill="none" stroke="#0052ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"></polyline>
                    @foreach (explode(' ', $chartPoints) as $point)
                        @php
                            [$x, $y] = explode(',', $point);
                        @endphp
                        <circle cx="{{ $x }}" cy="{{ $y }}" r="5" fill="#ffffff" stroke="#0052ff" stroke-width="3"></circle>
                    @endforeach
                </svg>

                <div class="absolute bottom-0 left-0 flex w-full justify-between border-t border-outline-variant px-3 py-3">
                    @foreach ($chartData as $item)
                        <span class="text-xs font-bold uppercase tracking-wider text-outline">{{ $item['label'] }}</span>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Average Daily</p>
                    <p class="mt-1 text-xl font-extrabold text-on-surface">Rp {{ number_format((float) $averageDailyRevenue, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('transaksis.index') }}" class="flex items-center gap-2 text-sm font-bold text-primary-container hover:underline">
                    Full Report
                    <span class="material-symbols-outlined text-lg">trending_up</span>
                </a>
            </div>
        </div>
    </section>

    <section class="mt-8 overflow-hidden rounded-2xl bg-primary-container p-6 text-white shadow-fab md:p-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight">Grow Your Business</h2>
                <p class="mt-2 max-w-2xl text-sm text-white/80 md:text-base">Start recording transactions to see your real-time revenue and inventory health analytics.</p>
            </div>
            <a href="{{ route('transaksis.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-bold text-primary-container transition-all hover:scale-[1.02] active:scale-95">
                <span class="material-symbols-outlined text-xl">add</span>
                Create New Transaction
            </a>
        </div>
    </section>

    <section class="mt-8">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold text-on-surface">Recent Activity</h2>
            <a href="{{ route('transaksis.index') }}" class="text-sm font-bold text-primary-container hover:underline">View All</a>
        </div>

        <div class="rounded-2xl border border-outline-variant bg-white p-4 shadow-soft">
            @forelse ($recentTransaksis as $transaksi)
                <div class="flex items-center gap-4 rounded-2xl p-3 transition-all hover:bg-surface-container-low">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-primary-fixed text-primary-container">
                        <span class="material-symbols-outlined">receipt_long</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold text-on-surface">{{ $transaksi->kode_transaksi }} · {{ $transaksi->barang->nama_barang }}</p>
                        <p class="text-sm text-on-surface-variant">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }} · {{ $transaksi->jumlah }} item</p>
                    </div>
                    <div class="text-right text-sm font-extrabold text-primary-container">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</div>
                </div>
            @empty
                <div class="flex min-h-48 items-center justify-center rounded-2xl border-2 border-dashed border-outline-variant bg-surface/70 p-6 text-center">
                    <div>
                        <span class="material-symbols-outlined mb-3 text-5xl text-outline">history</span>
                        <p class="font-semibold text-on-surface">No transactions recorded yet.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
@endsection
