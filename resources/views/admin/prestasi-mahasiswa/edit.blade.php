@extends('layouts.dashboard')
@section('content')
<div class="card">
    <div class="card-header"><h4>Edit Prestasi Mahasiswa</h4></div>
    <div class="card-body">
        <form action="{{ route('admin.prestasi-mahasiswa.update', $prestasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama_mahasiswa" class="form-control" value="{{ old('nama_mahasiswa', $prestasi->nama_mahasiswa) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Judul Prestasi</label>
                <input type="text" name="judul_prestasi" class="form-control" value="{{ old('judul_prestasi', $prestasi->judul_prestasi) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Tingkat</label>
                <select name="tingkat" class="form-select">
                    <option value="">-- Pilih --</option>
                    <option value="Regional" {{ old('tingkat', $prestasi->tingkat) == 'Regional' ? 'selected' : '' }}>Regional</option>
                    <option value="Nasional" {{ old('tingkat', $prestasi->tingkat) == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                    <option value="Internasional" {{ old('tingkat', $prestasi->tingkat) == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Penghargaan</label>
                <input type="text" name="penghargaan" class="form-control" value="{{ old('penghargaan', $prestasi->penghargaan) }}" placeholder="Juara 1, Medali Emas, dll">
            </div>
            <div class="mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $prestasi->tahun) }}" min="2000" max="2100">
            </div>
            <div class="mb-3">
                <label class="form-label">Penyelenggara</label>
                <input type="text" name="penyelenggara" class="form-control" value="{{ old('penyelenggara', $prestasi->penyelenggara) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar</label>
                @if($prestasi->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $prestasi->image) }}" height="80" class="rounded">
                    </div>
                @endif
                <input type="file" name="image" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>
            <a href="{{ route('admin.prestasi-mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection