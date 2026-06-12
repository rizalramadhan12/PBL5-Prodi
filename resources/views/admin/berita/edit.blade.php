@extends('layouts.dashboard')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Ubah Berita</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="image" name="image">
                            @if($berita->image)
                                <div class="mt-2">
                                    <label class="form-label">Path Gambar Saat Ini:</label>
                                    <input type="text" class="form-control" value="{{ Storage::url($berita->image) }}" readonly>
                                </div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $berita->title }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <div id="editor"></div>
                            <input type="hidden" name="description" id="description">
                            <input type="hidden" id="existing-description" value="{{ old('description', $berita->description) }}">
                        </div>
                        <div class="mb-3">
                            <label for="date">Tanggal</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $berita->date) }}">
                        </div>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Batal</a>
                        <button type="button" class="btn btn-primary" id="btn-ubah">Ubah</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    const quill = new Quill('#editor', {
        modules: {
            toolbar: [
                [{ header: [1, 2, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }],
            ],
        },
        placeholder: 'Masukkan Deskripsi',
        theme: 'snow',
    });
    const existingContent = document.getElementById('existing-description').value;
    if (existingContent) {
        quill.clipboard.dangerouslyPasteHTML(existingContent);
    }
    document.getElementById('btn-ubah').addEventListener('click', function () {
        document.getElementById('description').value = quill.root.innerHTML;
        this.closest('form').submit();
    });
</script>
@endpush
@endsection