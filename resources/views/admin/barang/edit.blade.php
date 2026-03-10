@extends('admin.layouts.app')
@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')
<div class="card" style="max-width:680px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-warning"></i>Edit Barang</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Pedagang <span class="text-danger">*</span></label>
                <select name="pedagang_id" class="form-select" required>
                    <option value="">— Pilih Pedagang —</option>
                    @foreach($pedagangs as $p)
                        <option value="{{ $p->id }}"
                            {{ old('pedagang_id', $barang->pedagang_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pedagang }} — Kios {{ $p->kios?->nomor_kios }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_barang" class="form-control"
                           value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat }}"
                                {{ old('kategori', $barang->kategori) == $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control"
                           value="{{ old('harga', $barang->harga) }}" min="0" step="100" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="satuan" class="form-control"
                           value="{{ old('satuan', $barang->satuan) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control"
                           value="{{ old('stok', $barang->stok) }}" min="0" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Barang</label>
                    @if($barang->gambar)
                        <div class="mb-2">
                            <img src="{{ Storage::url($barang->gambar) }}" style="height:80px;border-radius:8px">
                            <small class="text-muted ms-2">Foto saat ini</small>
                        </div>
                    </div>
                    @endif
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning text-white">
                    <i class="fas fa-save me-1"></i>Perbarui
                </button>
                <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
