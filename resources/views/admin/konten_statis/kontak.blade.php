@extends('layouts.dashboard')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Edit Informasi Kontak &amp; Lokasi</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.konten.kontak.update') }}" method="POST">
                    @csrf @method('PUT')

                    @if($errors->any())
                        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $data['alamat']) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="bi bi-telephone-fill text-success me-1"></i> Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $data['telepon']) }}" placeholder="cth: (0541) 260421" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="bi bi-envelope-fill text-primary me-1"></i> Email <span class="text-danger">*</span></label>
                        <input type="text" name="email" class="form-control" value="{{ old('email', $data['email']) }}" placeholder="cth: admin@politani.ac.id" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="bi bi-clock-fill text-warning me-1"></i> Jam Operasional <span class="text-danger">*</span></label>
                        <input type="text" name="jam_operasional" class="form-control" value="{{ old('jam_operasional', $data['jam_operasional']) }}" placeholder="cth: Senin – Jumat: 08.00 – 16.00 WITA" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3 border-0 bg-light">
            <div class="card-body py-2 px-3">
                <small class="text-muted"><i class="bi bi-info-circle me-1"></i> Data ini akan tampil di bagian <strong>Lokasi Kami</strong> pada halaman utama.</small>
            </div>
        </div>
    </div>
</div>
@endsection
