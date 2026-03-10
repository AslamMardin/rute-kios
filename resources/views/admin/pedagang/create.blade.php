@extends('admin.layouts.app')
@section('title', 'Tambah Pedagang')
@section('page-title', 'Tambah Pedagang')

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2 text-warning"></i>Tambah Pedagang Baru</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.pedagang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Kios <span class="text-danger">*</span></label>
                <select name="kios_id" class="form-select" required>
                    <option value="">— Pilih Kios —</option>
                    @foreach($kios as $k)
                        <option value="{{ $k->id }}" {{ old('kios_id') == $k->id ? 'selected' : '' }}>
                            [{{ $k->nomor_kios }}] {{ $k->nama_kios }} — {{ $k->pasar?->nama_pasar }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pedagang <span class="text-danger">*</span></label>
                <input type="text" name="nama_pedagang" class="form-control"
                       value="{{ old('nama_pedagang') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control"
                       value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Pedagang</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <small class="text-muted">Format: JPG/PNG, maks. 2MB</small>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning text-white">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
                <a href="{{ route('admin.pedagang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
