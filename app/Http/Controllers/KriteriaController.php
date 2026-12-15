<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = DB::table('KRITERIA')
            ->orderBy('ID_KRITERIA', 'asc')
            ->get();

        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kriteria' => 'required|max:10|unique:KRITERIA,KODE_KRITERIA',
            'nama_kriteria' => 'required|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
            'atribut' => 'required|in:Benefit,Cost',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::table('KRITERIA')->insert([
            'KODE_KRITERIA' => $request->kode_kriteria,
            'NAMA_KRITERIA' => $request->nama_kriteria,
            'BOBOT' => $request->bobot,
            'ATRIBUT' => $request->atribut,
            'KETERANGAN' => $request->keterangan,
        ]);

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $kriteria = DB::table('KRITERIA')
            ->where('ID_KRITERIA', $id)
            ->first();

        if (!$kriteria) {
            abort(404);
        }

        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_kriteria' => 'required|max:10|unique:KRITERIA,KODE_KRITERIA,' . $id . ',ID_KRITERIA',
            'nama_kriteria' => 'required|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
            'atribut' => 'required|in:Benefit,Cost',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::table('KRITERIA')
            ->where('ID_KRITERIA', $id)
            ->update([
                'KODE_KRITERIA' => $request->kode_kriteria,
                'NAMA_KRITERIA' => $request->nama_kriteria,
                'BOBOT' => $request->bobot,
                'ATRIBUT' => $request->atribut,
                'KETERANGAN' => $request->keterangan,
            ]);

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kriteria = DB::table('KRITERIA')
            ->where('ID_KRITERIA', $id)
            ->first();

        if (!$kriteria) {
            abort(404);
        }

        DB::table('KRITERIA')
            ->where('ID_KRITERIA', $id)
            ->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil dihapus.');
    }
}
