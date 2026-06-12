@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Akreditasi Program Studi</h2>
    @if($items->isEmpty())
        <div class="text-center text-muted py-5"><p>Data akreditasi belum tersedia.</p></div>
    @else
    <div class="row justify-content-center">
        @foreach($items as $item)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">{{ $item->nama_lembaga }}</h5>
                    <p class="mb-2">
                        <strong>Nilai/Peringkat:</strong>
                        <span class="badge bg-success fs-6">{{ $item->nilai }}</span>
                    </p>
                    <p class="mb-2"><strong>Tahun:</strong> {{ $item->tahun }}</p>
                    @if($item->berlaku_sampai)
                    <p class="mb-3"><strong>Berlaku Sampai:</strong> {{ $item->berlaku_sampai->format('d F Y') }}</p>
                    @endif
                    @if($item->sertifikat)
                    <a href="{{ Storage::url($item->sertifikat) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-file-earmark-text"></i> Lihat Sertifikat
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
