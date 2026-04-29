@extends('layouts.app')

@section('title', 'Kuliner Khas Priangan')

@section('styles')
<style>
    .page-static {
        padding-top: 110px; min-height: 100vh;
        background: linear-gradient(135deg, #fff8f0 0%, #fef3e2 100%);
        padding-bottom: 60px;
    }
    .static-container { width: 90%; max-width: 800px; margin: 0 auto; text-align: center; }
    .page-icon { font-size: 72px; margin-bottom: 16px; }
    .static-container h1 {
        font-size: 32px; font-weight: 800; color: #e07b00; margin-bottom: 12px;
    }
    .static-container > p { font-size: 16px; color: #666; line-height: 1.7; max-width: 600px; margin: 0 auto 40px; }
    .coming-card {
        background: #fff; border-radius: 20px; padding: 36px;
        box-shadow: 0 6px 24px rgba(224,123,0,0.12);
        margin-bottom: 24px;
    }
    .coming-card h2 { font-size: 20px; font-weight: 800; color: #e07b00; margin-bottom: 10px; }
    .coming-card p { font-size: 14px; color: #777; }
    .preview-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-top: 28px; }
    .preview-item {
        background: #fff; border-radius: 14px; padding: 20px;
        box-shadow: 0 2px 10px rgba(224,123,0,0.08); text-align: center;
    }
    .preview-item .item-icon { font-size: 32px; margin-bottom: 8px; }
    .preview-item h3 { font-size: 14px; font-weight: 700; color: #e07b00; }
    .preview-item p { font-size: 12px; color: #888; }
</style>
@endsection

@section('content')
<section class="page-static">
    <div class="static-container">
        <div class="page-icon">🍜</div>
        <h1>Kuliner Khas Priangan</h1>
        <p>Jelajahi cita rasa otentik masakan Sunda dari berbagai penjuru Priangan — dari Bandung, Garut, hingga Pangandaran.</p>

        <div class="coming-card">
            <h2>🚧 Segera Hadir!</h2>
            <p>Halaman Kuliner sedang dalam tahap pengembangan. Kami akan menampilkan panduan kuliner lengkap, rekomendasi warung makan, dan resep masakan khas Priangan.</p>
        </div>

        <div class="preview-grid">
            <div class="preview-item">
                <div class="item-icon">🥣</div>
                <h3>Soto Bandung</h3>
                <p>Kuliner khas Bandung</p>
            </div>
            <div class="preview-item">
                <div class="item-icon">🐟</div>
                <h3>Pepes Ikan</h3>
                <p>Masakan tradisional Sunda</p>
            </div>
            <div class="preview-item">
                <div class="item-icon">🍢</div>
                <h3>Surabi</h3>
                <p>Jajanan pasar khas Sunda</p>
            </div>
        </div>
    </div>
</section>
@endsection
