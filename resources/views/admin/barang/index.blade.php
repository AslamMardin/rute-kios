@extends('admin.layouts.app')
@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold"><i class="fas fa-box-open me-2 text-danger"></i>Daftar Barang</h6>
        <a href="{{ route('admin.barang.create') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-plus me-1"></i>Tambah Barang
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Pedagang</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $i => $b)
                <tr>
                    <td class="ps-4">{{ $barangs->firstItem() + $i }}</td>
                    <td>
                        @if($b->gambar)
                            <img src="{{ Storage::url($b->gambar) }}" class="img-thumb" alt="">
                        @else
                            <div class="img-thumb bg-light d-flex align-items-center justify-content-center rounded">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $b->nama_barang }}</td>
                    <td>
                        <span class="badge bg-info text-dark badge-kategori">{{ $b->kategori }}</span>
                    </td>
                    <td>Rp {{ number_format($b->harga, 0, ',', '.') }}/{{ $b->satuan }}</td>
                    <td>
                        <span class="badge {{ $b->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $b->stok }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $b->pedagang?->nama_pedagang ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.barang.edit', $b) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.barang.destroy', $b) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barangs->hasPages())
    <div class="card-footer bg-white">{{ $barangs->links() }}</div>
    @endif
</div>
@endsection
