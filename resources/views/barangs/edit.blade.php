@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <h1 class="h3 mb-3">Edit Barang</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('barangs.update', $barang) }}">
                @method('PUT')
                @include('barangs._form')
            </form>
        </div>
    </div>
@endsection
