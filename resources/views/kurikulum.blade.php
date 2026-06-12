@extends('layouts.landing.index')
@php($hideSidebar = true)
@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5">Kurikulum Program Studi</h2>
    @if($items->isEmpty())
        <div class="text-center text-muted py-5"><p>Data kurikulum belum tersedia.</p></div>
    @else
        @foreach($items as $semester => $mks)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
           <h5 class="mb-0 text-white">Semester {{ $semester }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode MK</th>
                                <th class="text-start">Nama Mata Kuliah</th>
                                <th>SKS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mks as $i => $mk)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><code>{{ $mk->kode_mk }}</code></td>
                                <td class="text-start">{{ $mk->nama_mk }}</td>
                                <td><span class="badge bg-info text-dark">{{ $mk->sks }} SKS</span></td>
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