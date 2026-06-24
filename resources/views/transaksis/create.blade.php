@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-container">Sales Log</p>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">Tambah Transaksi</h1>
        <p class="mt-2 text-sm text-on-surface-variant">Pilih barang, isi jumlah, dan sistem menghitung total otomatis.</p>
    </section>

    <div class="rounded-3xl border border-[#eff4ff] bg-white p-5 shadow-soft md:p-8">
        <form method="POST" action="{{ route('transaksis.store') }}">
            @include('transaksis._form')
        </form>
    </div>
@endsection
