<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kios;
use App\Models\Pasar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KiosController extends Controller
{
    public function index()
    {
        $kios = Kios::with('pasar')->latest()->paginate(10);
        return view('admin.kios.index', compact('kios'));
    }

    public function create()
    {
        $pasars = Pasar::orderBy('nama_pasar')->get();
        return view('admin.kios.create', compact('pasars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasar_id'    => 'required|exists:pasars,id',
            'nama_kios'   => 'required|string|max:255',
            'nomor_kios'  => 'required|string|max:50',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('pasar_id', 'nama_kios', 'nomor_kios', 'latitude', 'longitude');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kios', 'public');
        }

        Kios::create($data);

        return redirect()->route('admin.kios.index')
            ->with('success', 'Kios berhasil ditambahkan.');
    }

    public function edit(Kios $kio)
    {
        $pasars = Pasar::orderBy('nama_pasar')->get();
        return view('admin.kios.edit', compact('kio', 'pasars'));
    }

    public function update(Request $request, Kios $kio)
    {
        $request->validate([
            'pasar_id'    => 'required|exists:pasars,id',
            'nama_kios'   => 'required|string|max:255',
            'nomor_kios'  => 'required|string|max:50',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('pasar_id', 'nama_kios', 'nomor_kios', 'latitude', 'longitude');

        if ($request->hasFile('gambar')) {
            if ($kio->gambar) {
                Storage::disk('public')->delete($kio->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kios', 'public');
        }

        $kio->update($data);

        return redirect()->route('admin.kios.index')
            ->with('success', 'Kios berhasil diperbarui.');
    }

    public function destroy(Kios $kio)
    {
        if ($kio->gambar) {
            Storage::disk('public')->delete($kio->gambar);
        }

        $kio->delete();

        return redirect()->route('admin.kios.index')
            ->with('success', 'Kios berhasil dihapus.');
    }
}
