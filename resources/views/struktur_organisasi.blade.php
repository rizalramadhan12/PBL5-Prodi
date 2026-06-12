@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Struktur Organisasi</h2>
    @if($items->isEmpty())
        <div class="text-center text-muted py-5"><p>Data struktur organisasi belum tersedia.</p></div>
    @else
    <div class="row justify-content-center">
        @foreach($items as $item)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                @if($item->image)
                    <img src="{{ Storage::url($item->image) }}" class="card-img-top" alt="{{ $item->nama }}" style="height:200px;object-fit:cover;">
                @else
                    <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:3.5rem;color:#adb5bd;"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="card-title mb-1">{{ $item->nama }}</h6>
                    <p class="text-muted small mb-0">{{ $item->jabatan }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
