@extends('admin.layouts.app')
@section('title', 'Edit Pedagang')
@section('page-title', 'Edit Pedagang')

@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-warning"></i>Edit Pedagang</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form action="{{ route('admin.pedagang.update', $pedagang) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Kios <span class="text-danger">*</span></label>
                <select name="kios_id" class="form-select" required>
                    <option value="">— Pilih Kios —</option>
                    @foreach($kios as $k)
                        <option value="{{ $k->id }}"
                            {{ old('kios_id', $pedagang->kios_id) == $k->id ? 'selected' : '' }}>
                            [{{ $k->nomor_kios }}] {{ $k->nama_kios }} — {{ $k->pasar?->nama_pasar }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pedagang <span class="text-danger">*</span></label>
                <input type="text" name="nama_pedagang" class="form-control"
                       value="{{ old('nama_pedagang', $pedagang->nama_pedagang) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control"
                       value="{{ old('no_telepon', $pedagang->no_telepon) }}">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Pedagang</label>
                @if($pedagang->foto)
                    <div class="mb-2">
                        <img src="{{ Storage::url($pedagang->foto) }}"
                             style="height:70px;width:70px;border-radius:50%;object-fit:cover">
                        <small class="text-muted ms-2">Foto saat ini</small>
                    </div>
                @endif
                <input type="file" name="foto" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning text-white">
                    <i class="fas fa-save me-1"></i>Perbarui
                </button>
                <a href="{{ route('admin.pedagang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
