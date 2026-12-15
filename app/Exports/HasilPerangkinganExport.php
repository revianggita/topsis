<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class HasilPerangkinganExport implements FromCollection, WithHeadings, WithMapping
{
    protected $periodeId;

    public function __construct($periodeId)
    {
        $this->periodeId = $periodeId;
    }

    public function collection()
    {
        return DB::table('HASIL_TOPSIS')
            ->join('MITRA', 'HASIL_TOPSIS.ID_MITRA', '=', 'MITRA.ID_MITRA')
            ->where('HASIL_TOPSIS.ID_PERIODE', $this->periodeId)
            ->orderBy('HASIL_TOPSIS.PERINGKAT')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Peringkat',
            'Kode Mitra',
            'Nama Mitra',
            'Nilai Preferensi',
            'Tanggal Hitung',
            'Keterangan',
        ];
    }

    public function map($hasil): array
    {
        return [
            $hasil->peringkat,
            $hasil->kode_mitra,
            $hasil->nama_mitra,
            $hasil->nilai_preferensi,
            $hasil->tanggal_hitung,
            $hasil->peringkat == 1 ? 'Alternatif Terbaik' : '-',
        ];
    }
}
