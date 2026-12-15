<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $periode = DB::table('PERIODE')
            ->orderBy('ID_PERIODE', 'desc')
            ->get();

        $periodeId = $request->input('periode')
            ?? DB::table('PERIODE')
            ->where('STATUS', 'Aktif')
            ->value('ID_PERIODE');

        $search = $request->input('search');

        $query = DB::table('MITRA')
            ->select('ID_MITRA', 'KODE_MITRA', 'NAMA_MITRA');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw(
                    'LOWER(NAMA_MITRA) LIKE ?',
                    ['%' . strtolower($search) . '%']
                )->orWhereRaw(
                    'LOWER(KODE_MITRA) LIKE ?',
                    ['%' . strtolower($search) . '%']
                );
            });
        }

        $mitra = $query
            ->orderBy('ID_MITRA', 'asc')
            ->paginate(10)
            ->appends($request->only(['search', 'periode']));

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
                'KRITERIA.KODE_KRITERIA',
                'PENILAIAN.NILAI'
            )
            ->get();

        $matriks = [];

        foreach ($dataPenilaian as $item) {
            $matriks[$item->id_mitra][$item->kode_kriteria] = $item->nilai;
        }

        return view('penilaian.index', compact(
            'mitra',
            'periode',
            'periodeId',
            'matriks'
        ));
    }


    public function edit($id)
    {
        $mitra = DB::table('MITRA')
            ->where('ID_MITRA', $id)
            ->first();

        if (!$mitra) {
            abort(404);
        }

        $periodeId = request('periode')
            ?? DB::table('PERIODE')
            ->where('STATUS', 'Aktif')
            ->value('ID_PERIODE');

        $periode = DB::table('PERIODE')
            ->where('ID_PERIODE', $periodeId)
            ->first();

        if (!$periode) {
            abort(404);
        }

        $penilaian = DB::table('PENILAIAN')
            ->join(
                'KRITERIA',
                'PENILAIAN.ID_KRITERIA',
                '=',
                'KRITERIA.ID_KRITERIA'
            )
            ->where('PENILAIAN.ID_MITRA', $id)
            ->where('PENILAIAN.ID_PERIODE', $periodeId)
            ->select(
                'PENILAIAN.ID_PENILAIAN',
                'PENILAIAN.NILAI',
                'KRITERIA.KODE_KRITERIA',
                'KRITERIA.NAMA_KRITERIA'
            )
            ->orderBy('KRITERIA.ID_KRITERIA')
            ->get();

        return view('penilaian.edit', compact(
            'mitra',
            'periode',
            'penilaian'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0',
        ]);

        foreach ($request->nilai as $idPenilaian => $nilai) {
            DB::table('PENILAIAN')
                ->where('ID_PENILAIAN', $idPenilaian)
                ->where('ID_MITRA', $id)
                ->update([
                    'NILAI' => $nilai,
                ]);
        }

        return redirect()->route('penilaian.index', [
            'periode' => $request->periode_id,
            'search' => $request->search,
        ])->with('success', 'Data penilaian berhasil diperbarui.');
    }
}
