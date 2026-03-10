<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Pedagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('pedagang.kios')->latest()->paginate(10);
        return view('admin.barang.index', compact('barangs'));
    }

    public function create()
    {
        $pedagangs = Pedagang::with('kios')->orderBy('nama_pedagang')->get();
        $kategori  = ['Sayuran', 'Buah', 'Daging', 'Ikan', 'Sembako', 'Pakaian', 'Elektronik', 'Lainnya'];
        return view('admin.barang.create', compact('pedagangs', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pedagang_id' => 'required|exists:pedagangs,id',
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'satuan'      => 'required|string|max:50',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('pedagang_id', 'nama_barang', 'kategori', 'harga', 'satuan', 'stok');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('barangs', 'public');
        }

        Barang::create($data);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $pedagangs = Pedagang::with('kios')->orderBy('nama_pedagang')->get();
        $kategori  = ['Sayuran', 'Buah', 'Daging', 'Ikan', 'Sembako', 'Pakaian', 'Elektronik', 'Lainnya'];
        return view('admin.barang.edit', compact('barang', 'pedagangs', 'kategori'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'pedagang_id' => 'required|exists:pedagangs,id',
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'satuan'      => 'required|string|max:50',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('pedagang_id', 'nama_barang', 'kategori', 'harga', 'satuan', 'stok');

        if ($request->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('barangs', 'public');
        }

        $barang->update($data);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
