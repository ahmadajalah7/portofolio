@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero-section text-center text-white d-flex align-items-center justify-content-center">
    <div class="container">
        <h1 class="fw-bold display-4 mb-3 animate-fade">Halo, Saya AHMAD</h1>
        <p class="lead mb-4 animate-fade delay-1">Seorang Web Developer & Software Engineer</p>
        <a href="{{ route('portfolio') }}" class="btn-white animate-fade delay-2">
            Lihat Portofolio
        </a>
    </div>
</section>

<style>
    
    .hero-section {
        background-image: url("{{ asset('images/bg.jpg') }}");

        background-size: cover;      
        background-position: center; 
        background-repeat: no-repeat;
        width: 100%;
        height: 100vh;              
        position: relative;
        overflow: hidden;
    }

  
    .hero-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.55);
        z-index: 1;
    }

    .hero-section .container {
        position: relative;
        z-index: 2;
    }

    .btn-white {
        background-color: #fff;
        color: #0d6efd;
        font-weight: 600;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .btn-white:hover {
        background-color: #0d6efd;
        color: #fff;
        transform: translateY(-2px);
    }

    .animate-fade {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 1s ease forwards;
    }
    .delay-1 { animation-delay: 0.4s; }
    .delay-2 { animation-delay: 0.8s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection
