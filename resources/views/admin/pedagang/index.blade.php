@extends('admin.layouts.app')
@section('title', 'Data Pedagang')
@section('page-title', 'Data Pedagang')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-user-tie me-2 text-warning"></i>Daftar Pedagang</h6>
        <a href="{{ route('admin.pedagang.create') }}" class="btn btn-warning btn-sm text-white">
            <i class="fas fa-plus me-1"></i>Tambah Pedagang
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Foto</th>
                    <th>Nama Pedagang</th>
                    <th>Kios</th>
                    <th>Pasar</th>
                    <th>No. Telepon</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pedagangs as $i => $p)
                <tr>
                    <td class="ps-4">{{ $pedagangs->firstItem() + $i }}</td>
                    <td>
                        @if($p->foto)
                            <img src="{{ Storage::url($p->foto) }}" class="img-thumb rounded-circle" alt="">
                        @else
                            <div class="img-thumb bg-light d-flex align-items-center justify-content-center rounded-circle">
                                <i class="fas fa-user text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $p->nama_pedagang }}</td>
                    <td>{{ $p->kios?->nama_kios ?? '-' }}</td>
                    <td class="text-muted small">{{ $p->kios?->pasar?->nama_pasar ?? '-' }}</td>
                    <td>{{ $p->no_telepon ?? '—' }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.pedagang.edit', $p) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.pedagang.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus pedagang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pedagang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pedagangs->hasPages())
    <div class="card-footer bg-white">{{ $pedagangs->links() }}</div>
    @endif
</div>
@endsection
