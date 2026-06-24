@csrf
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="kode_transaksi">Kode Transaksi</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('kode_transaksi') border-error @enderror" id="kode_transaksi" name="kode_transaksi" value="{{ old('kode_transaksi', $transaksi->kode_transaksi ?? 'TRX-'.now()->format('YmdHis')) }}">
        @error('kode_transaksi')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="tanggal_transaksi">Tanggal Transaksi</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('tanggal_transaksi') border-error @enderror" id="tanggal_transaksi" name="tanggal_transaksi" type="date" value="{{ old('tanggal_transaksi', isset($transaksi) ? $transaksi->tanggal_transaksi->format('Y-m-d') : now()->format('Y-m-d')) }}">
        @error('tanggal_transaksi')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="barang_id">Barang</label>
        <select class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('barang_id') border-error @enderror" id="barang_id" name="barang_id">
            <option value="">Pilih barang</option>
            @foreach ($barangs as $barang)
                <option value="{{ $barang->id }}" data-harga="{{ $barang->harga }}" @selected((string) old('barang_id', $transaksi->barang_id ?? '') === (string) $barang->id)>
                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                </option>
            @endforeach
        </select>
        @error('barang_id')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="jumlah">Jumlah</label>
        <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('jumlah') border-error @enderror" id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $transaksi->jumlah ?? 1) }}">
        @error('jumlah')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="harga_satuan">Harga Satuan</label>
        <div class="flex items-center gap-3 rounded-2xl border border-[#eff4ff] bg-surface-container-low p-4">
            <span class="material-symbols-outlined text-primary-container">sell</span>
            <input class="w-full border-0 bg-transparent p-0 text-lg font-extrabold text-primary-container focus:ring-0" id="harga_satuan" type="text" value="{{ isset($transaksi) ? number_format((float) $transaksi->harga_satuan, 0, ',', '.') : '' }}" readonly>
        </div>
        <p class="mt-2 text-sm text-on-surface-variant">Harga satuan otomatis mengikuti Master Barang yang dipilih.</p>
    </div>
</div>

<div class="mt-8 flex flex-col gap-3 sm:flex-row">
    <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-container px-5 py-3 text-sm font-bold text-white shadow-fab transition-all hover:brightness-110 active:scale-95" type="submit">
        <span class="material-symbols-outlined text-xl">save</span>
        Simpan
    </button>
    <a class="inline-flex items-center justify-center rounded-xl border border-outline-variant bg-white px-5 py-3 text-sm font-bold text-on-surface-variant transition-all hover:bg-surface-container-low active:scale-95" href="{{ route('transaksis.index') }}">Batal</a>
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
