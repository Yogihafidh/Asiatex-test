@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <h1 class="h3 mb-3">Tambah Barang</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('barangs.store') }}">
                @include('barangs._form')
            </form>
        </div>
    </div>
@endsection
