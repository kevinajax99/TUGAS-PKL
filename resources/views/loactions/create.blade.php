
@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Tambah Lokasi</h2>
            <p class="text-muted">Tambahkan lokasi penyimpanan aset baru.</p>
        </div>

        <a href="{{ route('locations.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('locations.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lokasi</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Ruang Server"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="building" class="form-label">Gedung</label>
                    <input
                        type="text"
                        name="building"
                        id="building"
                        class="form-control @error('building') is-invalid @enderror"
                        value="{{ old('building') }}"
                        placeholder="Contoh: Gedung A"
                    >
                    @error('building')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="floor" class="form-label">Lantai</label>
                    <input
                        type="text"
                        name="floor"
                        id="floor"
                        class="form-control @error('floor') is-invalid @enderror"
                        value="{{ old('floor') }}"
                        placeholder="Contoh: Lantai 2"
                    >
                    @error('floor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea
                        name="description"
                        id="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="Keterangan lokasi (opsional)"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Lokasi
                </button>

                <a href="{{ route('locations.index') }}" class="btn btn-light">
                    Batal
                </a>
            </form>

        </div>
    </div>

</div>
@endsection

s