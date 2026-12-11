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

    <a href="{{ route('categories.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Kategori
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
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="content-card">

    <div class="row mb-4">
        <div class="col-md-6">
            <h5 class="fw-bold">Daftar Kategori</h5>
            <small class="text-muted">
                Total {{ $categories->total() }} kategori
            </small>
        </div>

        <div class="col-md-6">
            <form action="{{ route('categories.index') }}"
                  method="GET"
                  class="d-flex gap-2">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari kategori..."
                       value="{{ request('search') }}">

                <button class="btn btn-outline-primary">
                    <i class="bi bi-search"></i>
                </button>

                @if(request('search'))
                    <a href="{{ route('categories.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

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

                @forelse($categories as $category)
                    <tr>
                        <td>
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $category->name }}
                        </td>

                        <td>
                            {{ $category->description ?: '-' }}
                        </td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $category->assets_count }} Aset
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">
                                Belum ada data kategori.
                            </p>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
