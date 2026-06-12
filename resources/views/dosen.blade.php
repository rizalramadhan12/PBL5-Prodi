@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Dosen</h2>
    <div class="row">
        @forelse($dosens as $dosen)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 shadow-sm">
                @if($dosen->image)
                    <div style="background:#f8f9fa;height:280px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <img src="{{ Storage::url($dosen->image) }}" alt="{{ $dosen->nama }}" style="max-height:280px;max-width:100%;object-fit:contain;">
                    </div>
                @else
                    <div style="height:280px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size:4rem;color:#adb5bd;"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="card-title mb-1">{{ $dosen->nama }}</h6>
                    @if($dosen->nip)
                        <span class="badge bg-success-subtle text-success small">NIP: {{ $dosen->nip }}</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">
            <p>Data dosen belum tersedia.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection