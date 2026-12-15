@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Periode Penilaian</h4>
            <p class="text-muted mb-0">Daftar periode penilaian kinerja mitra</p>
        </div>

        <a href="{{ route('periode.create') }}" class="btn btn-primary">
            + Tambah Periode
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Periode</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($periode as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_periode }}</td>
                            <td>{{ date('d-m-Y', strtotime($item->tanggal_mulai)) }}</td>
                            <td>{{ date('d-m-Y', strtotime($item->tanggal_selesai)) }}</td>
                            <td>
                                @if ($item->status == 'Aktif')
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('periode.edit', $item->id_periode) }}"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('periode.destroy', $item->id_periode) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus periode ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data periode.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-muted mb-0">
                Total periode: {{ $periode->count() }}
            </p>

        </div>
    </div>

</div>
@endsection