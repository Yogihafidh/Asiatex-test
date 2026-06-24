@csrf
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="kode_barang">Kode Barang</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('kode_barang') border-error @enderror" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang ?? '') }}">
        @error('kode_barang')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="nama_barang">Nama Barang</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('nama_barang') border-error @enderror" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}">
        @error('nama_barang')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="kategori">Kategori</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('kategori') border-error @enderror" id="kategori" name="kategori" value="{{ old('kategori', $barang->kategori ?? '') }}">
        @error('kategori')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="harga">Harga</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('harga') border-error @enderror" id="harga" name="harga" type="number" min="0" step="0.01" value="{{ old('harga', $barang->harga ?? '') }}">
        @error('harga')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="stok">Stok</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('stok') border-error @enderror" id="stok" name="stok" type="number" min="0" value="{{ old('stok', $barang->stok ?? '') }}">
        @error('stok')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-8 flex flex-col gap-3 sm:flex-row">
    <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-container px-5 py-3 text-sm font-bold text-white shadow-fab transition-all hover:brightness-110 active:scale-95" type="submit">
        <span class="material-symbols-outlined text-xl">save</span>
        Simpan
    </button>
    <a class="inline-flex items-center justify-center rounded-xl border border-outline-variant bg-white px-5 py-3 text-sm font-bold text-on-surface-variant transition-all hover:bg-surface-container-low active:scale-95" href="{{ route('barangs.index') }}">Batal</a>
</div>
