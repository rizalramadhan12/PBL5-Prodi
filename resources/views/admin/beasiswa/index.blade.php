@extends('layouts.dashboard')
@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
<div class="row"><div class="col-md-12"><div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="mb-0">Informasi Beasiswa</h3>
        <a href="{{ route('admin.beasiswa.create') }}" class="btn btn-primary"><i data-feather="plus" style="width:16px;height:16px;"></i> Tambah</a>
    </div>
    <div class="card-body"><div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>No</th><th>Nama Beasiswa</th><th>Penyelenggara</th><th>Batas Daftar</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $item->nama_beasiswa }}</td>
                    <td>{{ $item->penyelenggara }}</td>
                    <td>{{ $item->batas_pendaftaran ? $item->batas_pendaftaran->format('d/m/Y') : '-' }}</td>
                    <td>@if($item->aktif)<span class="badge bg-success">Aktif</span>@else<span class="badge bg-secondary">Tidak Aktif</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.beasiswa.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">Ubah</a>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del-{{ $item->id }}">Hapus</button>
                        <div class="modal fade" id="del-{{ $item->id }}" tabindex="-1"><div class="modal-dialog modal-sm"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Hapus Data</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">Hapus beasiswa <strong>{{ $item->nama_beasiswa }}</strong>?</div>
                            <div class="modal-footer"><button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('admin.beasiswa.delete', $item->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></div>
                        </div></div></div>
                    </td>
                </tr>
                @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>@endforelse
            </tbody>
        </table>
    </div></div>
</div></div></div>
@endsection