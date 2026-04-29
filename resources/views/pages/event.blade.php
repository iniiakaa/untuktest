@extends('layouts.app')

@section('title', 'Event & Budaya Priangan')

@section('styles')
<style>
    .page-static {
        padding-top: 110px; min-height: 100vh;
        background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 100%);
        padding-bottom: 60px;
    }
    .static-container { width: 90%; max-width: 800px; margin: 0 auto; text-align: center; }
    .page-icon { font-size: 72px; margin-bottom: 16px; }
    .static-container h1 {
        font-size: 32px; font-weight: 800; color: #004aad; margin-bottom: 12px;
    }
    .static-container > p { font-size: 16px; color: #666; line-height: 1.7; max-width: 600px; margin: 0 auto 40px; }
    .coming-card {
        background: #fff; border-radius: 20px; padding: 36px;
        box-shadow: 0 6px 24px rgba(0,74,173,0.1);
        margin-bottom: 24px;
    }
    .coming-card h2 { font-size: 20px; font-weight: 800; color: #004aad; margin-bottom: 10px; }
    .coming-card p { font-size: 14px; color: #777; }
    .preview-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-top: 28px; }
    .preview-item {
        background: #fff; border-radius: 14px; padding: 20px;
        box-shadow: 0 2px 10px rgba(0,74,173,0.08); text-align: center;
    }
    .preview-item .item-icon { font-size: 32px; margin-bottom: 8px; }
    .preview-item h3 { font-size: 14px; font-weight: 700; color: #004aad; }
    .preview-item p { font-size: 12px; color: #888; }
</style>
@endsection

@section('content')
<section class="page-static">
    <div class="static-container">
        <div class="page-icon">🎭</div>
        <h1>Event & Budaya Priangan</h1>
        <p>Temukan keragaman budaya dan acara-acara tradisional yang kaya dari tanah Sunda Priangan. Dari seni pertunjukan hingga festival tahunan.</p>

        <div class="coming-card">
            <h2>🚧 Segera Hadir!</h2>
            <p>Halaman Event & Budaya sedang dalam tahap pengembangan. Kami akan menampilkan kalender event, festival budaya, dan pertunjukan seni dari seluruh wilayah Priangan.</p>
        </div>

        <div class="preview-grid">
            <div class="preview-item">
                <div class="item-icon">🎪</div>
                <h3>Festival Sunda</h3>
                <p>Event tahunan kebudayaan</p>
            </div>
            <div class="preview-item">
                <div class="item-icon">🎶</div>
                <h3>Musik Tradisional</h3>
                <p>Angklung & Gamelan</p>
            </div>
            <div class="preview-item">
                <div class="item-icon">🕺</div>
                <h3>Tari Jaipong</h3>
                <p>Tari khas Sunda</p>
            </div>
        </div>
    </div>
</section>
@endsection
