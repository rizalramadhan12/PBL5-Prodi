@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Informasi Beasiswa</h2>

    @if($aktif->isNotEmpty())
    <h4 class="mb-3 text-success">Beasiswa Aktif / Sedang Dibuka</h4>
    <div class="row mb-5">
        @foreach($aktif as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-success">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">{{ $item->nama_beasiswa }}</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Penyelenggara:</strong> {{ $item->penyelenggara }}</p>
                    @if($item->batas_pendaftaran)
                    <p class="mb-2"><strong>Batas Daftar:</strong>
                        <span class="text-danger">{{ $item->batas_pendaftaran->format('d F Y') }}</span>
                    </p>
                    @endif
                    @if($item->deskripsi)
                        <p class="card-text small" style="text-align:justify;">{{ $item->deskripsi }}</p>
                    @endif
                    @if($item->persyaratan)
                        <p class="mb-1"><strong>Persyaratan:</strong></p>
                        <ol class="small text-muted ps-3">
                            @foreach(explode('.', $item->persyaratan) as $syarat)
                                @if(trim($syarat))
                                <li>{{ trim($syarat) }}</li>
                                @endif
                            @endforeach
                        </ol>
                    @endif
                    @if($item->link_pendaftaran)
                        <a href="{{ $item->link_pendaftaran }}" target="_blank" class="btn btn-success btn-sm mt-2">
                            Daftar Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if($nonAktif->isNotEmpty())
    <h4 class="mb-3 text-black">Beasiswa Lainnya</h4>
    <div class="row">
        @foreach($nonAktif as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0 text-white">{{ $item->nama_beasiswa }}</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Penyelenggara:</strong> {{ $item->penyelenggara }}</p>
                    @if($item->deskripsi)
                        <p class="card-text small" style="text-align:justify;">{{ $item->deskripsi }}</p>
                    @endif
                    @if($item->persyaratan)
                        <ol class="small text-muted ps-3">
                            @foreach(explode('.', $item->persyaratan) as $syarat)
                                @if(trim($syarat))
                                <li>{{ trim($syarat) }}</li>
                                @endif
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if($aktif->isEmpty() && $nonAktif->isEmpty())
    <div class="text-center text-muted py-5"><p>Data beasiswa belum tersedia.</p></div>
    @endif
</div>
@endsection