@extends('layouts.app')

@section('title', 'Master Barang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Master Barang</h1>
        <a class="btn btn-primary" href="{{ route('barangs.create') }}">Tambah Barang</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori ?: '-' }}</td>
                            <td class="text-end">Rp {{ number_format((float) $barang->harga, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $barang->stok }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-info text-white" href="{{ route('barangs.show', $barang) }}">Detail</a>
                                <a class="btn btn-sm btn-warning" href="{{ route('barangs.edit', $barang) }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('barangs.destroy', $barang) }}" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4" colspan="6">Belum ada data barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $barangs->links() }}</div>
@endsection
