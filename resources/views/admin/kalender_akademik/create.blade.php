@extends('layouts.dashboard')
@section('content')
<div class="row"><div class="col-md-8"><div class="card">
   <div class="card-header bg-dark text-white"><h3 class="mb-0 text-white">Tambah Kalender Akademik</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.kalender-akademik.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">Tahun Akademik <span class="text-danger">*</span></label>
                <input type="text" name="tahun_akademik"  class="form-control @error('tahun_akademik') is-invalid @enderror" value="{{ old('tahun_akademik') }}">
                @error('tahun_akademik')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Kegiatan <span class="text-danger">*</span></label>
                <input type="text" name="kegiatan" class="form-control @error('kegiatan') is-invalid @enderror" value="{{ old('kegiatan') }}">
                @error('kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai') }}">
                @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ old('tanggal_selesai') }}">
                @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Keterangan</label>
                <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" value="{{ old('keterangan') }}">
                @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Urutan</label>
                <input type="number" name="urutan" min="0" class="form-control @error('urutan') is-invalid @enderror" value="{{ old('urutan', 0) }}">
                @error('urutan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.kalender-akademik.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div></div></div>
@endsection