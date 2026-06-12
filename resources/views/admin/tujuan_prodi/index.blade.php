@extends('layouts.dashboard')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<h5 class="mb-4">Kelola Tujuan & Sasaran Strategi Prodi</h5>

<div class="row g-4">

  {{-- ── TUJUAN ── --}}
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Tujuan Prodi</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTujuan">
          <i class="bi bi-plus-lg me-1"></i>Tambah
        </button>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>#</th><th>Isi</th><th style="width:100px;">Aksi</th></tr>
          </thead>
          <tbody>
            @forelse($tujuans as $i => $item)
            <tr>
              <td>{{ $i+1 }}</td>
              <td>{{ $item->isi }}</td>
              <td>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                  data-bs-target="#modalEditTujuan{{ $item->id }}"><i class="bi bi-pencil"></i></button>
                <form action="{{ route('admin.tujuan-prodi.tujuan.destroy', $item) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            <div class="modal fade" id="modalEditTujuan{{ $item->id }}" tabindex="-1">
              <div class="modal-dialog"><div class="modal-content">
                <div class="modal-header"><h6 class="modal-title">Edit Tujuan</h6>
                  <button class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('admin.tujuan-prodi.tujuan.update', $item) }}" method="POST">
                  @csrf @method('PUT')
                  <div class="modal-body">
                    <textarea name="isi" class="form-control" rows="3" required>{{ $item->isi }}</textarea>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Simpan</button>
                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                  </div>
                </form>
              </div></div>
            </div>
            @empty
            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- ── SASARAN & STRATEGI ── --}}
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Sasaran & Strategi Prodi</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSasaranStrategi">
          <i class="bi bi-plus-lg me-1"></i>Tambah
        </button>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>#</th><th>Isi</th><th style="width:100px;">Aksi</th></tr>
          </thead>
          <tbody>
            @forelse($sasaranStrategis as $i => $item)
            <tr>
              <td>{{ $i+1 }}</td>
              <td>{{ $item->isi }}</td>
              <td>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                  data-bs-target="#modalEditSS{{ $item->id }}"><i class="bi bi-pencil"></i></button>
                <form action="{{ route('admin.tujuan-prodi.sasaran-strategi.destroy', $item) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            <div class="modal fade" id="modalEditSS{{ $item->id }}" tabindex="-1">
              <div class="modal-dialog"><div class="modal-content">
                <div class="modal-header"><h6 class="modal-title">Edit Sasaran & Strategi</h6>
                  <button class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('admin.tujuan-prodi.sasaran-strategi.update', $item) }}" method="POST">
                  @csrf @method('PUT')
                  <div class="modal-body">
                    <textarea name="isi" class="form-control" rows="3" required>{{ $item->isi }}</textarea>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Simpan</button>
                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                  </div>
                </form>
              </div></div>
            </div>
            @empty
            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

{{-- Modal Tambah Tujuan --}}
<div class="modal fade" id="modalTambahTujuan" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title">Tambah Tujuan</h6>
      <button class="btn-close" data-bs-dismiss="modal"></button></div>
    <form action="{{ route('admin.tujuan-prodi.tujuan.store') }}" method="POST">
      @csrf
      <div class="modal-body">
        <textarea name="isi" class="form-control" rows="3" placeholder="Isi tujuan..." required></textarea>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary btn-sm">Simpan</button>
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div></div>
</div>

{{-- Modal Tambah Sasaran & Strategi --}}
<div class="modal fade" id="modalTambahSasaranStrategi" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title">Tambah Sasaran & Strategi</h6>
      <button class="btn-close" data-bs-dismiss="modal"></button></div>
    <form action="{{ route('admin.tujuan-prodi.sasaran-strategi.store') }}" method="POST">
      @csrf
      <div class="modal-body">
        <textarea name="isi" class="form-control" rows="3" placeholder="Isi sasaran & strategi..." required></textarea>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary btn-sm">Simpan</button>
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div></div>
</div>

@endsection