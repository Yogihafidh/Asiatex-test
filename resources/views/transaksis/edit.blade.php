@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-container">Sales Log</p>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">Edit Transaksi</h1>
        <p class="mt-2 text-sm text-on-surface-variant">Perbarui transaksi {{ $transaksi->kode_transaksi }}.</p>
    </section>

    <div class="rounded-3xl border border-[#eff4ff] bg-white p-5 shadow-soft md:p-8">
        <form method="POST" action="{{ route('transaksis.update', $transaksi) }}">
            @method('PUT')
            @include('transaksis._form')
        </form>
    </div>
@endsection
