@extends('layouts.dashboard')
@section('content')
<div class="row"><div class="col-md-8"><div class="card">
    <div class="card-header"><h3 class="mb-0">Tambah Akreditasi</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.akreditasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Nama Lembaga <span class="text-danger">*</span></label>
                <input type="text" name="nama_lembaga" class="form-control @error('nama_lembaga') is-invalid @enderror" value="{{ old('nama_lembaga') }}">
                @error('nama_lembaga')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Nilai/Peringkat <span class="text-danger">*</span></label>
                <input type="text" name="nilai" class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai') }}">
                @error('nilai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun') }}">
                @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Berlaku Sampai </label>
                <input type="date" name="berlaku_sampai" class="form-control @error('berlaku_sampai') is-invalid @enderror" value="{{ old('berlaku_sampai') }}">
                @error('berlaku_sampai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Sertifikat (PDF/Gambar)</label>
                <input type="file" name="sertifikat" class="form-control @error('sertifikat') is-invalid @enderror" accept=".pdf,image/*">
                @error('sertifikat')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.akreditasi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div></div></div>
@endsection