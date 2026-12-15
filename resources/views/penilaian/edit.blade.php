@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Data Penilaian</h4>
        <p class="text-muted mb-0">
            Perbarui nilai kriteria mitra.
        </p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="mb-4">
                <label class="form-label text-muted">Nama Mitra</label>
                <h5 class="fw-bold">{{ $mitra->nama_mitra }}</h5>

                <label class="form-label text-muted mt-2">Periode</label>
                <div>{{ $periode->nama_periode }}</div>
            </div>

            <hr>

            <form action="{{ route('penilaian.update', $mitra->id_mitra) }}"
                method="POST">

                @csrf
                @method('PUT')

                <input type="hidden" name="periode_id"
                    value="{{ $periode->id_periode }}">
                <input type="hidden" name="search"
                    value="{{ request('search') }}">

                @foreach ($penilaian as $item)
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        {{ $item->kode_kriteria }} - {{ $item->nama_kriteria }}
                    </label>

                    <input type="number"
                        name="nilai[{{ $item->id_penilaian }}]"
                        class="form-control"
                        value="{{ $item->nilai }}"
                        step="0.01"
                        min="0"
                        required>
                </div>
                @endforeach

                <div class="d-flex gap-2 mt-4">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('penilaian.index', [
                        'periode' => $periode->id_periode,
                        'search' => request('search')
                    ]) }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection