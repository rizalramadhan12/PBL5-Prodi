@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">PLP &amp; Admin</h2>

    <h4 class="mb-4">PLP (Pranata Laboratorium Pendidikan)</h4>
    <div class="row mb-5">
        @forelse($plps as $item)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                @if($item->image)
                    <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->nama }}" style="max-height:200px;max-width:100%;object-fit:contain;">
                    </div>
                @else
                    <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:3.5rem;color:#adb5bd;"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="card-title mb-1">{{ $item->nama }}</h6>
                    @if($item->nip)
                        <p class="text-muted small mb-0">NIP: {{ $item->nip }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-muted"><p>Data PLP belum tersedia.</p></div>
        @endforelse
    </div>

    <h4 class="mb-4">Admin</h4>
    <div class="row">
        @forelse($admins as $item)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                @if($item->image)
                    <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->nama }}" style="max-height:200px;max-width:100%;object-fit:contain;">
                    </div>
                @else
                    <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:3.5rem;color:#adb5bd;"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="card-title mb-1">{{ $item->nama }}</h6>
                    @if($item->nip)
                        <p class="text-muted small mb-0">NIP: {{ $item->nip }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-muted"><p>Data Admin belum tersedia.</p></div>
        @endforelse
    </div>
</div>
@endsection