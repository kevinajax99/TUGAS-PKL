
@extends('layouts.app')

@section('title', 'Edit Aset')
@section('heading', 'Edit Data Aset')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-1">Edit Aset</h5>

    <p class="text-muted mb-4">
        Kode Aset:
        <strong>{{ $asset->asset_code }}</strong>
    </p>

    @include('assets._form', [
        'isEdit' => true
    ])

</div>

@endsection
