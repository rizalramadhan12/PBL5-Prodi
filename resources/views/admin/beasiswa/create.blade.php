@extends('layouts.dashboard')
@section('content')
<div class="row"><div class="col-md-8"><div class="card">
    <div class="card-header bg-dark text-white"><h3 class="mb-0 text-white">Tambah Beasiswa</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.beasiswa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Nama Beasiswa <span class="text-danger">*</span></label>
                <input type="text" name="nama_beasiswa" class="form-control @error('nama_beasiswa') is-invalid @enderror" value="{{ old('nama_beasiswa') }}">
                @error('nama_beasiswa')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Penyelenggara <span class="text-danger">*</span></label>
                <input type="text" name="penyelenggara" class="form-control @error('penyelenggara') is-invalid @enderror" value="{{ old('penyelenggara') }}">
                @error('penyelenggara')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Deskripsi </label>
                <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Persyaratan </label>
                <textarea name="persyaratan" rows="4" class="form-control @error('persyaratan') is-invalid @enderror">{{ old('persyaratan') }}</textarea>
                @error('persyaratan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Batas Pendaftaran </label>
                <input type="date" name="batas_pendaftaran" class="form-control @error('batas_pendaftaran') is-invalid @enderror" value="{{ old('batas_pendaftaran') }}">
                @error('batas_pendaftaran')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                       <div class="mb-3 form-check">
                <input type="checkbox" name="aktif" id="aktif" class="form-check-input" value="1" {{ old('aktif', 1) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="aktif">Aktif / Sedang Dibuka</label></div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.beasiswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div></div></div>
@endsection