@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.mapel.index') }}">Mata Pelajaran</a>
</li>
<li class="breadcrumb-item active text-primary fw-semibold">
    Tambah Mapel
</li>
@endsection

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-header">
        <h5 class="fw-bold mb-0">Tambah Mata Pelajaran</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.mapel.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Mapel</label>
                    <input type="text" name="nama_mapel" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <button class="btn btn-primary">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
