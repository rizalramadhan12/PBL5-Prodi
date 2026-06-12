@extends('layouts.landing.index')

@section('content')

<section id="hero" class="hero section">

  <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5500">

    <div class="carousel-item active">
      <img src="{{ asset('assets/img/sampul.png') }}" alt="PRODI THP">
      <div class="carousel-container">
        <h5>Selamat Datang di Program Studi Teknologi Hasil Perkebunan</h5>
        <p>Mencetak tenaga profesional dan inovatif di bidang teknologi hasil perkebunan untuk masa depan industri yang lebih baik.</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="{{ asset('assets/img/rizal2.jpeg') }}" alt="Jurusan Perkebunan">
      <div class="carousel-container">
        <h5>Jurusan <span>Perkebunan</span> Unggulan</h5>
        <p>Kurikulum berbasis industri dengan porsi praktikum 60–70%, mempersiapkan lulusan yang siap kerja dan berdaya saing global.</p>
        <a href="{{ route('kurikulum') }}" class="btn-get-started">Lihat Kurikulum</a>
      </div>
    </div>

    <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
      <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
    </a>
    <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
      <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
    </a>

  </div>

  {{-- TUJUAN PRODI --}}
  <div class="container py-5" data-aos="fade-up" data-aos-delay="100">
    <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;width:100%;margin-bottom:2rem;">
      <h2 class="fw-bold" style="color:#1a6b3a;font-size:2.2rem;">Tujuan Prodi</h2>
      <div style="width:60px;height:4px;background:linear-gradient(90deg,#1a6b3a,#c8a84b);border-radius:2px;"></div>
    </div>
    <div class="row gy-3">
      @forelse($tujuans as $i => $item)
      <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
        <div class="d-flex align-items-start mb-3">
          <span class="me-3 mt-1" style="color:#1a6b3a;font-size:1.1rem;"><i class="bi bi-check-circle-fill"></i></span>
          <span style="color:#3a3a3a;font-size:0.95rem;line-height:1.6;">{{ $item->isi }}</span>
        </div>
      </div>
      @empty
      <div class="col-12 text-center text-muted py-3">Belum ada data tujuan.</div>
      @endforelse
    </div>
  </div>

  {{-- SASARAN & STRATEGI --}}
  <div class="container pb-5" data-aos="fade-up" data-aos-delay="100">
    <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;width:100%;margin-bottom:2rem;">
      <h2 class="fw-bold" style="color:#1a6b3a;font-size:2.2rem;">Sasaran &amp; Strategi</h2>
      <div style="width:60px;height:4px;background:linear-gradient(90deg,#1a6b3a,#c8a84b);border-radius:2px;"></div>
    </div>
    <div class="row gy-3">
      @forelse($sasaranStrategis as $i => $item)
      <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
        <div class="d-flex align-items-start mb-3">
          <span class="me-3 mt-1" style="color:#c8a84b;font-size:1.1rem;"><i class="bi bi-arrow-right-circle-fill"></i></span>
          <span style="color:#3a3a3a;font-size:0.95rem;line-height:1.6;">{{ $item->isi }}</span>
        </div>
      </div>
      @empty
      <div class="col-12 text-center text-muted py-3">Belum ada data sasaran & strategi.</div>
      @endforelse
    </div>
  </div>

</section>

@endsection