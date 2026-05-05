@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.mapel.index') }}">Mata Pelajaran</a>
</li>
<li class="breadcrumb-item active">
    {{ $mapel->nama_mapel }}
</li>
@endsection

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold">{{ $mapel->nama_mapel }}</h5>
        <p class="text-muted">Kelas {{ $mapel->kelas }}</p>

        <a href="#" class="btn btn-primary">
            + Tambah Ulangan
        </a>
    </div>
</div>

@endsection
