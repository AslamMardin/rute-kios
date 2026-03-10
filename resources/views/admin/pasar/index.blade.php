@extends('admin.layouts.app')
@section('title', 'Data Pasar')
@section('page-title', 'Data Pasar')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Daftar Pasar</h6>
        <a href="{{ route('admin.pasar.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Tambah Pasar
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Gambar</th>
                    <th>Nama Pasar</th>
                    <th>Alamat</th>
                    <th>Jumlah Kios</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasars as $i => $pasar)
                <tr>
                    <td class="ps-4">{{ $pasars->firstItem() + $i }}</td>
                    <td>
                        @if($pasar->gambar)
                            <img src="{{ Storage::url($pasar->gambar) }}" class="img-thumb" alt="gambar">
                        @else
                            <div class="img-thumb bg-light d-flex align-items-center justify-content-center rounded">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $pasar->nama_pasar }}</td>
                    <td class="text-muted small">{{ Str::limit($pasar->alamat, 60) }}</td>
                    <td><span class="badge bg-primary">{{ $pasar->kios_count }} kios</span></td>
                    <td class="text-center">
                        <a href="{{ route('admin.pasar.edit', $pasar) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.pasar.destroy', $pasar) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus pasar ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pasar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pasars->hasPages())
    <div class="card-footer bg-white">{{ $pasars->links() }}</div>
    @endif
</div>
@endsection
