<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeController extends Controller
{
    public function index()
    {
        $periode = DB::table('PERIODE')
            ->orderBy('ID_PERIODE', 'asc')
            ->get();

        return view('periode.index', compact('periode'));
    }


    public function create()
    {
        return view('periode.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_periode' => 'required|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        DB::table('PERIODE')->insert([
            'NAMA_PERIODE' => $request->nama_periode,
            'TANGGAL_MULAI' => $request->tanggal_mulai,
            'TANGGAL_SELESAI' => $request->tanggal_selesai,
            'STATUS' => $request->status,
        ]);

        return redirect()->route('periode.index')
            ->with('success', 'Periode penilaian berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $periode = DB::table('PERIODE')
            ->where('ID_PERIODE', $id)
            ->first();

        if (!$periode) {
            abort(404);
        }

        return view('periode.edit', compact('periode'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_periode' => 'required|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        DB::table('PERIODE')
            ->where('ID_PERIODE', $id)
            ->update([
                'NAMA_PERIODE' => $request->nama_periode,
                'TANGGAL_MULAI' => $request->tanggal_mulai,
                'TANGGAL_SELESAI' => $request->tanggal_selesai,
                'STATUS' => $request->status,
            ]);

        return redirect()->route('periode.index')
            ->with('success', 'Periode penilaian berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $periode = DB::table('PERIODE')
            ->where('ID_PERIODE', $id)
            ->first();

        if (!$periode) {
            abort(404);
        }

        DB::table('PERIODE')
            ->where('ID_PERIODE', $id)
            ->delete();

        return redirect()->route('periode.index')
            ->with('success', 'Periode penilaian berhasil dihapus.');
    }
}
