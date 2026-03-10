<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PasarController extends Controller
{
    public function index()
    {
        $pasars = Pasar::withCount('kios')->latest()->paginate(10);
        return view('admin.pasar.index', compact('pasars'));
    }

    public function create()
    {
        return view('admin.pasar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasar' => 'required|string|max:255',
            'alamat'     => 'required|string',
            'deskripsi'  => 'nullable|string',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('nama_pasar', 'alamat', 'deskripsi');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('pasars', 'public');
        }

        Pasar::create($data);

        return redirect()->route('admin.pasar.index')
            ->with('success', 'Pasar berhasil ditambahkan.');
    }

    public function edit(Pasar $pasar)
    {
        return view('admin.pasar.edit', compact('pasar'));
    }

    public function update(Request $request, Pasar $pasar)
    {
        $request->validate([
            'nama_pasar' => 'required|string|max:255',
            'alamat'     => 'required|string',
            'deskripsi'  => 'nullable|string',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('nama_pasar', 'alamat', 'deskripsi');

        if ($request->hasFile('gambar')) {
            if ($pasar->gambar) {
                Storage::disk('public')->delete($pasar->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('pasars', 'public');
        }

        $pasar->update($data);

        return redirect()->route('admin.pasar.index')
            ->with('success', 'Pasar berhasil diperbarui.');
    }

    public function destroy(Pasar $pasar)
    {
        if ($pasar->gambar) {
            Storage::disk('public')->delete($pasar->gambar);
        }

        $pasar->delete();

        return redirect()->route('admin.pasar.index')
            ->with('success', 'Pasar berhasil dihapus.');
    }
}
