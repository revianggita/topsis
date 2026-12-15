@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard</h3>
        <p class="text-muted">
            Selamat datang di Sistem Pendukung Keputusan Penilaian Kinerja Mitra.
        </p>
    </div>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Data Mitra</h6>
                    <h2 class="fw-bold text-primary">15</h2>
                    <small class="text-muted">Total mitra terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Data Kriteria</h6>
                    <h2 class="fw-bold text-success">4</h2>
                    <small class="text-muted">Kriteria penilaian</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Periode Penilaian</h6>
                    <h2 class="fw-bold text-warning">1</h2>
                    <small class="text-muted">Periode tersedia</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Data Penilaian</h6>
                    <h2 class="fw-bold text-danger">60</h2>
                    <small class="text-muted">Total nilai penilaian</small>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                Informasi Sistem
            </h5>

            <p>
                Sistem ini digunakan untuk membantu proses penilaian
                kinerja mitra pada pekerjaan Survey by Phone dan Data Entry
                menggunakan metode Technique for Order Preference by
                Similarity to Ideal Solution (TOPSIS).
            </p>

            <p class="mb-0 text-muted">
                Data yang digunakan pada aplikasi ini merupakan data simulasi.
            </p>

        </div>
    </div>

@endsection
