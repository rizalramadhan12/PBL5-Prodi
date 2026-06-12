@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Fasilitas</h2>
    @if($items->isEmpty())
        <div class="text-center text-muted py-5"><p>Data fasilitas belum tersedia.</p></div>
    @else
    <div class="row">
        @foreach($items as $item)
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
                @if($item->image)
                    <img src="{{ Storage::url($item->image) }}" class="card-img-top" alt="{{ $item->nama }}"
                        style="height:260px; object-fit:cover; object-position:center top;">
                @else
                    <div style="height:260px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-building" style="font-size:4rem;color:#adb5bd;"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="card-title fw-semibold">{{ $item->nama }}</h6>
                    @if($item->deskripsi)
                        <p class="card-text text-muted small">{{ $item->deskripsi }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection