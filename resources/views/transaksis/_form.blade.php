@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="kode_transaksi">Kode Transaksi</label>
        <input class="form-control @error('kode_transaksi') is-invalid @enderror" id="kode_transaksi" name="kode_transaksi" value="{{ old('kode_transaksi', $transaksi->kode_transaksi ?? 'TRX-'.now()->format('YmdHis')) }}">
        @error('kode_transaksi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="tanggal_transaksi">Tanggal Transaksi</label>
        <input class="form-control @error('tanggal_transaksi') is-invalid @enderror" id="tanggal_transaksi" name="tanggal_transaksi" type="date" value="{{ old('tanggal_transaksi', isset($transaksi) ? $transaksi->tanggal_transaksi->format('Y-m-d') : now()->format('Y-m-d')) }}">
        @error('tanggal_transaksi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="barang_id">Barang</label>
        <select class="form-select @error('barang_id') is-invalid @enderror" id="barang_id" name="barang_id">
            <option value="">Pilih barang</option>
            @foreach ($barangs as $barang)
                <option value="{{ $barang->id }}" data-harga="{{ $barang->harga }}" @selected((string) old('barang_id', $transaksi->barang_id ?? '') === (string) $barang->id)>
                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                </option>
            @endforeach
        </select>
        @error('barang_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="jumlah">Jumlah</label>
        <input class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $transaksi->jumlah ?? 1) }}">
        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="harga_satuan">Harga Satuan</label>
        <input class="form-control" id="harga_satuan" type="text" value="{{ isset($transaksi) ? number_format((float) $transaksi->harga_satuan, 0, ',', '.') : '' }}" readonly>
        <div class="form-text">Otomatis dari Master Barang.</div>
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn btn-secondary" href="{{ route('transaksis.index') }}">Batal</a>
</div>

@push('scripts')
    <script>
        const barangSelect = document.getElementById('barang_id');
        const hargaInput = document.getElementById('harga_satuan');
        const formatRupiah = value => new Intl.NumberFormat('id-ID').format(Number(value || 0));

        function syncHarga() {
            const selected = barangSelect.options[barangSelect.selectedIndex];
            hargaInput.value = selected?.dataset.harga ? formatRupiah(selected.dataset.harga) : '';
        }

        barangSelect.addEventListener('change', syncHarga);
        syncHarga();
    </script>
@endpush
