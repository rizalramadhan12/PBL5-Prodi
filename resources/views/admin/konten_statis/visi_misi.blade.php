@extends('layouts.dashboard')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Edit Visi, Misi &amp; Tujuan Prodi</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.konten.visi-misi.update') }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-bold fs-6">
                            <i class="bi bi-eye-fill text-success me-1"></i> VISI <span class="text-danger">*</span>
                        </label>
                        <textarea name="visi" class="form-control" rows="4" required>{{ old('visi', $visi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold fs-6">
                            <i class="bi bi-bullseye text-warning me-1"></i> MISI <span class="text-danger">*</span>
                        </label>
                        <textarea name="misi" class="form-control" rows="5" required>{{ old('misi', $misi) }}</textarea>
                    </div>

                

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3 border-0 bg-light">
            <div class="card-body py-2 px-3">
                <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Perubahan akan langsung terlihat di halaman publik <strong>Visi &amp; Misi</strong>.</small>
            </div>
        </div>
    </div>
</div>
@endsection
