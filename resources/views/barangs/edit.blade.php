@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-container">Inventory</p>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">Edit Barang</h1>
        <p class="mt-2 text-sm text-on-surface-variant">Perbarui data {{ $barang->nama_barang }}.</p>
    </section>

    <div class="rounded-3xl border border-[#eff4ff] bg-white p-5 shadow-soft md:p-8">
        <form method="POST" action="{{ route('barangs.update', $barang) }}">
            @method('PUT')
            @include('barangs._form')
        </form>
    </div>
@endsection
