@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Ringkasan data master barang dan transaksi penjualan.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Barang</div>
                    <div class="display-6 fw-semibold">{{ $totalBarang }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Transaksi</div>
                    <div class="display-6 fw-semibold">{{ $totalTransaksi }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Penjualan</div>
                    <div class="display-6 fw-semibold">Rp {{ number_format((float) $totalPenjualan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
