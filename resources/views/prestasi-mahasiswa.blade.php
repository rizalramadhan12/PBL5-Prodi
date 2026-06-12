@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Prestasi Mahasiswa</h2>
    @if($data->isEmpty())
        <div class="text-center text-muted py-5"><p>Data prestasi mahasiswa belum tersedia.</p></div>
    @else
        <div class="row g-4">
            @foreach($data as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" class="card-img-top" style="height:200px;object-fit:cover;" alt="{{ $item->judul_prestasi }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:200px;">
                            <i class="bi bi-trophy fs-1"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->judul_prestasi }}</h5>
                        <p class="card-text mb-1"><strong>Mahasiswa:</strong> {{ $item->nama_mahasiswa }}</p>
                        <p class="card-text mb-1"><strong>Penghargaan:</strong> {{ $item->penghargaan }}</p>
                        @if($item->penyelenggara)
                            <p class="card-text mb-1"><strong>Penyelenggara:</strong> {{ $item->penyelenggara }}</p>
                        @endif
                        <div class="mt-2 d-flex gap-2 flex-wrap">
                            <span class="badge bg-success">{{ $item->tingkat }}</span>
                            <span class="badge bg-secondary">{{ $item->tahun }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection