@extends('layouts.app')

@section('title', 'Beranda')

@section('styles')
<style>
    /* ===========================
       CAROUSEL
    =========================== */
    .carousel {
        position: relative;
        width: 100%;
        height: 235px;
        overflow: hidden;
    }
    .carousel-track {
        display: flex;
        width: 300%;
        height: 100%;
        transition: transform .8s ease-in-out;
    }
    .carousel-item {
        flex: 0 0 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        position: relative;
        transition: transform .6s ease;
    }
    .carousel-item:hover { transform: scale(1.01); filter: brightness(1.1); }
    .carousel-item::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0);
        transition: background .4s ease;
    }
    .carousel-item:hover::after { background: rgba(0,0,0,0.25); }
    .carousel-item figcaption { position: absolute; inset: 0; pointer-events: none; }
    .carousel-item .text-wrapper-5 {
        position: absolute; top: 12%; left: 1.6%;
        font-size: 58px; font-weight: 700; color: #fff;
        transition: transform .3s ease;
    }
    .carousel-item .text-wrapper-6 {
        position: absolute; top: 43%; left: 1.7%;
        font-size: 22px; color: #fff;
        transition: transform .3s ease;
    }
    .carousel-item:hover .text-wrapper-5 { transform: translateY(-8px) scale(1.05); }
    .carousel-item:hover .text-wrapper-6 { transform: translateY(-6px) scale(1.03); }
    .slide-1 { background-image: url("{{ asset('images/Slide-Carousel.png') }}"); }
    .slide-2 { background-image: url("{{ asset('images/Slide-Carousel-2.png') }}"); }
    .slide-3 { background-image: url("{{ asset('images/Slide-Carousel-3.png') }}"); }

    /* Dots navigator */
    .carousel-dots {
        display: flex; justify-content: center; gap: 8px;
        position: absolute; bottom: 14px; left: 50%; transform: translateX(-50%);
    }
    .carousel-dots button {
        width: 10px; height: 10px; border-radius: 50%; border: none;
        background: rgba(255,255,255,0.5); cursor: pointer; padding: 0;
        transition: background .3s;
    }
    .carousel-dots button.active { background: #fff; }

    /* ===========================
       INTRO ARTIKEL
    =========================== */
    .dashboard { display: flex; flex-direction: column; min-height: 100vh; width: 100%; background: #ddd; }
    .lokasi-intro {
        width: 90%; max-width: 819px; margin: 32px auto 19px; text-align: left;
    }
    .lokasi-intro-title {
        font-size: 26px; font-weight: 700; color: #004aad;
        margin-bottom: 13px; transition: transform .3s ease, color .3s ease;
    }
    .lokasi-intro-title:hover { transform: scale(1.02); cursor: default; }
    .lokasi-intro-text {
        font-size: 14px; line-height: 1.6; color: #333; margin-bottom: 10px;
        transition: transform .3s ease, color .3s ease;
    }
    .lokasi-intro-text:hover { transform: scale(1.01); color: #555; cursor: default; }

    /* ===========================
       KARTU REGIONAL
    =========================== */
    .lokasi-list {
        margin: 40px auto 32px; display: flex; justify-content: center;
        gap: 19px; flex-wrap: wrap;
    }
    .lokasi-card {
        width: 224px; display: flex; flex-direction: column; align-items: center;
        border-radius: 16px; cursor: pointer;
        transition: transform .4s ease, box-shadow .4s ease;
    }
    .lokasi-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 10px 25px rgba(0,0,0,.15);
    }
    .thumbnail {
        width: 100%; height: 176px;
        border-radius: 16px 16px 0 0;
        filter: brightness(0.65);
        transition: transform .6s ease, filter .6s ease;
        object-fit: cover;
    }
    .lokasi-card:hover .thumbnail { transform: scale(1.06); filter: brightness(0.55); }
    .lokasi-content { text-align: center; padding: 8px 0; }
    .lokasi-title {
        font-size: 14px; margin: 10px 0 3px; font-weight: 700; color: #004aad;
        transition: transform .4s ease;
    }
    .lokasi-subtitle {
        font-size: 11px; margin-bottom: 13px; font-weight: 400; color: #646464;
        transition: transform .4s ease;
    }
    .lokasi-card:hover .lokasi-title,
    .lokasi-card:hover .lokasi-subtitle {
        transform: translateY(-3px) scale(1.03);
    }

    /* ===========================
       RESPONSIVE
    =========================== */
    @media (max-width: 1280px) {
        .carousel-item .text-wrapper-5 { font-size: 6vw; left: 3%; top: 12%; }
        .carousel-item .text-wrapper-6 { font-size: 2.5vw; left: 3%; top: 42%; }
    }
    @media (max-width: 768px) {
        .carousel-item .text-wrapper-5 { font-size: 8vw; left: 4%; top: 8%; }
        .carousel-item .text-wrapper-6 { font-size: 4vw; left: 4%; top: 38%; }
        .lokasi-card { width: 45%; }
    }
    @media (max-width: 480px) {
        .lokasi-card { width: 90%; }
        .lokasi-title { font-size: 12px; }
        .lokasi-subtitle { font-size: 10px; }
    }
</style>
@endsection

@section('content')
<main class="dashboard">

    {{-- CAROUSEL --}}
    <section class="carousel" id="hero-carousel">
        <div class="carousel-track">

            <figure class="carousel-item slide-1">
                <a href="{{ route('destinations.index') }}" class="carousel-link"></a>
                <figcaption>
                    <h1 class="text-wrapper-5">Gunung Gede</h1>
                    <p class="text-wrapper-6">Kabupaten Cianjur</p>
                </figcaption>
            </figure>

            <figure class="carousel-item slide-2">
                <a href="{{ route('destinations.index') }}" class="carousel-link"></a>
                <figcaption>
                    <h1 class="text-wrapper-5">Situ Gunung</h1>
                    <p class="text-wrapper-6">Kabupaten Sukabumi</p>
                </figcaption>
            </figure>

            <figure class="carousel-item slide-3">
                <a href="{{ route('destinations.index') }}" class="carousel-link"></a>
                <figcaption>
                    <h1 class="text-wrapper-5">Palabuhan Ratu</h1>
                    <p class="text-wrapper-6">Kabupaten Sukabumi</p>
                </figcaption>
            </figure>

        </div>

        {{-- Dots navigator --}}
        <div class="carousel-dots">
            <button class="active" onclick="showSlide(0)" id="dot-0" aria-label="Slide 1"></button>
            <button onclick="showSlide(1)" id="dot-1" aria-label="Slide 2"></button>
            <button onclick="showSlide(2)" id="dot-2" aria-label="Slide 3"></button>
        </div>
    </section>

    {{-- ARTIKEL PRIANGAN --}}
    <section class="lokasi-intro">
        <h2 class="lokasi-intro-title">Apa itu Priangan?</h2>
        <p class="lokasi-intro-text">
            Priangan adalah wilayah di Jawa Barat yang terbagi menjadi tiga bagian utama, yaitu Priangan Barat, Priangan Tengah, dan Priangan Timur.
        </p>
        <p class="lokasi-intro-text">
            Priangan Barat meliputi daerah-daerah seperti Cianjur, Sukabumi, dan Bogor bagian selatan. Wilayah ini dikenal dengan pegunungan dan perkebunan teh yang subur.
        </p>
        <p class="lokasi-intro-text">
            Priangan Tengah mencakup daerah seperti Bandung, Garut, dan Sumedang. Kawasan ini menjadi pusat kegiatan ekonomi, pendidikan, dan budaya Sunda.
        </p>
        <p class="lokasi-intro-text">
            Priangan Timur meliputi daerah seperti Tasikmalaya, Ciamis, dan Pangandaran. Wilayah ini terkenal dengan pantai, pertanian, dan kerajinan lokal.
        </p>
        <p class="lokasi-intro-text">
            Secara umum, Priangan memiliki kekayaan budaya Sunda, kuliner khas, dan keindahan alam yang beragam dari barat ke timur.
        </p>
    </section>

    {{-- KARTU REGIONAL --}}
    <div class="lokasi-list">
        <div class="lokasi-card">
            <img class="thumbnail" src="{{ asset('images/1.png') }}" alt="Priangan Barat">
            <div class="lokasi-content">
                <h3 class="lokasi-title">Priangan Barat</h3>
                <p class="lokasi-subtitle">Sunda Bagian Barat</p>
            </div>
        </div>

        <div class="lokasi-card">
            <img class="thumbnail" src="{{ asset('images/2.png') }}" alt="Priangan Tengah">
            <div class="lokasi-content">
                <h3 class="lokasi-title">Priangan Tengah</h3>
                <p class="lokasi-subtitle">Sunda Bagian Tengah</p>
            </div>
        </div>

        <div class="lokasi-card">
            <img class="thumbnail" src="{{ asset('images/3.png') }}" alt="Priangan Timur">
            <div class="lokasi-content">
                <h3 class="lokasi-title">Priangan Timur</h3>
                <p class="lokasi-subtitle">Sunda Bagian Timur</p>
            </div>
        </div>
    </div>

</main>
@endsection

@section('scripts')
<script>
const track       = document.querySelector('.carousel-track');
const slides      = document.querySelectorAll('.carousel-item');
const dots        = document.querySelectorAll('.carousel-dots button');
let   currentIdx  = 0;
let   intervalId  = null;

function showSlide(i) {
    slides[currentIdx].classList.remove('active');
    dots[currentIdx].classList.remove('active');

    currentIdx = (i + slides.length) % slides.length;
    track.style.transform = `translateX(-${currentIdx * (100 / 3)}%)`;

    dots[currentIdx].classList.add('active');
}

function startCarousel() {
    intervalId = setInterval(() => showSlide(currentIdx + 1), 3500);
}

// Pause on hover
document.getElementById('hero-carousel').addEventListener('mouseenter', () => clearInterval(intervalId));
document.getElementById('hero-carousel').addEventListener('mouseleave', startCarousel);

startCarousel();
</script>
@endsection
