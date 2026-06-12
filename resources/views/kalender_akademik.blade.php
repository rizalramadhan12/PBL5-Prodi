@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Kalender Akademik</h2>
    @if($items->isEmpty())
        <div class="text-center text-muted py-5"><p>Data kalender akademik belum tersedia.</p></div>
    @else
        @foreach($tahunList as $tahun)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tahun Akademik {{ $tahun }}</h5>
            </div>
            <div class="card-body" >
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kegiatan</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items[$tahun] as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="text-start">{{ $row->kegiatan }}</td>
                                <td>{{ $row->tanggal_mulai->format('d/m/Y') }}</td>
                                <td>{{ $row->tanggal_selesai ? $row->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                                <td>{{ $row->keterangan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endforeach
    @endif
</div>
@endsection
