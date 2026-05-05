@extends('layouts.admin')

@section('title','Mulai Ulangan')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>{{ $ulangan->judul }}</h5>
    </div>

    <div class="card-body">
        <p><strong>Mata Pelajaran:</strong> {{ $ulangan->mapel->nama_mapel ?? '-' }}</p>
        <p><strong>Jenis:</strong> {{ strtoupper($ulangan->jenis) }}</p>
        <p><strong>Durasi lama:</strong> {{ $ulangan->durasi }} menit</p>

        <hr>

        <a href="{{ route('siswa.ulangan.mulai', $ulangan->id) }}"
        class="btn btn-success">
        Mulai Ulangan
        </a>
    </div>
</div>
@endsection
