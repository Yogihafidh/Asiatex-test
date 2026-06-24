<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(): View
    {
        $barangs = Barang::latest()->paginate(10);

        return view('barangs.index', compact('barangs'));
    }

    public function create(): View
    {
        return view('barangs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Barang::create($this->validatedData($request));

        return redirect()->route('barangs.index')->with('success', 'Master barang berhasil ditambahkan.');
    }

    public function show(Barang $barang): View
    {
        $barang->load('transaksis');

        return view('barangs.show', compact('barang'));
    }

    public function edit(Barang $barang): View
    {
        return view('barangs.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $barang->update($this->validatedData($request, $barang));

        return redirect()->route('barangs.index')->with('success', 'Master barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->transaksis()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $barang->delete();

        return redirect()->route('barangs.index')->with('success', 'Master barang berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kode_barang' => ['required', 'string', 'max:255', Rule::unique('barangs', 'kode_barang')->ignore($barang)],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
    }
}
