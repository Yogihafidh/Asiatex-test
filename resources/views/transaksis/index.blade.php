@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
    <section class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-container">Sales Log</p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">Transaksi Penjualan</h1>
            <p class="mt-2 text-sm text-on-surface-variant">Kelola dan pantau semua data transaksi penjualan secara real-time.</p>
        </div>

        <a class="hidden items-center gap-2 rounded-xl bg-primary-container px-5 py-3 text-sm font-bold text-white shadow-fab transition-all hover:brightness-110 active:scale-95 md:inline-flex" href="{{ route('transaksis.create') }}">
            <span class="material-symbols-outlined text-xl">add</span>
            Tambah Transaksi
        </a>
    </section>

    @if ($transaksis->isEmpty())
        <section class="flex min-h-[480px] flex-col items-center justify-center rounded-3xl border border-[#eff4ff] bg-white p-8 text-center shadow-soft">
            <div class="group relative mb-8 h-60 w-60">
                <div class="empty-state-gradient absolute inset-0 animate-pulse rounded-full opacity-70"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="flex h-44 w-44 rotate-6 items-center justify-center rounded-3xl bg-white shadow-soft transition-transform duration-500 group-hover:rotate-0">
                        <div class="flex h-full w-full flex-col gap-3 p-6 opacity-20">
                            <div class="h-4 w-3/4 rounded bg-outline-variant"></div>
                            <div class="h-4 w-1/2 rounded bg-outline-variant"></div>
                            <div class="mt-auto h-9 w-full rounded-xl bg-outline-variant"></div>
                        </div>
                    </div>
                    <div class="absolute flex h-36 w-36 -rotate-12 items-center justify-center rounded-3xl border-2 border-dashed border-primary-container/30 bg-primary-container/10 transition-transform duration-700 group-hover:rotate-0">
                        <span class="material-symbols-outlined text-[64px] text-primary-container/50">receipt_long</span>
                    </div>
                </div>
            </div>
            <h2 class="text-2xl font-extrabold text-on-surface">Belum ada data transaksi.</h2>
            <p class="mt-3 max-w-md text-on-surface-variant">Sepertinya belum ada pencatatan penjualan. Mulai dengan membuat transaksi baru.</p>
            <a class="mt-8 inline-flex items-center gap-2 rounded-xl bg-primary-container px-6 py-3 text-sm font-bold text-white shadow-fab transition-all hover:brightness-110 active:scale-95" href="{{ route('transaksis.create') }}">
                <span class="material-symbols-outlined text-xl">add</span>
                Tambah Transaksi
            </a>
        </section>
    @else
        <section class="hidden overflow-hidden rounded-2xl border border-outline-variant bg-white shadow-soft md:block">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="sticky top-0 bg-surface-container-low">
                        <tr>
                            <th class="border-b border-outline-variant px-4 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Kode</th>
                            <th class="border-b border-outline-variant px-4 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Tanggal</th>
                            <th class="border-b border-outline-variant px-4 py-4 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Barang</th>
                            <th class="border-b border-outline-variant px-4 py-4 text-center text-xs font-bold uppercase tracking-wider text-on-surface-variant">Jumlah</th>
                            <th class="border-b border-outline-variant px-4 py-4 text-right text-xs font-bold uppercase tracking-wider text-on-surface-variant">Harga Satuan</th>
                            <th class="border-b border-outline-variant px-4 py-4 text-right text-xs font-bold uppercase tracking-wider text-on-surface-variant">Total</th>
                            <th class="border-b border-outline-variant px-4 py-4 text-center text-xs font-bold uppercase tracking-wider text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eff4ff]">
                        @foreach ($transaksis as $transaksi)
                            <tr class="transition-colors hover:bg-surface-container-low/60">
                                <td class="px-4 py-4">
                                    <span class="font-bold text-on-surface">{{ $transaksi->kode_transaksi }}</span>
                                </td>
                                <td class="px-4 py-4 text-sm text-on-surface-variant">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-fixed text-primary-container">
                                            <span class="material-symbols-outlined">inventory_2</span>
                                        </div>
                                        <div>
                                            <p class="font-bold text-on-surface">{{ $transaksi->barang->nama_barang }}</p>
                                            <p class="text-xs text-on-surface-variant">{{ $transaksi->barang->kode_barang }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center font-bold text-on-surface">{{ $transaksi->jumlah }}</td>
                                <td class="px-4 py-4 text-right font-semibold text-on-surface">Rp {{ number_format((float) $transaksi->harga_satuan, 0, ',', '.') }}</td>
                                <td class="px-4 py-4 text-right font-extrabold text-primary-container">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a class="rounded-xl p-2 text-secondary transition-all hover:bg-secondary-fixed active:scale-95" href="{{ route('transaksis.show', $transaksi) }}" title="Lihat">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </a>
                                        <a class="rounded-xl p-2 text-primary-container transition-all hover:bg-primary-fixed active:scale-95" href="{{ route('transaksis.edit', $transaksi) }}" title="Edit">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('transaksis.destroy', $transaksi) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-xl p-2 text-error transition-all hover:bg-error-container active:scale-95" type="submit" title="Hapus">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-5 md:hidden">
            @foreach ($transaksis as $transaksi)
                <article class="overflow-hidden rounded-2xl border border-[#eff4ff] bg-white shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary-container">
                    <div class="flex items-start justify-between gap-4 border-b border-[#eff4ff] p-5">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-primary-fixed text-primary-container">
                                <span class="material-symbols-outlined">receipt_long</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold uppercase tracking-wider text-outline">{{ $transaksi->kode_transaksi }}</p>
                                <h2 class="truncate text-lg font-extrabold text-on-surface">{{ $transaksi->barang->nama_barang }}</h2>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-surface-container px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-secondary">{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 p-5">
                        <div class="rounded-2xl bg-surface-container-low p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Jumlah</p>
                            <p class="mt-2 text-xl font-extrabold text-on-surface">{{ $transaksi->jumlah }}</p>
                        </div>
                        <div class="rounded-2xl bg-surface-container-low p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Harga Satuan</p>
                            <p class="mt-2 text-lg font-extrabold text-primary-container">Rp {{ number_format((float) $transaksi->harga_satuan, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-span-2 rounded-2xl bg-primary-container p-4 text-white">
                            <p class="text-xs font-bold uppercase tracking-wider text-white/70">Total Harga</p>
                            <p class="mt-2 text-2xl font-extrabold">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 bg-surface-container-low p-4">
                        <a class="rounded-xl p-2 text-secondary transition-all hover:bg-secondary-fixed active:scale-95" href="{{ route('transaksis.show', $transaksi) }}" title="Lihat">
                            <span class="material-symbols-outlined">visibility</span>
                        </a>
                        <a class="rounded-xl p-2 text-primary-container transition-all hover:bg-primary-fixed active:scale-95" href="{{ route('transaksis.edit', $transaksi) }}" title="Edit">
                            <span class="material-symbols-outlined">edit</span>
                        </a>
                        <form method="POST" action="{{ route('transaksis.destroy', $transaksi) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-xl p-2 text-error transition-all hover:bg-error-container active:scale-95" type="submit" title="Hapus">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="mt-6">{{ $transaksis->links() }}</div>
    @endif

    <a class="fixed bottom-24 right-6 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-primary-container text-white shadow-fab transition-all hover:brightness-110 active:scale-90 md:hidden" href="{{ route('transaksis.create') }}" aria-label="Tambah Transaksi">
        <span class="material-symbols-outlined text-3xl">add</span>
    </a>
@endsection
