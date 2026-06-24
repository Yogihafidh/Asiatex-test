@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
    <h1 class="h3 mb-3">Edit Transaksi</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('transaksis.update', $transaksi) }}">
                @method('PUT')
                @include('transaksis._form')
            </form>
        </div>
    </div>
@endsection
