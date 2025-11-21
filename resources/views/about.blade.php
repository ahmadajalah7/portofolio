@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
<section class="about-section text-white d-flex align-items-center justify-content-center">
    <div class="container text-center">
        <h2 class="fw-bold display-5 mb-4" data-aos="fade-down">Tentang Saya</h2>
        <p class="lead mb-5" data-aos="fade-up" data-aos-delay="200">
            Saya adalah seorang developer yang fokus pada pengembangan aplikasi web modern.
            Berpengalaman menggunakan <strong>Laravel</strong>, <strong>JavaScript</strong>, dan berbagai teknologi web lainnya.
        </p>

        <div class="row justify-content-center">
            <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="400">
                <div class="skill-card p-4 rounded shadow-lg">
                    <h4 class="text-primary fw-bold mb-2">Laravel</h4>
                    <p class="mb-0">Pengalaman 2 tahun</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="600">
                <div class="skill-card p-4 rounded shadow-lg">
                    <h4 class="text-primary fw-bold mb-2">JavaScript</h4>
                    <p class="mb-0">Pengalaman 3 tahun</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
   
    .about-section {
        background-image: url("{{ asset('images/bg.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 100vh;
        position: relative;
        padding: 100px 0;
    }

    
    .about-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }

    .about-section .container {
        position: relative;
        z-index: 2;
    }

  
    .skill-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.4s ease;
        color: #fff;
    }

    .skill-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.2);
    }
</style>


<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
@endsection
