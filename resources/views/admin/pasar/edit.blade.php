@extends('admin.layouts.app')
@section('title', 'Edit Pasar')
@section('page-title', 'Edit Pasar')

@section('content')
<div class="card" style="max-width:680px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-warning"></i>Edit Pasar</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.pasar.update', $pasar) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pasar <span class="text-danger">*</span></label>
                <input type="text" name="nama_pasar" class="form-control"
                       value="{{ old('nama_pasar', $pasar->nama_pasar) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $pasar->alamat) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $pasar->deskripsi) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Pasar</label>
                @if($pasar->gambar)
                    <div class="mb-2">
                        <img src="{{ Storage::url($pasar->gambar) }}" style="height:80px;border-radius:8px">
                        <small class="text-muted ms-2">Foto saat ini</small>
                    </div>
                @endif
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i>Perbarui
                </button>
                <a href="{{ route('admin.pasar.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
