@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Data Penilaian</h4>
        <p class="text-muted mb-0">
            Matriks penilaian kinerja mitra berdasarkan kriteria.
        </p>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Total Mitra</small>
                    <h4 class="fw-bold mb-0">{{ $mitra->total() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}

                        <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                    </div>
                    @endif
                    <small class="text-muted">Jumlah Kriteria</small>
                    <h4 class="fw-bold mb-0">4</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Periode Dipilih</small>
                    <h4 class="fw-bold mb-0">
                        {{ optional($periode->firstWhere('id_periode', $periodeId))->nama_periode ?? '-' }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">


            {{-- Filter periode dan pencarian --}}
            <form action="{{ route('penilaian.index') }}" method="GET"
                class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label">Pilih Periode</label>

                    <select name="periode" class="form-select"
                        onchange="this.form.submit()">

                        @foreach ($periode as $p)
                        <option value="{{ $p->id_periode }}"
                            {{ $periodeId == $p->id_periode ? 'selected' : '' }}>
                            {{ $p->nama_periode }}
                        </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label">Cari Mitra</label>

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Masukkan nama atau kode mitra..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('penilaian.index', ['periode' => $periodeId]) }}"
                        class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>

            {{-- Tabel matriks --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">No</th>
                            <th>Kode Mitra</th>
                            <th>Nama Mitra</th>
                            <th class="text-center">C1</th>
                            <th class="text-center">C2</th>
                            <th class="text-center">C3</th>
                            <th class="text-center">C4</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($mitra as $item)
                        <tr>
                            <td class="text-center">
                                {{ $mitra->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $item->kode_mitra }}</td>
                            <td>{{ $item->nama_mitra }}</td>

                            <td class="text-center">
                                {{ $matriks[$item->id_mitra]['C1'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $matriks[$item->id_mitra]['C2'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $matriks[$item->id_mitra]['C3'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $matriks[$item->id_mitra]['C4'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('penilaian.edit', [
                                    'id' => $item->id_mitra,
                                    'periode' => $periodeId,
                                    'search' => request('search')
                                    ]) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada data mitra.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

                <small class="text-muted">
                    Menampilkan {{ $mitra->firstItem() ?? 0 }}
                    sampai {{ $mitra->lastItem() ?? 0 }}
                    dari {{ $mitra->total() }} mitra
                </small>

                <div>
                    {{ $mitra->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>

</div>

@endsection