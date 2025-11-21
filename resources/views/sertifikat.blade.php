@extends('layouts.app')

@section('title', 'Sertifikat')

@section('content')
<section class="sertifikat-section">
    <div class="overlay"></div>

    <div class="container position-relative text-center text-white z-2" data-aos="fade-up">
        <h2 class="display-5 fw-bold mb-4">Sertifikat & Penghargaan</h2>
        <p class="mb-5 fs-5 text-light">
            Berikut adalah beberapa sertifikat dan penghargaan yang telah saya peroleh selama perjalanan karier saya 💼
        </p>

        <div class="row justify-content-center gy-4">
            <!-- Sertifikat 1 -->
            <div class="col-md-4">
                <div class="card glass-card h-100 shadow-lg border-0">
                      <img src="{{ asset('images/sertifikat/sertifikat1.jpg') }}" class="card-img-top rounded-top" alt="Sertifikat 1">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">Laravel Developer</h5>
                        <p class="card-text text-muted">Diterbitkan oleh Dicoding · 2024</p>
                        <a href="#" class="btn btn-outline-primary btn-sm mt-2">Lihat Detail</a>
                    </div>
                </div>
            </div>

            <!-- Sertifikat 2 -->
            <div class="col-md-4">
                <div class="card glass-card h-100 shadow-lg border-0">
                     <img src="{{ asset('images/sertifikat/sertifikat2.jpg') }}" class="card-img-top rounded-top" alt="Sertifikat 2">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">Frontend Mastery</h5>
                        <p class="card-text text-muted">Diterbitkan oleh Udemy · 2023</p>
                        <a href="#" class="btn btn-outline-primary btn-sm mt-2">Lihat Detail</a>
                    </div>
                </div>
            </div>

            <!-- Sertifikat 3 -->
            <div class="col-md-4">
                <div class="card glass-card h-100 shadow-lg border-0">
                     <img src="{{ asset('images/sertifikat/sertifikat3.jpg') }}"class="card-img-top rounded-top" alt="Sertifikat 3">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">Software Engineering</h5>
                        <p class="card-text text-muted">Diterbitkan oleh Progate · 2022</p>
                        <a href="#" class="btn btn-outline-primary btn-sm mt-2">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .sertifikat-section {
        position: relative;
       background-image: url("{{ asset('images/bg.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 100vh;
        padding: 100px 0;
        overflow: hidden;
    }

    .overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(6px);
        z-index: 1;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        border-radius: 15px;
        color: white;
        transition: 0.4s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
    }

    .card-title {
        color: #0d6efd !important;
    }

    .btn-outline-primary {
        border-color: #0d6efd;
        color: #0d6efd;
    }

    .btn-outline-primary:hover {
        background-color: #0d6efd;
        color: #fff;
        box-shadow: 0 0 15px #0d6efd;
    }
</style>

<!-- AOS (animasi scroll) -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>
@endsection
