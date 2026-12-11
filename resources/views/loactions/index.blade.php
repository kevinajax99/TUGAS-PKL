@extends('layouts.app')

@section('title', 'Data Lokasi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Lokasi</h3>
        <p class="text-muted mb-0">
            Kelola lokasi penyimpanan perangkat IT perusahaan.
        </p>
    </div>

    <a href="{{ route('locations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="content-card">

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Gedung</th>
                    <th>Lantai</th>
                    <th>Jumlah Aset</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($locations as $location)
                    <tr>
                        <td>
                            {{ $locations->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $location->name }}
                        </td>

                        <td>{{ $location->building ?? '-' }}</td>

                        <td>{{ $location->floor ?? '-' }}</td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $location->assets_count }} Aset
                            </span>
                        </td>

                        <td>{{ $location->description ?? '-' }}</td>

                        <td class="text-center">
                            <a href="{{ route('locations.edit', $location->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('locations.destroy', $location->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Belum ada data lokasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{ $locations->links('pagination::bootstrap-5') }}

</div>

@endsection
