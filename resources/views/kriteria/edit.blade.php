@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="mb-1">Edit Kriteria</h4>
        <p class="text-muted mb-0">Formulir perubahan data kriteria</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('kriteria.update', $kriteria->id_kriteria) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text" name="kode_kriteria"
                        class="form-control"
                        value="{{ old('kode_kriteria', $kriteria->kode_kriteria) }}"
                        required>
                    @error('kode_kriteria')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria"
                        class="form-control"
                        value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}"
                        required>
                    @error('nama_kriteria')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Bobot (%)</label>
                    <input type="number" name="bobot"
                        class="form-control"
                        value="{{ old('bobot', $kriteria->bobot) }}"
                        min="0" max="100" step="0.01" required>
                    @error('bobot')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Atribut</label>
                    <select name="atribut" class="form-select" required>
                        <option value="Benefit" {{ $kriteria->atribut == 'Benefit' ? 'selected' : '' }}>
                            Benefit
                        </option>
                        <option value="Cost" {{ $kriteria->atribut == 'Cost' ? 'selected' : '' }}>
                            Cost
                        </option>
                    </select>
                    @error('atribut')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                        rows="3">{{ old('keterangan', $kriteria->keterangan) }}</textarea>
                    @error('keterangan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
