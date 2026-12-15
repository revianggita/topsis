@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="mb-1">Tambah Periode</h4>
        <p class="text-muted mb-0">Formulir penambahan periode penilaian</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('periode.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Periode</label>
                    <input type="text" name="nama_periode"
                        class="form-control"
                        value="{{ old('nama_periode') }}"
                        placeholder="Contoh: Periode 2" required>
                    @error('nama_periode')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai"
                        class="form-control"
                        value="{{ old('tanggal_mulai') }}" required>
                    @error('tanggal_mulai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai"
                        class="form-control"
                        value="{{ old('tanggal_selesai') }}" required>
                    @error('tanggal_selesai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('periode.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
