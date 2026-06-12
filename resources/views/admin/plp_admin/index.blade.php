@extends('layouts.dashboard')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="mb-0">Data PLP &amp; Admin</h3>
                <a href="{{ route('admin.plp-admin.create') }}" class="btn btn-primary">
                    <i data-feather="plus" style="width:16px;height:16px;"></i> Tambah
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Kategori</th>
                                <th>Urutan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($item->image)
                                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->nama }}" width="50" height="50" style="object-fit:cover;border-radius:6px;">
                                    @else
                                        <div style="width:50px;height:50px;background:#e9ecef;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                                            <i data-feather="user" style="width:20px;height:20px;color:#adb5bd;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->nama }}</td>
                                <td>{{ $item->nip ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $item->kategori === 'plp' ? 'bg-success' : 'bg-info' }}">
                                        {{ strtoupper($item->kategori) }}
                                    </span>
                                </td>
                                <td>{{ $item->urutan }}</td>
                                <td>
                                    <a href="{{ route('admin.plp-admin.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">Ubah</a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#del-{{ $item->id }}">Hapus</button>

                                    <div class="modal fade" id="del-{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-sm">
                                            <div class="modal-content">
                                                <div class="modal-header"><h5 class="modal-title">Hapus Data</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">Hapus data <strong>{{ $item->nama }}</strong>?</div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                    <form action="{{ route('admin.plp-admin.delete', $item->id) }}" method="POST" class="d-inline">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection