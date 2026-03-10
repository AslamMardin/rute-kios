@extends('admin.layouts.app')
@section('title', 'Data Kios')
@section('page-title', 'Data Kios')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-th-large me-2 text-success"></i>Daftar Kios</h6>
        <a href="{{ route('admin.kios.create') }}" class="btn btn-success btn-sm">
            <i class="fas fa-plus me-1"></i>Tambah Kios
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Gambar</th>
                    <th>No. Kios</th>
                    <th>Nama Kios</th>
                    <th>Pasar</th>
                    <th>Koordinat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kios as $i => $k)
                <tr>
                    <td class="ps-4">{{ $kios->firstItem() + $i }}</td>
                    <td>
                        @if($k->gambar)
                            <img src="{{ Storage::url($k->gambar) }}" class="img-thumb" alt="">
                        @else
                            <div class="img-thumb bg-light d-flex align-items-center justify-content-center rounded">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td><span class="badge bg-secondary">{{ $k->nomor_kios }}</span></td>
                    <td class="fw-semibold">{{ $k->nama_kios }}</td>
                    <td class="text-muted small">{{ $k->pasar?->nama_pasar ?? '-' }}</td>
                    <td class="small text-muted">
                        @if($k->latitude && $k->longitude)
                            <i class="fas fa-location-dot text-danger me-1"></i>
                            {{ number_format($k->latitude, 6) }},<br>
                            {{ number_format($k->longitude, 6) }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.kios.edit', $k) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.kios.destroy', $k) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kios ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kios->hasPages())
    <div class="card-footer bg-white">{{ $kios->links() }}</div>
    @endif
</div>
@endsection
