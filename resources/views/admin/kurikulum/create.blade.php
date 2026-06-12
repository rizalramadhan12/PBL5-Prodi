@extends('layouts.dashboard')
@section('content')
<div class="row"><div class="col-md-8"><div class="card">
    <div class="card-header"><h3 class="mb-0">Tambah Mata Kuliah</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.kurikulum.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Kode MK <span class="text-danger">*</span></label>
                <input type="text" name="kode_mk" class="form-control @error('kode_mk') is-invalid @enderror" value="{{ old('kode_mk') }}">
                @error('kode_mk')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Nama Mata Kuliah <span class="text-danger">*</span></label>
                <input type="text" name="nama_mk" class="form-control @error('nama_mk') is-invalid @enderror" value="{{ old('nama_mk') }}">
                @error('nama_mk')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">SKS <span class="text-danger">*</span></label>
                <input type="number" name="sks" min="1" max="6" class="form-control @error('sks') is-invalid @enderror" value="{{ old('sks', 2) }}">
                @error('sks')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                <input type="number" name="semester" min="1" max="8" class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester', 1) }}">
                @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.kurikulum.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div></div></div>
@endsection