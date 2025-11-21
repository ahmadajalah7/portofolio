@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="contact-section">
    <div class="overlay"></div>

    <div class="content-wrapper" data-aos="fade-up">
        <h2 class="fw-bold display-5 mb-3 text-white">Hubungi Saya</h2>
        <p class="text-light mb-5">Silakan kirim pesan, kritik, atau saran Anda melalui form di bawah ini 👇</p>

        <form action="#" method="POST" class="contact-form">
            @csrf
            <div class="mb-3">
                <input type="text" name="nama" placeholder="Nama Anda"
                    class="form-control form-control-lg rounded-pill bg-transparent text-white border-light placeholder-light">
            </div>
            <div class="mb-3">
                <input type="email" name="email" placeholder="Email Anda"
                    class="form-control form-control-lg rounded-pill bg-transparent text-white border-light placeholder-light">
            </div>
            <div class="mb-4">
                <textarea name="pesan" rows="4" placeholder="Tulis pesan Anda..."
                    class="form-control form-control-lg rounded bg-transparent text-white border-light placeholder-light"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-lg px-5 py-2 rounded-pill shadow-lg hover-glow">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>

<style>
    .contact-section {
        position: relative;
        background-image: url("{{ asset('images/bg.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.65);
        z-index: 1;
    }

    .content-wrapper {
        position: relative;
        z-index: 2;
        color: white;
        width: 100%;
        max-width: 600px;
        padding: 30px;
    }

    .contact-form {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(12px);
        padding: 40px;
        border-radius: 20px;
        transition: 0.4s;
    }

    .contact-form:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-5px);
    }

    .form-control {
        border: 1px solid rgba(255, 255, 255, 0.4);
        background: transparent;
        color: #fff;
    }

    .form-control:focus {
        border-color: #00c6ff;
        box-shadow: 0 0 10px #00c6ff;
    }

    .placeholder-light::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .hover-glow:hover {
        box-shadow: 0 0 15px #00c6ff, 0 0 30px #0072ff;
        transform: translateY(-3px);
    }
</style>


<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>
@endsection
