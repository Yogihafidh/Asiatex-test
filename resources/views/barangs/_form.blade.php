@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="kode_barang">Kode Barang</label>
        <input class="form-control @error('kode_barang') is-invalid @enderror" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang ?? '') }}">
        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="nama_barang">Nama Barang</label>
        <input class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}">
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="kategori">Kategori</label>
        <input class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" value="{{ old('kategori', $barang->kategori ?? '') }}">
        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="harga">Harga</label>
        <input class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" type="number" min="0" step="0.01" value="{{ old('harga', $barang->harga ?? '') }}">
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="stok">Stok</label>
        <input class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" type="number" min="0" value="{{ old('stok', $barang->stok ?? '') }}">
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn btn-secondary" href="{{ route('barangs.index') }}">Batal</a>
</div>
