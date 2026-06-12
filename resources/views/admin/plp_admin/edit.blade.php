@extends('layouts.dashboard')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <a href="{{ route('admin.plp-admin.index') }}" class="btn btn-sm btn-outline-secondary"><i data-feather="arrow-left" style="width:14px;height:14px;"></i></a>
                <h5 class="mb-0">Edit PLP / Admin</h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form action="{{ route('admin.plp-admin.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIP</label>
                        <input type="text" name="nip" class="form-control" value="{{ old('nip', $item->nip) }}" placeholder="cth: 198001012005011001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="plp" {{ old('kategori', $item->kategori) === 'plp' ? 'selected' : '' }}>PLP (Pranata Laboratorium Pendidikan)</option>
                            <option value="admin" {{ old('kategori', $item->kategori) === 'admin' ? 'selected' : '' }}>Admin / Tenaga Kependidikan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto</label>
                        @if($item->image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($item->image) }}" alt="Foto" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid #dee2e6;">
                                <div class="form-text">Foto saat ini. Upload baru untuk mengganti.</div>
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $item->urutan) }}" min="0">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('admin.plp-admin.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection