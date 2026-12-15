<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MitraController extends Controller
{
    public function index()
    {
        $mitra = DB::table('MITRA')
            ->orderBy('ID_MITRA', 'asc')
            ->get();

        return view('mitra.index', compact('mitra'));
    }


    public function create()
    {
        return view('mitra.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'kode_mitra' => 'required|max:10|unique:MITRA,KODE_MITRA',
            'nama_mitra' => 'required|max:100',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        DB::table('MITRA')->insert([
            'KODE_MITRA' => $request->kode_mitra,
            'NAMA_MITRA' => $request->nama_mitra,
            'STATUS' => $request->status,
        ]);

        return redirect()->route('mitra.index')
            ->with('success', 'Data mitra berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $mitra = DB::table('MITRA')
            ->where('ID_MITRA', $id)
            ->first();

        if (!$mitra) {
            abort(404);
        }

        return view('mitra.edit', compact('mitra'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_mitra' => 'required|max:10|unique:MITRA,KODE_MITRA,' . $id . ',ID_MITRA',
            'nama_mitra' => 'required|max:100',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        DB::table('MITRA')
            ->where('ID_MITRA', $id)
            ->update([
                'KODE_MITRA' => $request->kode_mitra,
                'NAMA_MITRA' => $request->nama_mitra,
                'STATUS' => $request->status,
            ]);

        return redirect()->route('mitra.index')
            ->with('success', 'Data mitra berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $mitra = DB::table('MITRA')
            ->where('ID_MITRA', $id)
            ->first();

        if (!$mitra) {
            abort(404);
        }

        DB::table('MITRA')
            ->where('ID_MITRA', $id)
            ->delete();

        return redirect()->route('mitra.index')
            ->with('success', 'Data mitra berhasil dihapus.');
    }
}
