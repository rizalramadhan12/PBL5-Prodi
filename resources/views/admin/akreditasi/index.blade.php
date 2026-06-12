@extends('layouts.dashboard')
@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
<div class="row"><div class="col-md-12"><div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="mb-0">Akreditasi</h3>
        <a href="{{ route('admin.akreditasi.create') }}" class="btn btn-primary"><i data-feather="plus" style="width:16px;height:16px;"></i> Tambah</a>
    </div>
    <div class="card-body"><div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>No</th><th>Lembaga</th><th>Nilai</th><th>Tahun</th><th>Berlaku Sampai</th><th>Sertifikat</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $item->nama_lembaga }}</td>
                    <td><span class="badge bg-success fs-6">{{ $item->nilai }}</span></td>
                    <td>{{ $item->tahun }}</td>
                    <td>{{ $item->berlaku_sampai ? $item->berlaku_sampai->format('d/m/Y') : '-' }}</td>
                    <td>@if($item->sertifikat)<a href="{{ Storage::url($item->sertifikat) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat</a>@else<span class="text-muted">-</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.akreditasi.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">Ubah</a>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del-{{ $item->id }}">Hapus</button>
                        <div class="modal fade" id="del-{{ $item->id }}" tabindex="-1"><div class="modal-dialog modal-sm"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Hapus Data</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">Hapus akreditasi <strong>{{ $item->nama_lembaga }}</strong>?</div>
                            <div class="modal-footer"><button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('admin.akreditasi.delete', $item->id) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></div>
                        </div></div></div>
                    </td>
                </tr>
                @empty<tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>@endforelse
            </tbody>
        </table>
    </div></div>
</div></div></div>
@endsection