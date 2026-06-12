@extends('layouts.dashboard')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3>Prestasi Mahasiswa</h3>
        <a href="{{ route('admin.prestasi-mahasiswa.create') }}" class="btn btn-primary">Tambah</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Mahasiswa</th>
                        <th>Judul Prestasi</th>
                        <th>Tingkat</th>
                        <th>Penghargaan</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($item->image)
                                <img src="{{ Storage::url($item->image) }}" width="60">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->nama_mahasiswa }}</td>
                        <td>{{ $item->judul_prestasi }}</td>
                        <td>{{ $item->tingkat }}</td>
                        <td>{{ $item->penghargaan }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>
                            <a href="{{ route('admin.prestasi-mahasiswa.edit', $item->id) }}" class="btn btn-warning btn-sm">Ubah</a>
                            <form action="{{ route('admin.prestasi-mahasiswa.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection