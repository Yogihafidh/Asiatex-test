@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Transaksi Penjualan</h1>
        <a class="btn btn-primary" href="{{ route('transaksis.create') }}">Tambah Transaksi</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr>
                            <td>{{ $transaksi->kode_transaksi }}</td>
                            <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                            <td>{{ $transaksi->barang->nama_barang }}</td>
                            <td class="text-end">{{ $transaksi->jumlah }}</td>
                            <td class="text-end">Rp {{ number_format((float) $transaksi->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-info text-white" href="{{ route('transaksis.show', $transaksi) }}">Detail</a>
                                <a class="btn btn-sm btn-warning" href="{{ route('transaksis.edit', $transaksi) }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('transaksis.destroy', $transaksi) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4" colspan="7">Belum ada data transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $transaksis->links() }}</div>
@endsection
