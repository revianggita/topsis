<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TopsisController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil seluruh data periode
        $periode = DB::table('PERIODE')
            ->orderBy('ID_PERIODE', 'desc')
            ->get();

        // Menentukan periode yang dipilih
        $periodeId = $request->input('periode')
            ?? DB::table('PERIODE')
            ->where('STATUS', 'Aktif')
            ->value('ID_PERIODE');

        // Mengambil data kriteria
        $kriteria = DB::table('KRITERIA')
            ->orderBy('ID_KRITERIA')
            ->get();

        // Mengambil jumlah mitra yang memiliki penilaian
        $jumlahMitra = DB::table('PENILAIAN')
            ->where('ID_PERIODE', $periodeId)
            ->distinct()
            ->count('ID_MITRA');

        // Mengambil jumlah data penilaian
        $jumlahPenilaian = DB::table('PENILAIAN')
            ->where('ID_PERIODE', $periodeId)
            ->count();

        // Mengambil data matriks keputusan
        $dataPenilaian = DB::table('PENILAIAN')
            ->join(
                'MITRA',
                'PENILAIAN.ID_MITRA',
                '=',
                'MITRA.ID_MITRA'
            )
            ->join(
                'KRITERIA',
                'PENILAIAN.ID_KRITERIA',
                '=',
                'KRITERIA.ID_KRITERIA'
            )
            ->where('PENILAIAN.ID_PERIODE', $periodeId)
            ->select(
                'MITRA.ID_MITRA',
                'MITRA.KODE_MITRA',
                'MITRA.NAMA_MITRA',
                'KRITERIA.KODE_KRITERIA',
                'PENILAIAN.NILAI'
            )
            ->orderBy('MITRA.ID_MITRA')
            ->orderBy('KRITERIA.ID_KRITERIA')
            ->get();

        // Membentuk matriks keputusan
        $matriks = [];

        foreach ($dataPenilaian as $item) {
            $matriks[$item->id_mitra]['kode_mitra'] = $item->kode_mitra;
            $matriks[$item->id_mitra]['nama_mitra'] = $item->nama_mitra;
            $matriks[$item->id_mitra][$item->kode_kriteria] = $item->nilai;
        }


        // Menghitung normalisasi matriks keputusan
        $normalisasi = [];

        // Menghitung akar jumlah kuadrat setiap kriteria
        $pembagi = [];

        foreach ($kriteria as $k) {
            $kode = $k->kode_kriteria;

            $jumlahKuadrat = 0;

            foreach ($matriks as $item) {
                $nilai = (float) $item[$kode];
                $jumlahKuadrat += pow($nilai, 2);
            }

            $pembagi[$kode] = sqrt($jumlahKuadrat);
        }

        // Menghitung nilai normalisasi setiap mitra
        foreach ($matriks as $id => $item) {
            foreach ($kriteria as $k) {
                $kode = $k->kode_kriteria;

                $normalisasi[$id][$kode] =
                    (float) $item[$kode] / $pembagi[$kode];
            }
        }


        // Menghitung matriks normalisasi terbobot
        $terbobot = [];

        foreach ($matriks as $id => $item) {
            foreach ($kriteria as $k) {
                $kode = $k->kode_kriteria;

                // Bobot diubah dari persen menjadi desimal
                $bobot = (float) $k->bobot / 100;

                $terbobot[$id][$kode] =
                    $normalisasi[$id][$kode] * $bobot;
            }
        }


        // Menentukan solusi ideal positif dan negatif
        $idealPositif = [];
        $idealNegatif = [];

        foreach ($kriteria as $k) {
            $kode = $k->kode_kriteria;

            $nilaiKolom = [];

            foreach ($terbobot as $item) {
                $nilaiKolom[] = $item[$kode];
            }

            if (strtolower($k->atribut) == 'benefit') {
                $idealPositif[$kode] = max($nilaiKolom);
                $idealNegatif[$kode] = min($nilaiKolom);
            } else {
                $idealPositif[$kode] = min($nilaiKolom);
                $idealNegatif[$kode] = max($nilaiKolom);
            }
        }


        // Menghitung jarak solusi ideal positif dan negatif
        $jarakPositif = [];
        $jarakNegatif = [];

        foreach ($terbobot as $id => $item) {
            $jumlahPositif = 0;
            $jumlahNegatif = 0;

            foreach ($kriteria as $k) {
                $kode = $k->kode_kriteria;

                $jumlahPositif += pow(
                    $item[$kode] - $idealPositif[$kode],
                    2
                );

                $jumlahNegatif += pow(
                    $item[$kode] - $idealNegatif[$kode],
                    2
                );
            }

            $jarakPositif[$id] = sqrt($jumlahPositif);
            $jarakNegatif[$id] = sqrt($jumlahNegatif);
        }


        // Menghitung nilai preferensi setiap mitra
        $preferensi = [];

        foreach ($matriks as $id => $item) {
            $totalJarak = $jarakPositif[$id] + $jarakNegatif[$id];

            $preferensi[$id] = $totalJarak > 0
                ? $jarakNegatif[$id] / $totalJarak
                : 0;
        }

        return view('topsis.index', compact(
            'periode',
            'periodeId',
            'kriteria',
            'jumlahMitra',
            'jumlahPenilaian',
            'matriks',
            'normalisasi',
            'terbobot',
            'idealPositif',
            'idealNegatif',
            'jarakPositif',
            'jarakNegatif',
            'preferensi'
        ));
    }


    public function simpan(Request $request)
    {
        $request->validate([
            'periode' => 'required|integer',
        ]);

        $periodeId = $request->periode;

        // Memastikan periode tersedia
        $periode = DB::table('PERIODE')
            ->where('ID_PERIODE', $periodeId)
            ->first();

        if (!$periode) {
            return back()->with('error', 'Periode tidak ditemukan.');
        }

        // Mengambil kriteria
        $kriteria = DB::table('KRITERIA')
            ->orderBy('ID_KRITERIA')
            ->get();

        if ($kriteria->isEmpty()) {
            return back()->with('error', 'Data kriteria belum tersedia.');
        }

        // Mengambil data penilaian
        $dataPenilaian = DB::table('PENILAIAN')
            ->join(
                'KRITERIA',
                'PENILAIAN.ID_KRITERIA',
                '=',
                'KRITERIA.ID_KRITERIA'
            )
            ->where('PENILAIAN.ID_PERIODE', $periodeId)
            ->select(
                'PENILAIAN.ID_MITRA',
                'PENILAIAN.NILAI',
                'KRITERIA.KODE_KRITERIA'
            )
            ->get();

        // Membentuk matriks keputusan
        $matriks = [];

        foreach ($dataPenilaian as $item) {
            $matriks[$item->id_mitra][$item->kode_kriteria] =
                (float) $item->nilai;
        }

        // Memastikan seluruh nilai penilaian tersedia
        $dataLengkap = !empty($matriks);

        foreach ($matriks as $item) {
            foreach ($kriteria as $k) {
                if (!array_key_exists($k->kode_kriteria, $item)) {
                    $dataLengkap = false;
                    break 2;
                }
            }
        }

        if (!$dataLengkap) {
            return back()->with(
                'error',
                'Data penilaian belum lengkap. Hasil tidak disimpan.'
            );
        }

        // Menghitung penyebut normalisasi
        $pembagi = [];

        foreach ($kriteria as $k) {
            $kode = $k->kode_kriteria;
            $jumlahKuadrat = 0;

            foreach ($matriks as $item) {
                $jumlahKuadrat += pow($item[$kode], 2);
            }

            $pembagi[$kode] = sqrt($jumlahKuadrat);

            if ($pembagi[$kode] == 0) {
                return back()->with(
                    'error',
                    'Terdapat kriteria dengan nilai normalisasi nol.'
                );
            }
        }

        // Menghitung normalisasi dan normalisasi terbobot
        $terbobot = [];

        foreach ($matriks as $id => $item) {
            foreach ($kriteria as $k) {
                $kode = $k->kode_kriteria;

                $normalisasi = $item[$kode] / $pembagi[$kode];
                $bobot = (float) $k->bobot / 100;

                $terbobot[$id][$kode] = $normalisasi * $bobot;
            }
        }

        // Menentukan solusi ideal positif dan negatif
        $idealPositif = [];
        $idealNegatif = [];

        foreach ($kriteria as $k) {
            $kode = $k->kode_kriteria;
            $nilaiKolom = [];

            foreach ($terbobot as $item) {
                $nilaiKolom[] = $item[$kode];
            }

            if (strtolower($k->atribut) == 'benefit') {
                $idealPositif[$kode] = max($nilaiKolom);
                $idealNegatif[$kode] = min($nilaiKolom);
            } else {
                $idealPositif[$kode] = min($nilaiKolom);
                $idealNegatif[$kode] = max($nilaiKolom);
            }
        }

        // Menghitung jarak dan nilai preferensi
        $hasil = [];

        foreach ($terbobot as $id => $item) {
            $jumlahPositif = 0;
            $jumlahNegatif = 0;

            foreach ($kriteria as $k) {
                $kode = $k->kode_kriteria;

                $jumlahPositif += pow(
                    $item[$kode] - $idealPositif[$kode],
                    2
                );

                $jumlahNegatif += pow(
                    $item[$kode] - $idealNegatif[$kode],
                    2
                );
            }

            $dPositif = sqrt($jumlahPositif);
            $dNegatif = sqrt($jumlahNegatif);
            $totalJarak = $dPositif + $dNegatif;

            $preferensi = $totalJarak > 0
                ? $dNegatif / $totalJarak
                : 0;

            $hasil[] = [
                'id_mitra' => $id,
                'nilai' => $preferensi,
            ];
        }

        // Mengurutkan berdasarkan nilai preferensi tertinggi
        usort($hasil, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        // Menyimpan hasil ke Oracle
        DB::transaction(function () use ($hasil, $periodeId) {

            // Menghapus hasil lama untuk periode yang sama
            DB::table('HASIL_TOPSIS')
                ->where('ID_PERIODE', $periodeId)
                ->delete();

            foreach ($hasil as $index => $item) {
                DB::table('HASIL_TOPSIS')->insert([
                    'ID_MITRA' => $item['id_mitra'],
                    'ID_PERIODE' => $periodeId,
                    'NILAI_PREFERENSI' => $item['nilai'],
                    'PERINGKAT' => $index + 1,
                    'TANGGAL_HITUNG' => DB::raw('CURRENT_TIMESTAMP'),
                ]);
            }
        });

        return redirect()
            ->route('topsis.index', ['periode' => $periodeId])
            ->with('success', 'Hasil perhitungan TOPSIS berhasil disimpan.');
    }
}
