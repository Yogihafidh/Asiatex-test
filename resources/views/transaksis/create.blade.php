@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
    <h1 class="h3 mb-3">Tambah Transaksi</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('transaksis.store') }}">
                @include('transaksis._form')
            </form>
        </div>
    </div>
@endsection
