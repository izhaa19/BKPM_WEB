@extends('frontend/layouts.template')

@section('content')

  <section id="hero" class="hero section light-background">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center text-center text-md-start" data-aos="fade-up">
          
          {{-- INTEGRASI TUGAS LAMA --}}
          <h2>Selamat Datang, <span style="color: #49b5e7;">{{ $nama }}</span></h2>
          <p>Daftar Mata Pelajaran yang sedang diikuti:</p>
          <ul>
            @foreach($pelajaran as $p)
                <li>{{ $p }}</li>
            @endforeach
          </ul>

          <div class="d-flex mt-4 justify-content-center justify-content-md-start">
            <a href="#about" class="cta-btn">Get Started</a>
          </div>
        </div>
        <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
          <img src="{{ asset('frontend/assets/img/hero-img.png') }}" class="img-fluid animated" alt="">
        </div>
      </div>
    </div>
  </section>

  <section id="about" class="about section">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-6 position-relative" data-aos="fade-up" data-aos-delay="100">
          <img src="{{ asset('frontend/assets/img/about.jpg') }}" class="img-fluid" alt="">
          <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox pulsating-play-btn"></a>
        </div>
        <div class="col-lg-6 ps-lg-4 content d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
          <h3>About Us</h3>
          <p>
            Dolor iure expedita id fuga asperiores qui sunt consequatur minima. Quidem voluptas deleniti. Sit quia molestiae quia quas qui magnam itaque veritatis dolores.
          </p>
          <ul>
            <li>
              <i class="bi bi-diagram-3"></i>
              <div>
                <h5>Ullamco laboris nisi ut aliquip consequat</h5>
                <p>Magni facilis facilis repellendus cum excepturi quaerat praesentium</p>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

@endsection