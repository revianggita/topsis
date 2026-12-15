<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Perangkingan TOPSIS</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
        }

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 8px;
        }

        th {
            background-color: #e9ecef;
            text-align: center;
        }

        td.center {
            text-align: center;
        }

        .best {
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <h2>LAPORAN HASIL PERANGKINGAN</h2>
    <div class="subtitle">
        SISTEM PENDUKUNG KEPUTUSAN METODE TOPSIS
    </div>

    <div class="info">
        <strong>Periode Penilaian:</strong>
        {{ $periode->nama_periode }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">Peringkat</th>
                <th width="15%">Kode Mitra</th>
                <th>Nama Mitra</th>
                <th width="20%">Nilai Preferensi</th>
                <th width="22%">Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($hasil as $item)
                <tr class="{{ $item->peringkat == 1 ? 'best' : '' }}">
                    <td class="center">{{ $item->peringkat }}</td>
                    <td class="center">{{ $item->kode_mitra }}</td>
                    <td>{{ $item->nama_mitra }}</td>
                    <td class="center">
                        {{ number_format($item->nilai_preferensi, 6) }}
                    </td>
                    <td class="center">
                        {{ $item->peringkat == 1 ? 'Alternatif Terbaik' : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dokumen hasil perhitungan metode TOPSIS.
    </div>

</body>
</html>
