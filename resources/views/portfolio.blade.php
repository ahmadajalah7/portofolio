@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
<section class="portfolio-section text-white d-flex align-items-center justify-content-center">
    <div class="container text-center">
        <h2 class="fw-bold display-5 mb-5" data-aos="fade-down">Project Saya</h2>

        <div class="row justify-content-center">

            <!-- PROJECT 1 -->
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="project-modern hover-tilt">
                    <div class="project-image">
                        <img src="{{ asset('images/pt.jpeg') }}" alt="Project Pengiriman Barang">
                    </div>

                    <div class="project-content">
                        <h4 class="project-title">Aplikasi Pengiriman Barang</h4>
                        <p class="project-desc">
                            Sistem pengiriman barang dengan fitur dashboard admin, driver, pelanggan, dan tracking resi.
                        </p>

                        <a href="https://github.com/ahmadajalah7/Jasa-pengiriman-barang"
                           class="btn btn-light btn-sm mt-2"
                           target="_blank">Lihat Project</a>
                    </div>
                </div>
            </div>

            <!-- PROJECT 2 -->
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="project-modern hover-tilt">
                    <div class="project-image">
                        <img src="{{ asset('images/app_desa.jpg') }}" alt="Project Desa">
                    </div>

                    <div class="project-content">
                        <h4 class="project-title">Aplikasi Layanan Desa</h4>
                        <p class="project-desc">
                            Aplikasi pelayanan desa berbasis web yang menyediakan fitur pendataan warga,
                            surat menyurat digital, dan manajemen administrasi desa.
                        </p>

                        <a href="https://github.com/ahmadajalah7/app_desa"
                        class="btn btn-light btn-sm mt-2"
                        target="_blank">
                        Lihat Project
                        </a>
                    </div>
                </div>
            </div>


            <!-- PROJECT 3 -->
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="project-modern hover-tilt">
                    <div class="project-image">
                        <img src="{{ asset('images/pt.jpeg') }}" alt="Project 3">
                    </div>

                    <div class="project-content">
                        <h4 class="project-title">Project 3</h4>
                        <p class="project-desc">
                            Deskripsi singkat project ketiga yang akan kamu tampilkan di portfolio.
                        </p>

                        <a href="#" class="btn btn-light btn-sm mt-2">Lihat Detail</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* ==========================
   BACKGROUND SECTION
========================== */
.portfolio-section {
    background-image: url("{{ asset('images/bg.jpg') }}");
    background-size: cover;
    background-position: center;
    min-height: 100vh;
    padding: 100px 0;
    position: relative;
}

.portfolio-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(2px);
    z-index: 1;
}

.portfolio-section .container {
    position: relative;
    z-index: 2;
}

/* ==========================
   MODERN CARD GLASSMORPHISM
========================== */
.project-modern {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 18px;
    overflow: hidden;
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    transition: all 0.35s ease;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}

.project-modern:hover {
    transform: translateY(-12px);
    border-color: rgba(255, 255, 255, 0.35);
    background: rgba(255, 255, 255, 0.2);
}

/* IMAGE */
.project-image img {
    width: 100%;
    height: 230px;
    object-fit: cover;
}

/* CONTENT */
.project-content {
    padding: 22px;
    color: #fff;
}

/* Title */
.project-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #6bd6ff;
    margin-bottom: 10px;
}

/* Desc */
.project-desc {
    font-size: 0.96rem;
    opacity: 0.85;
}

/* Button */
.project-modern a.btn {
    font-weight: 600;
    padding: 6px 20px;
    border-radius: 50px;
    transition: 0.3s ease;
}

.project-modern a.btn:hover {
    background: #6bd6ff;
    color: #000;
}

/* ==========================
   EXTRA: HOVER TILT EFFECT
========================== */
.hover-tilt {
    transition: transform 0.4s ease;
}
.hover-tilt:hover {
    transform: translateY(-10px) rotate3d(1, 1, 0, 6deg) scale(1.03);
}
</style>


{{-- AOS Animation --}}
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1100,
    once: true,
    easing: 'ease-out-cubic'
});
</script>
@endsection
s