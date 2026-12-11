
@extends('layouts.app')

@section('title', 'Tambah Aset')
@section('heading', 'Tambah Aset Baru')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-1">Form Tambah Aset</h5>

    <p class="text-muted mb-4">
        Masukkan informasi perangkat IT yang akan didaftarkan.
    </p>

    @if($categories->isEmpty())
        <div class="alert alert-warning">
            Belum ada kategori aset. Tambahkan kategori terlebih dahulu
            sebelum mendaftarkan aset.
        </div>
    @else
        @include('assets._form', [
            'isEdit' => false
        ])
    @endif

</div>

@endsection
