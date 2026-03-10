@extends('admin.layouts.app')
@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang')

@section('content')
<div class="card" style="max-width:680px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2 text-danger"></i>Tambah Barang Baru</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Pedagang <span class="text-danger">*</span></label>
                <select name="pedagang_id" class="form-select" required>
                    <option value="">— Pilih Pedagang —</option>
                    @foreach($pedagangs as $p)
                        <option value="{{ $p->id }}" {{ old('pedagang_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pedagang }} — Kios {{ $p->kios?->nomor_kios }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" name="nama_barang" class="form-control"
                           value="{{ old('nama_barang') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        <option value="">— Pilih —</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control"
                           value="{{ old('harga') }}" min="0" step="100" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="satuan" class="form-control"
                           value="{{ old('satuan') }}" placeholder="kg / ikat / buah" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control"
                           value="{{ old('stok', 0) }}" min="0" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Barang</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG/PNG, maks. 2MB</small>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
                <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
