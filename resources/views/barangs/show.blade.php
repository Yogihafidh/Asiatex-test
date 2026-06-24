@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Detail Barang</h1>
        <a class="btn btn-secondary" href="{{ route('barangs.index') }}">Kembali</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Kode Barang</dt><dd class="col-sm-9">{{ $barang->kode_barang }}</dd>
                <dt class="col-sm-3">Nama Barang</dt><dd class="col-sm-9">{{ $barang->nama_barang }}</dd>
                <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ $barang->kategori ?: '-' }}</dd>
                <dt class="col-sm-3">Harga</dt><dd class="col-sm-9">Rp {{ number_format((float) $barang->harga, 0, ',', '.') }}</dd>
                <dt class="col-sm-3">Stok</dt><dd class="col-sm-9">{{ $barang->stok }}</dd>
                <dt class="col-sm-3">Jumlah Transaksi</dt><dd class="col-sm-9">{{ $barang->transaksis->count() }}</dd>
            </dl>
        </div>
    </div>
@endsection
