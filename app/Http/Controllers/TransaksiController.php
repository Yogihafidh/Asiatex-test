<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(): View
    {
        $transaksis = Transaksi::with('barang')->latest()->paginate(10);

        return view('transaksis.index', compact('transaksis'));
    }

    public function create(): View
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('transaksis.create', compact('barangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        Transaksi::create($this->preparedData($request));

        return redirect()->route('transaksis.index')->with('success', 'Transaksi penjualan berhasil ditambahkan.');
    }

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load('barang');

        return view('transaksis.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi): View
    {
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('transaksis.edit', compact('transaksi', 'barangs'));
    }

    public function update(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $transaksi->update($this->preparedData($request, $transaksi));

        return redirect()->route('transaksis.index')->with('success', 'Transaksi penjualan berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        $transaksi->delete();

        return redirect()->route('transaksis.index')->with('success', 'Transaksi penjualan berhasil dihapus.');
    }

    private function preparedData(Request $request, ?Transaksi $transaksi = null): array
    {
        $validated = $request->validate([
            'kode_transaksi' => ['required', 'string', 'max:255', Rule::unique('transaksis', 'kode_transaksi')->ignore($transaksi)],
            'barang_id' => ['required', 'exists:barangs,id'],
            'tanggal_transaksi' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $barang = Barang::findOrFail($validated['barang_id']);
        $validated['harga_satuan'] = $barang->harga;
        $validated['total_harga'] = $validated['jumlah'] * $barang->harga;

        return $validated;
    }
}
