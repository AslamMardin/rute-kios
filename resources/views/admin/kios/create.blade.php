@extends('admin.layouts.app')
@section('title', 'Tambah Kios')
@section('page-title', 'Tambah Kios')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2 text-success"></i>Tambah Kios Baru</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.kios.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Pasar <span class="text-danger">*</span></label>
                    <select name="pasar_id" class="form-select" required>
                        <option value="">— Pilih Pasar —</option>
                        @foreach($pasars as $p)
                            <option value="{{ $p->id }}" {{ old('pasar_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_pasar }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nomor Kios <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_kios" class="form-control"
                           value="{{ old('nomor_kios') }}" placeholder="A1" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Kios <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kios" class="form-control"
                           value="{{ old('nama_kios') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-location-dot text-danger me-1"></i>Latitude
                    </label>
                    <input type="number" name="latitude" class="form-control"
                           value="{{ old('latitude') }}" step="any" placeholder="-3.123456">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        <i class="fas fa-location-dot text-danger me-1"></i>Longitude
                    </label>
                    <input type="number" name="longitude" class="form-control"
                           value="{{ old('longitude') }}" step="any" placeholder="119.123456">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Kios</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG/PNG, maks. 2MB</small>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
                <a href="{{ route('admin.kios.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
