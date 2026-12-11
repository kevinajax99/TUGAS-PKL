
@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Edit Kategori Aset</h3>
    <p class="text-muted">
        Perbarui informasi kategori perangkat IT.
    </p>
</div>

<div class="content-card">

    <form action="{{ route('categories.update', $category->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Kategori <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $category->name) }}"
                   required>

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Deskripsi
            </label>

            <textarea name="description"
                      class="form-control @error('description') is-invalid @enderror"
                      rows="4">{{ old('description', $category->description) }}</textarea>

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Update
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
