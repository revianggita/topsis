<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\HasilPerangkinganExport;
use Maatwebsite\Excel\Facades\Excel;

class HasilController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil daftar periode
        $periode = DB::table('PERIODE')
            ->orderBy('ID_PERIODE', 'desc')
            ->get();

        // Mengambil periode yang dipilih
        $periodeId = $request->input('periode')
            ?? DB::table('PERIODE')
            ->where('STATUS', 'Aktif')
            ->value('ID_PERIODE');

        // Mengambil hasil perangkingan
        $hasil = DB::table('HASIL_TOPSIS')
            ->join('MITRA', 'HASIL_TOPSIS.ID_MITRA', '=', 'MITRA.ID_MITRA')
            ->join('PERIODE', 'HASIL_TOPSIS.ID_PERIODE', '=', 'PERIODE.ID_PERIODE')
            ->where('HASIL_TOPSIS.ID_PERIODE', $periodeId)
            ->select(
                'HASIL_TOPSIS.*',
                'MITRA.KODE_MITRA',
                'MITRA.NAMA_MITRA',
                'PERIODE.NAMA_PERIODE'
            )
            ->orderBy('HASIL_TOPSIS.PERINGKAT')
            ->get();

        return view('hasil.index', compact(
            'periode',
            'periodeId',
            'hasil'
        ));
    }

    public function exportPdf(Request $request)
    {
        $periodeId = $request->input('periode');

        $periode = DB::table('PERIODE')
            ->where('ID_PERIODE', $periodeId)
            ->first();

        if (!$periode) {
            return back()->with('error', 'Periode tidak ditemukan.');
        }

        $hasil = DB::table('HASIL_TOPSIS')
            ->join('MITRA', 'HASIL_TOPSIS.ID_MITRA', '=', 'MITRA.ID_MITRA')
            ->where('HASIL_TOPSIS.ID_PERIODE', $periodeId)
            ->select(
                'HASIL_TOPSIS.*',
                'MITRA.KODE_MITRA',
                'MITRA.NAMA_MITRA'
            )
            ->orderBy('HASIL_TOPSIS.PERINGKAT')
            ->get();

        if ($hasil->isEmpty()) {
            return back()->with('error', 'Belum ada hasil perangkingan untuk diekspor.');
        }

        $pdf = Pdf::loadView('hasil.pdf', compact('periode', 'hasil'));

        return $pdf->download('Hasil-Perangkingan-' . $periode->nama_periode . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $periodeId = $request->input('periode');

        $periode = DB::table('PERIODE')
            ->where('ID_PERIODE', $periodeId)
            ->first();

        if (!$periode) {
            return back()->with('error', 'Periode tidak ditemukan.');
        }

        $jumlahHasil = DB::table('HASIL_TOPSIS')
            ->where('ID_PERIODE', $periodeId)
            ->count();

        if ($jumlahHasil == 0) {
            return back()->with('error', 'Belum ada hasil perangkingan untuk diekspor.');
        }

        return Excel::download(
            new HasilPerangkinganExport($periodeId),
            'Hasil-Perangkingan-' . $periode->nama_periode . '.xlsx'
        );
    }
}
