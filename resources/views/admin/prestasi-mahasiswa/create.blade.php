@extends('layouts.dashboard')
@section('content')
<div class="card">
    <div class="card-header"><h4>Tambah Prestasi Mahasiswa</h4></div>
    <div class="card-body">
        <form action="{{ route('admin.prestasi-mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama_mahasiswa" class="form-control" value="{{ old('nama_mahasiswa') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Judul Prestasi</label>
                <input type="text" name="judul_prestasi" class="form-control" value="{{ old('judul_prestasi') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Tingkat</label>
                <select name="tingkat" class="form-select">
                    <option value="">-- Pilih --</option>
                    <option value="Regional" {{ old('tingkat') == 'Regional' ? 'selected' : '' }}>Regional</option>
                    <option value="Nasional" {{ old('tingkat') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                    <option value="Internasional" {{ old('tingkat') == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Penghargaan</label>
                <input type="text" name="penghargaan" class="form-control" value="{{ old('penghargaan') }}" placeholder="Juara 1, Medali Emas, dll">
            </div>
            <div class="mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" min="2000" max="2100">
            </div>
            <div class="mb-3">
                <label class="form-label">Penyelenggara</label>
                <input type="text" name="penyelenggara" class="form-control" value="{{ old('penyelenggara') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" name="image" class="form-control">
            </div>
            <a href="{{ route('admin.prestasi-mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection