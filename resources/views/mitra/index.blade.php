@extends('layouts.app')

@section('title', 'Data Mitra')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Data Mitra</h3>
        <p class="text-muted mb-0">
            Daftar mitra yang terdaftar dalam sistem.
        </p>
    </div>

    <a href="{{ route('mitra.create') }}" class="btn btn-primary">
        + Tambah Mitra
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Kode Mitra</th>
                        <th>Nama Mitra</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mitra as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_mitra }}</td>
                        <td>{{ $item->nama_mitra }}</td>
                        <td>
                            @if($item->status == 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                            @else
                            <span class="badge bg-secondary">
                                {{ $item->status }}
                            </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('mitra.edit', $item->id_mitra) }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>


                            <form action="{{ route('mitra.destroy', $item->id_mitra) }}"
                                method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus data mitra ini?')">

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
                        <td colspan="5" class="text-center text-muted">
                            Belum ada data mitra.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="text-muted">
            Total data: {{ $mitra->count() }} mitra
        </div>

    </div>
</div>

@endsection