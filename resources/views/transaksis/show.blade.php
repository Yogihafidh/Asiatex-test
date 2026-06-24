@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Detail Transaksi</h1>
        <a class="btn btn-secondary" href="{{ route('transaksis.index') }}">Kembali</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Kode Transaksi</dt><dd class="col-sm-9">{{ $transaksi->kode_transaksi }}</dd>
                <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</dd>
                <dt class="col-sm-3">Barang</dt><dd class="col-sm-9">{{ $transaksi->barang->kode_barang }} - {{ $transaksi->barang->nama_barang }}</dd>
                <dt class="col-sm-3">Jumlah</dt><dd class="col-sm-9">{{ $transaksi->jumlah }}</dd>
                <dt class="col-sm-3">Harga Satuan</dt><dd class="col-sm-9">Rp {{ number_format((float) $transaksi->harga_satuan, 0, ',', '.') }}</dd>
                <dt class="col-sm-3">Total Harga</dt><dd class="col-sm-9">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</dd>
            </dl>
        </div>
    </div>
@endsection
