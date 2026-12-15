@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Hasil Perangkingan</h3>
            <p class="text-muted mb-0">
                Hasil akhir penilaian kinerja mitra menggunakan metode TOPSIS.
            </p>
        </div>

        @if ($hasil->isNotEmpty())
        <div class="d-flex justify-content-end align-items-center gap-2">
            <a href="{{ route('hasil.exportPdf', ['periode' => $periodeId]) }}"
                class="btn btn-danger"
                target="_blank">
                <i class="fas fa-file-pdf"></i>
                Export PDF
            </a>
            <a href="{{ route('hasil.exportExcel', ['periode' => $periodeId]) }}"
                class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
        </div>
        @endif
    </div>

    {{-- Pilihan Periode --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('hasil.index') }}" method="GET">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Pilih Periode Penilaian
                        </label>

                        <select name="periode" class="form-select">
                            @foreach ($periode as $p)
                            <option value="{{ $p->id_periode }}"
                                {{ $periodeId == $p->id_periode ? 'selected' : '' }}>
                                {{ $p->nama_periode }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Tampilkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Hasil Perangkingan --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Daftar Hasil Perangkingan</h5>
        </div>

        <div class="card-body">

            @if ($hasil->isEmpty())

            <div class="alert alert-warning mb-0">
                Belum ada hasil perhitungan TOPSIS untuk periode ini.
                Silakan lakukan perhitungan dan simpan hasil terlebih dahulu.
            </div>

            @else

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="70">Peringkat</th>
                            <th>Kode Mitra</th>
                            <th>Nama Mitra</th>
                            <th>Nilai Preferensi</th>
                            <th>Tanggal Hitung</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($hasil as $item)
                        <tr>
                            <td class="text-center fw-bold">
                                {{ $item->peringkat }}
                            </td>

                            <td class="text-center">
                                {{ $item->kode_mitra }}
                            </td>

                            <td>
                                {{ $item->nama_mitra }}
                            </td>

                            <td class="text-center">
                                {{ number_format($item->nilai_preferensi, 6) }}
                            </td>

                            <td class="text-center">
                                {{ $item->tanggal_hitung }}
                            </td>

                            <td class="text-center">
                                @if ($item->peringkat == 1)
                                <span class="badge bg-success">
                                    Alternatif Terbaik
                                </span>
                                @else
                                <span class="badge bg-secondary">
                                    -
                                </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @endif

        </div>
    </div>

</div>

@endsection