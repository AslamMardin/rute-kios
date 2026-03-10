<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedagang;
use App\Models\Kios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PedagangController extends Controller
{
    public function index()
    {
        $pedagangs = Pedagang::with('kios.pasar')->latest()->paginate(10);
        return view('admin.pedagang.index', compact('pedagangs'));
    }

    public function create()
    {
        $kios = Kios::with('pasar')->orderBy('nama_kios')->get();
        return view('admin.pedagang.create', compact('kios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kios_id'        => 'required|exists:kios,id',
            'nama_pedagang'  => 'required|string|max:255',
            'no_telepon'     => 'nullable|string|max:20',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('kios_id', 'nama_pedagang', 'no_telepon');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pedagangs', 'public');
        }

        Pedagang::create($data);

        return redirect()->route('admin.pedagang.index')
            ->with('success', 'Pedagang berhasil ditambahkan.');
    }

    public function edit(Pedagang $pedagang)
    {
        $kios = Kios::with('pasar')->orderBy('nama_kios')->get();
        return view('admin.pedagang.edit', compact('pedagang', 'kios'));
    }

    public function update(Request $request, Pedagang $pedagang)
    {
        $request->validate([
            'kios_id'        => 'required|exists:kios,id',
            'nama_pedagang'  => 'required|string|max:255',
            'no_telepon'     => 'nullable|string|max:20',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('kios_id', 'nama_pedagang', 'no_telepon');

        if ($request->hasFile('foto')) {
            if ($pedagang->foto) {
                Storage::disk('public')->delete($pedagang->foto);
            }
            $data['foto'] = $request->file('foto')->store('pedagangs', 'public');
        }

        $pedagang->update($data);

        return redirect()->route('admin.pedagang.index')
            ->with('success', 'Pedagang berhasil diperbarui.');
    }

    public function destroy(Pedagang $pedagang)
    {
        if ($pedagang->foto) {
            Storage::disk('public')->delete($pedagang->foto);
        }

        $pedagang->delete();

        return redirect()->route('admin.pedagang.index')
            ->with('success', 'Pedagang berhasil dihapus.');
    }
}
