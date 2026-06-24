@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <section class="mb-6 flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-container">Sales Detail</p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">{{ $transaksi->kode_transaksi }}</h1>
            <p class="mt-2 text-sm text-on-surface-variant">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</p>
        </div>
        <a class="rounded-xl border border-outline-variant bg-white px-4 py-2 text-sm font-bold text-on-surface-variant transition-all hover:bg-surface-container-low" href="{{ route('transaksis.index') }}">Kembali</a>
    </section>

    <div class="rounded-3xl border border-[#eff4ff] bg-white p-5 shadow-soft md:p-8">
        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl bg-surface-container-low p-5 md:col-span-2">
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Barang</p>
                <p class="mt-2 text-xl font-extrabold text-on-surface">{{ $transaksi->barang->kode_barang }} - {{ $transaksi->barang->nama_barang }}</p>
            </div>
            <div class="rounded-2xl bg-surface-container-low p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Jumlah</p>
                <p class="mt-2 text-xl font-extrabold text-on-surface">{{ $transaksi->jumlah }}</p>
            </div>
            <div class="rounded-2xl bg-surface-container-low p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Harga Satuan</p>
                <p class="mt-2 text-xl font-extrabold text-primary-container">Rp {{ number_format((float) $transaksi->harga_satuan, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl bg-primary-container p-5 text-white md:col-span-2">
                <p class="text-xs font-bold uppercase tracking-wider text-white/70">Total Harga</p>
                <p class="mt-2 text-3xl font-extrabold">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
@endsection
