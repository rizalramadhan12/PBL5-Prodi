@extends('layouts.dashboard')
@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
<div class="row"><div class="col-md-12"><div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="mb-0">Kalender Akademik</h3>
        <a href="{{ route('admin.kalender-akademik.create') }}" class="btn btn-primary"><i data-feather="plus" style="width:16px;height:16px;"></i> Tambah</a>
    </div>
    <div class="card-body"><div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>No</th><th>Tahun Akademik</th><th>Kegiatan</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Keterangan</th><th>Urutan</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-primary">{{ $item->tahun_akademik }}</span></td>
                    <td class="fw-semibold">{{ $item->kegiatan }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
                    <td>{{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') : '-' }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>{{ $item->urutan }}</td>
                    <td>
                        <a href="{{ route('admin.kalender-akademik.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">Ubah</a>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del-{{ $item->id }}">Hapus</button>
                        <div class="modal fade" id="del-{{ $item->id }}" tabindex="-1"><div class="modal-dialog modal-sm"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Hapus Data</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">Hapus <strong>{{ $item->kegiatan }}</strong>?</div>
                            <div class="modal-footer"><button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('admin.kalender-akademik.delete', $item->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></div>
                        </div></div></div>
                    </td>
                </tr>
                @empty<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data.</td></tr>@endforelse
            </tbody>
        </table>
    </div></div>
</div></div></div>
@endsection