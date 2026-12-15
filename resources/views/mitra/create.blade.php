@extends('layouts.app')

@section('title', 'Tambah Mitra')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Tambah Mitra</h3>
    <p class="text-muted">Tambahkan data mitra baru ke dalam sistem.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('mitra.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Mitra</label>
                <input type="text" name="kode_mitra"
                    class="form-control"
                    placeholder="Contoh: M016">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mitra</label>
                <input type="text" name="nama_mitra"
                    class="form-control"
                    placeholder="Masukkan nama mitra">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('mitra.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection