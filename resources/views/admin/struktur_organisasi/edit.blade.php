@extends('layouts.dashboard')
@section('content')
<div class="row"><div class="col-md-8"><div class="card">
    <div class="card-header"><h3 class="mb-0">Edit Struktur Organisasi</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.struktur-organisasi.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $item->nama) }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $item->jabatan) }}">
                @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Foto</label>
                @if($item->image)<div class="mb-2"><img src="{{ Storage::url($item->image) }}" height="80" style="border-radius:6px;"><small class="text-muted d-block mt-1">Foto saat ini. Upload baru untuk mengganti.</small></div>@endif
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Urutan </label>
                <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror" value="{{ old('urutan', isset($item) ? $item->urutan : 0) }}">
                @error('urutan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.struktur-organisasi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div></div></div>
@endsection