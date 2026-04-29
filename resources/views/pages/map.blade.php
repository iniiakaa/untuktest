@extends('layouts.app')

@section('title', 'Peta Priangan')

@section('styles')
<style>
    .page-map {
        padding-top: 110px;
        min-height: 100vh;
        background: #f0f4ff;
        padding-bottom: 40px;
    }
    .map-container {
        width: 90%; max-width: 900px; margin: 0 auto; text-align: center;
    }
    .map-container h1 {
        font-size: 28px; font-weight: 800; color: #004aad; margin-bottom: 8px;
    }
    .map-container > p {
        font-size: 14px; color: #666; margin-bottom: 36px;
    }
    .map-wrapper {
        display: flex; justify-content: center; gap: 24px; flex-wrap: wrap;
    }
    .map-region {
        display: flex; flex-direction: column; align-items: center; gap: 10px;
        width: 220px; background: #fff;
        border-radius: 18px; padding: 24px 16px;
        box-shadow: 0 4px 18px rgba(0,74,173,0.1);
        text-decoration: none; color: #004aad;
        font-weight: 800; font-size: 15px;
        transition: transform .3s ease, box-shadow .3s ease;
    }
    .map-region:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 12px 30px rgba(0,74,173,0.2);
    }
    .map-region img {
        max-height: 120px; object-fit: contain;
    }
    .region-coming {
        display: inline-block; margin-top: 4px;
        font-size: 11px; font-weight: 600;
        padding: 3px 10px; border-radius: 20px;
        background: #e8f0fe; color: #004aad;
    }
    .map-coming {
        margin-top: 40px; padding: 28px; background: #fff;
        border-radius: 16px; box-shadow: 0 4px 18px rgba(0,74,173,0.08);
    }
    .map-coming h2 { font-size: 18px; font-weight: 800; color: #004aad; margin-bottom: 8px; }
    .map-coming p { font-size: 14px; color: #777; }
</style>
@endsection

@section('content')
<section class="page-map">
    <div class="map-container">
        <h1>🗺️ Peta Wilayah Priangan</h1>
        <p>Eksplorasi tiga wilayah utama kawasan Priangan, Jawa Barat</p>

        <div class="map-wrapper">
            <div class="map-region">
                <img src="{{ asset('images/polygon-1.png') }}" alt="Priangan Barat">
                <span>Priangan Barat</span>
                <small class="region-coming">Cianjur · Sukabumi · Bogor</small>
            </div>
            <div class="map-region">
                <img src="{{ asset('images/polygon-2.png') }}" alt="Priangan Tengah">
                <span>Priangan Tengah</span>
                <small class="region-coming">Bandung · Garut · Sumedang</small>
            </div>
            <div class="map-region">
                <img src="{{ asset('images/polygon-1.png') }}" alt="Priangan Timur">
                <span>Priangan Timur</span>
                <small class="region-coming">Tasikmalaya · Ciamis · Pangandaran</small>
            </div>
        </div>

        <div class="map-coming">
            <h2>🚧 Peta Interaktif</h2>
            <p>Fitur peta interaktif dengan Google Maps embed sedang dalam pengembangan. Segera hadir!</p>
        </div>
    </div>
</section>
@endsection
