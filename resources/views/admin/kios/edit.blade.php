@extends('admin.layouts.app')
@section('title', 'Edit Kios')
@section('page-title', 'Edit Kios')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-warning"></i>Edit Kios</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.kios.update', $kio) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Pasar <span class="text-danger">*</span></label>
                    <select name="pasar_id" class="form-select" required>
                        <option value="">— Pilih Pasar —</option>
                        @foreach($pasars as $p)
                            <option value="{{ $p->id }}"
                                {{ old('pasar_id', $kio->pasar_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_pasar }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nomor Kios <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_kios" class="form-control"
                           value="{{ old('nomor_kios', $kio->nomor_kios) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Kios <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kios" class="form-control"
                           value="{{ old('nama_kios', $kio->nama_kios) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Latitude</label>
                    <input type="number" name="latitude" class="form-control" step="any"
                           value="{{ old('latitude', $kio->latitude) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Longitude</label>
                    <input type="number" name="longitude" class="form-control" step="any"
                           value="{{ old('longitude', $kio->longitude) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Kios</label>
                    @if($kio->gambar)
                        <div class="mb-2">
                            <img src="{{ Storage::url($kio->gambar) }}" style="height:80px;border-radius:8px">
                            <small class="text-muted ms-2">Foto saat ini</small>
                        </div>
                    @endif
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i>Perbarui
                </button>
                <a href="{{ route('admin.kios.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
