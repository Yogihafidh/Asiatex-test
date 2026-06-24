@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
    <section class="mb-6 flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-container">Inventory Detail</p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">{{ $barang->nama_barang }}</h1>
            <p class="mt-2 text-sm text-on-surface-variant">{{ $barang->kode_barang }}</p>
        </div>
        <a class="rounded-xl border border-outline-variant bg-white px-4 py-2 text-sm font-bold text-on-surface-variant transition-all hover:bg-surface-container-low" href="{{ route('barangs.index') }}">Kembali</a>
    </section>

    <div class="rounded-3xl border border-[#eff4ff] bg-white p-5 shadow-soft md:p-8">
        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl bg-surface-container-low p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Kategori</p>
                <p class="mt-2 text-xl font-extrabold text-on-surface">{{ $barang->kategori ?: '-' }}</p>
            </div>
            <div class="rounded-2xl bg-surface-container-low p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Harga</p>
                <p class="mt-2 text-xl font-extrabold text-primary-container">Rp {{ number_format((float) $barang->harga, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl bg-surface-container-low p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Stok</p>
                <p class="mt-2 text-xl font-extrabold text-on-surface">{{ $barang->stok }}</p>
            </div>
            <div class="rounded-2xl bg-surface-container-low p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Jumlah Transaksi</p>
                <p class="mt-2 text-xl font-extrabold text-on-surface">{{ $barang->transaksis->count() }}</p>
            </div>
        </div>
    </div>
@endsection
