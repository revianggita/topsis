@extends('layouts.app')

@section('title', 'Edit Mitra')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Data Mitra</h3>
    <p class="text-muted">Ubah informasi data mitra.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('mitra.update', $mitra->id_mitra) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Mitra</label>
                <input type="text" name="kode_mitra"
                    class="form-control"
                    value="{{ $mitra->kode_mitra }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mitra</label>
                <input type="text" name="nama_mitra"
                    class="form-control"
                    value="{{ $mitra->nama_mitra }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Aktif"
                        {{ $mitra->status == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Tidak Aktif"
                        {{ $mitra->status == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('mitra.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection