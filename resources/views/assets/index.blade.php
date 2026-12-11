
@extends('layouts.app')

@section('title', 'Kategori Aset')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kategori Aset</h3>
        <p class="text-muted mb-0">
            Kelola kategori perangkat IT perusahaan.
        </p>
    </div>

    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="content-card">

    <form action="{{ route('categories.index') }}"
          method="GET" class="row g-2 mb-4">

        <div class="col-md-6">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama kategori..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-auto">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Aset</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

           
<tbody>
    @forelse($assets as $asset)
        <tr>
            <td>{{ $assets->firstItem() + $loop->index }}</td>

            <td class="fw-semibold text-primary">
                {{ $asset->asset_code }}
            </td>

            <td>
                {{ $asset->name }}
                <br>
                <small class="text-muted">
                    {{ $asset->brand }} {{ $asset->model }}
                </small>
            </td>

            <td>{{ $asset->category->name ?? '-' }}</td>

            <td>{{ $asset->location->name ?? '-' }}</td>

            <td>{{ $asset->assigned_to ?? '-' }}</td>

            <td>
                @php
                    $colors = [
                        'Aktif' => 'success',
                        'Rusak' => 'danger',
                        'Diperbaiki' => 'warning',
                        'Dihapuskan' => 'secondary',
                    ];
                @endphp

                <span class="badge bg-{{ $colors[$asset->status] ?? 'secondary' }}">
                    {{ $asset->status }}
                </span>
            </td>

            <td class="text-center">
                <a href="{{ route('assets.edit', $asset->id) }}"
                   class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                </a>

                <form action="{{ route('assets.destroy', $asset->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Hapus aset ini?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center py-5 text-muted">
                Belum ada data aset.
            </td>
        </tr>
    @endforelse
</tbody>
