@extends('layouts.app')

@section('title', 'Master Barang')

@section('content')
    <section class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-container">Inventory</p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-on-surface md:text-4xl">Master Barang</h1>
            <p class="mt-2 text-sm text-on-surface-variant">Manage your inventory products efficiently.</p>
        </div>

        <form class="flex items-center gap-3" method="GET" action="{{ route('barangs.index') }}">
            <div class="relative flex-1 md:w-72">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input class="w-full rounded-xl border-outline-variant bg-white py-3 pl-11 pr-4 text-sm shadow-sm focus:border-primary-container focus:ring-2 focus:ring-primary-container/20" name="search" placeholder="Cari barang..." type="search" value="{{ $search }}">
            </div>
            @if ($search)
                <a class="hidden rounded-xl border border-outline-variant bg-white px-4 py-3 text-sm font-bold text-on-surface-variant transition-all hover:bg-surface-container-low active:scale-95 sm:inline-flex" href="{{ route('barangs.index') }}">Reset</a>
            @endif
            <button class="inline-flex items-center gap-2 rounded-xl border border-outline-variant bg-white px-4 py-3 text-sm font-bold text-primary-container shadow-sm transition-all hover:bg-surface-container-low active:scale-95" type="submit">
                <span class="material-symbols-outlined text-xl">search</span>
                <span class="hidden sm:inline">Cari</span>
            </button>
            <a class="hidden items-center gap-2 rounded-xl bg-primary-container px-5 py-3 text-sm font-bold text-white shadow-fab transition-all hover:brightness-110 active:scale-95 md:inline-flex" href="{{ route('barangs.create') }}">
                <span class="material-symbols-outlined text-xl">add</span>
                Tambah Barang
            </a>
        </form>
    </section>

    @if ($search)
        <div class="mb-5 rounded-2xl border border-[#eff4ff] bg-white p-4 text-sm text-on-surface-variant shadow-soft">
            Menampilkan hasil pencarian untuk <span class="font-bold text-on-surface">"{{ $search }}"</span>.
            <a class="ml-2 font-bold text-primary-container hover:underline" href="{{ route('barangs.index') }}">Reset pencarian</a>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($barangs as $barang)
            <article class="group overflow-hidden rounded-2xl border border-[#eff4ff] bg-white shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary-container">
                <div class="flex items-start justify-between gap-4 border-b border-[#eff4ff] p-5">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-primary-fixed text-primary-container">
                            <span class="material-symbols-outlined">inventory_2</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-outline">{{ $barang->kode_barang }}</p>
                            <h2 class="truncate text-lg font-extrabold text-on-surface">{{ $barang->nama_barang }}</h2>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-surface-container px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-secondary">{{ $barang->kategori ?: 'Umum' }}</span>
                </div>

                <div class="space-y-4 p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-on-surface-variant">Harga</span>
                        <span class="text-lg font-extrabold text-primary-container">Rp {{ number_format((float) $barang->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-on-surface-variant">Stok</span>
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-extrabold text-on-surface">{{ $barang->stok }}</span>
                            <span class="{{ $barang->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }} rounded-full px-2 py-1 text-[10px] font-extrabold uppercase">
                                {{ $barang->stok > 0 ? 'In Stock' : 'Empty' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 bg-surface-container-low p-4">
                    <a class="rounded-xl p-2 text-secondary transition-all hover:bg-secondary-fixed active:scale-95" href="{{ route('barangs.show', $barang) }}" title="Lihat">
                        <span class="material-symbols-outlined">visibility</span>
                    </a>
                    <a class="rounded-xl p-2 text-primary-container transition-all hover:bg-primary-fixed active:scale-95" href="{{ route('barangs.edit', $barang) }}" title="Edit">
                        <span class="material-symbols-outlined">edit</span>
                    </a>
                    <form method="POST" action="{{ route('barangs.destroy', $barang) }}" onsubmit="return confirm('Hapus barang ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-xl p-2 text-error transition-all hover:bg-error-container active:scale-95" type="submit" title="Hapus">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-3xl border border-[#eff4ff] bg-white p-8 text-center shadow-soft">
                <span class="material-symbols-outlined mb-3 text-6xl text-primary-container/40">inventory_2</span>
                <h2 class="text-xl font-bold text-on-surface">Belum ada data barang.</h2>
                <p class="mt-2 text-sm text-on-surface-variant">{{ $search ? 'Tidak ada barang yang cocok dengan keyword pencarian.' : 'Tambahkan barang pertama untuk mulai mengelola inventaris.' }}</p>
            </div>
        @endforelse
    </section>

    <div class="mt-6">{{ $barangs->links() }}</div>

    <a class="fixed bottom-24 right-6 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-primary-container text-white shadow-fab transition-all hover:brightness-110 active:scale-90 md:hidden" href="{{ route('barangs.create') }}" aria-label="Tambah Barang">
        <span class="material-symbols-outlined text-3xl">add</span>
    </a>
@endsection
