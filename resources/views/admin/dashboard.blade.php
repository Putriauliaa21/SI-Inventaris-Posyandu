@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">

    <!-- STAT CARDS -->
    <div class="row g-3 mb-4">

        <!-- Total Alat -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $totalAlat }}</h3>
                    <p>Total Alat</p>
                </div>
            </div>
        </div>

        <!-- Total Kategori -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="bi bi-tags"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $totalKategori }}</h3>
                    <p>Kategori Alat</p>
                </div>
            </div>
        </div>

        <!-- Alat Baik -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $alatBaik }}</h3>
                    <p>Kondisi Baik</p>
                </div>
            </div>
        </div>

        <!-- Alat Rusak -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $alatRusak }}</h3>
                    <p>Perlu Perbaikan</p>
                </div>
            </div>
        </div>

    </div>

    <!-- INFO SINGKAT -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2">Informasi Sistem</h6>
                    <p class="mb-0 text-muted">
                        Dashboard ini digunakan untuk memantau data alat Posyandu secara ringkas,
                        meliputi jumlah alat, kategori, serta kondisi alat untuk mendukung
                        pengelolaan sarana dan prasarana.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
