@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="mb-1">Tambah Kriteria</h4>
        <p class="text-muted mb-0">Formulir penambahan data kriteria penilaian</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('kriteria.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text" name="kode_kriteria"
                        class="form-control" value="{{ old('kode_kriteria') }}"
                        placeholder="Contoh: C5" required>
                    @error('kode_kriteria')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria"
                        class="form-control" value="{{ old('nama_kriteria') }}"
                        placeholder="Masukkan nama kriteria" required>
                    @error('nama_kriteria')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Bobot (%)</label>
                    <input type="number" name="bobot"
                        class="form-control" value="{{ old('bobot') }}"
                        min="0" max="100" step="0.01"
                        placeholder="Contoh: 10" required>
                    @error('bobot')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Atribut</label>
                    <select name="atribut" class="form-select" required>
                        <option value="">-- Pilih Atribut --</option>
                        <option value="Benefit">Benefit</option>
                        <option value="Cost">Cost</option>
                    </select>
                    @error('atribut')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                        rows="3" placeholder="Masukkan keterangan">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('kriteria.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
