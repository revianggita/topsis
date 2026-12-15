@extends('layouts.app')

@section('content')

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Perhitungan TOPSIS</h3>
            <p class="text-muted mb-0">
                Proses perhitungan penilaian kinerja mitra menggunakan metode TOPSIS.
            </p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('topsis.index') }}" method="GET">
                <div class="row align-items-end">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">
                            Pilih Periode Penilaian
                        </label>

                        <select name="periode" class="form-select"
                            onchange="this.form.submit()">
                            @foreach ($periode as $item)
                            <option value="{{ $item->id_periode }}"
                                {{ $periodeId == $item->id_periode ? 'selected' : '' }}>
                                {{ $item->nama_periode }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Jumlah Mitra</p>
                    <h3 class="fw-bold">{{ $jumlahMitra }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Jumlah Kriteria</p>
                    <h3 class="fw-bold">{{ $kriteria->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Jumlah Data Penilaian</p>
                    <h3 class="fw-bold">{{ $jumlahPenilaian }}</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Data Kriteria dan Bobot</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Bobot</th>
                            <th>Atribut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kriteria as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->kode_kriteria }}</td>
                            <td>{{ $item->nama_kriteria }}</td>
                            <td>{{ $item->bobot }}%</td>
                            <td>{{ $item->atribut }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Data kriteria belum tersedia.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold">Proses Perhitungan</h5>

            <p class="text-muted">
                Perhitungan menggunakan metode TOPSIS dilakukan melalui
                beberapa tahapan, yaitu:
            </p>

            <ol>
                <li>Membentuk matriks keputusan.</li>
                <li>Melakukan normalisasi matriks keputusan.</li>
                <li>Menghitung matriks normalisasi terbobot.</li>
                <li>Menentukan solusi ideal positif dan negatif.</li>
                <li>Menghitung jarak setiap alternatif terhadap solusi ideal.</li>
                <li>Menghitung nilai preferensi dan menentukan peringkat mitra.</li>
            </ol>

        </div>
    </div>

</div>


<div class="card shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Matriks Keputusan (X)</h5>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Matriks keputusan merupakan nilai awal penilaian setiap mitra
            berdasarkan empat kriteria pada periode yang dipilih.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Mitra</th>
                        <th>Nama Mitra</th>
                        <th>C1</th>
                        <th>C2</th>
                        <th>C3</th>
                        <th>C4</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($matriks as $id => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['kode_mitra'] }}</td>
                        <td>{{ $item['nama_mitra'] }}</td>
                        <td>{{ $item['C1'] ?? '-' }}</td>
                        <td>{{ $item['C2'] ?? '-' }}</td>
                        <td>{{ $item['C3'] ?? '-' }}</td>
                        <td>{{ $item['C4'] ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Data penilaian belum tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Matriks Normalisasi (R)</h5>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Matriks normalisasi diperoleh dengan membagi setiap nilai
            pada matriks keputusan dengan akar jumlah kuadrat nilai
            pada masing-masing kriteria.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Mitra</th>
                        <th>Nama Mitra</th>
                        @foreach ($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @foreach ($matriks as $id => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['kode_mitra'] }}</td>
                        <td>{{ $item['nama_mitra'] }}</td>

                        @foreach ($kriteria as $k)
                        <td>
                            {{ number_format($normalisasi[$id][$k->kode_kriteria], 4) }}
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Matriks Normalisasi Terbobot (Y)</h5>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Matriks normalisasi terbobot diperoleh dengan mengalikan
            setiap nilai normalisasi dengan bobot masing-masing kriteria.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Mitra</th>
                        <th>Nama Mitra</th>

                        @foreach ($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @foreach ($matriks as $id => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['kode_mitra'] }}</td>
                        <td>{{ $item['nama_mitra'] }}</td>

                        @foreach ($kriteria as $k)
                        <td>
                            {{ number_format($terbobot[$id][$k->kode_kriteria], 4) }}
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Solusi Ideal Positif (A+) dan Negatif (A−)</h5>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Solusi ideal positif merupakan nilai terbaik, sedangkan
            solusi ideal negatif merupakan nilai terburuk berdasarkan
            atribut masing-masing kriteria.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Keterangan</th>

                        @foreach ($kriteria as $k)
                        <th>{{ $k->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <th>Ideal Positif (A+)</th>

                        @foreach ($kriteria as $k)
                        <td>
                            {{ number_format($idealPositif[$k->kode_kriteria], 4) }}
                        </td>
                        @endforeach
                    </tr>

                    <tr>
                        <th>Ideal Negatif (A−)</th>

                        @foreach ($kriteria as $k)
                        <td>
                            {{ number_format($idealNegatif[$k->kode_kriteria], 4) }}
                        </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Jarak Solusi Ideal (D+ dan D−)</h5>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Jarak solusi ideal menunjukkan kedekatan setiap mitra
            terhadap solusi ideal positif dan solusi ideal negatif.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Mitra</th>
                        <th>Nama Mitra</th>
                        <th>D+</th>
                        <th>D−</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($matriks as $id => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['kode_mitra'] }}</td>
                        <td>{{ $item['nama_mitra'] }}</td>
                        <td>{{ number_format($jarakPositif[$id], 6) }}</td>
                        <td>{{ number_format($jarakNegatif[$id], 6) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card shadow-sm mt-4 mb-4">
    <div class="card-header bg-white">
        <h5 class="fw-bold mb-0">Hasil Nilai Preferensi TOPSIS</h5>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Nilai preferensi diperoleh dari perbandingan jarak
            solusi ideal negatif dengan total jarak solusi ideal.
            Semakin besar nilai preferensi, semakin baik hasilnya.
        </p>

        @php
        $hasilPreferensi = [];

        foreach ($preferensi as $id => $nilai) {
        $hasilPreferensi[] = [
        'id' => $id,
        'kode' => $matriks[$id]['kode_mitra'],
        'nama' => $matriks[$id]['nama_mitra'],
        'nilai' => $nilai
        ];
        }

        usort($hasilPreferensi, function ($a, $b) {
        return $b['nilai'] <=> $a['nilai'];
            });
            @endphp

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Peringkat</th>
                            <th>Kode Mitra</th>
                            <th>Nama Mitra</th>
                            <th>Nilai Preferensi (V)</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($hasilPreferensi as $hasil)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $hasil['kode'] }}</td>
                            <td>{{ $hasil['nama'] }}</td>
                            <td>{{ number_format($hasil['nilai'], 6) }}</td>
                            <td>
                                @if ($loop->first)
                                <span class="badge bg-success">
                                    Alternatif Terbaik
                                </span>
                                @else
                                -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </div>
</div>

<div class="card shadow-sm mt-4 mb-4">
    <div class="card-body text-end">
        <form action="{{ route('topsis.simpan') }}" method="POST"
            onsubmit="return confirm('Simpan hasil perhitungan TOPSIS untuk periode ini?')">
            @csrf

            <input type="hidden" name="periode" value="{{ $periodeId }}">

            <button type="submit" class="btn btn-primary">
                Simpan Hasil TOPSIS
            </button>
        </form>
    </div>
</div>

@endsection