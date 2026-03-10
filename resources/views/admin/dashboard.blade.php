@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color:#2563a8">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background:#2563a8">
                    <i class="fas fa-map-marker-alt fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pasar</div>
                    <div class="fs-3 fw-bold">{{ $data['total_pasar'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color:#16a34a">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background:#16a34a">
                    <i class="fas fa-th-large fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Kios</div>
                    <div class="fs-3 fw-bold">{{ $data['total_kios'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color:#f59e0b">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background:#f59e0b">
                    <i class="fas fa-user-tie fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pedagang</div>
                    <div class="fs-3 fw-bold">{{ $data['total_pedagang'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color:#dc2626">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 text-white" style="background:#dc2626">
                    <i class="fas fa-box-open fa-lg"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Barang</div>
                    <div class="fs-3 fw-bold">{{ $data['total_barang'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card p-4">
    <h6 class="fw-bold text-muted mb-3">
        <i class="fas fa-info-circle me-2"></i>Informasi Sistem
    </h6>
    <p class="mb-1"><strong>Sistem:</strong> Informasi Pasar Tradisional Kecamatan Mambi</p>
    <p class="mb-1"><strong>Kabupaten:</strong> Mamasa, Sulawesi Barat</p>
    <p class="mb-0 text-muted small">Kelola data pasar, kios, pedagang, dan barang melalui menu di sebelah kiri.</p>
</div>
@endsection
