@extends('layouts.app')

@section('title', 'Destinasi Wisata' . ($query ? ' – "' . $query . '"' : ''))

@section('styles')
<style>
    .page-destination {
        padding-top: 130px;
        min-height: 100vh;
        background-image: url("{{ asset('images/Background.png') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        padding-bottom: 40px;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header area */
    .page-header {
        text-align: center;
        margin-bottom: 28px;
    }
    .page-header h1 {
        font-size: 30px;
        font-weight: 800;
        color: #fff;
        text-shadow: 0 2px 8px rgba(0,0,0,0.6);
        margin-bottom: 6px;
    }
    .page-header p {
        font-size: 14px;
        color: rgba(255,255,255,0.85);
    }

    .card-wrapper {
        background: rgba(255,255,255,0.93);
        border-radius: 20px;
        padding: 32px 28px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    }

    /* GRID */
    .destinations-grid {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 28px;
        min-height: 200px;
    }

    /* CARD */
    .dest-card {
        display: block;
        width: 240px;
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        text-decoration: none;
        color: #222;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: transform .3s ease, box-shadow .3s ease;
    }
    .dest-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 24px rgba(0,0,0,0.18);
    }
    .dest-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        transition: transform .5s ease;
    }
    .dest-card:hover img { transform: scale(1.05); }
    .dest-card-body { padding: 12px 14px 16px; }
    .dest-name {
        font-size: 18px;
        font-weight: 700;
        color: #004aad;
        margin-bottom: 4px;
    }
    .dest-wilayah {
        font-size: 13px;
        color: #666;
        margin-bottom: 10px;
    }
    .dest-link-btn {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        color: #004aad;
        background: #e8f0fe;
        padding: 4px 10px;
        border-radius: 20px;
        transition: background .2s;
    }
    .dest-link-btn:hover { background: #c5d8ff; }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 0;
        width: 100%;
    }
    .empty-state .emoji { font-size: 48px; margin-bottom: 12px; }
    .empty-state p {
        font-size: 22px;
        font-weight: 800;
        color: #6e6d6d;
    }
    .empty-state small {
        font-size: 14px;
        color: #999;
        display: block;
        margin-top: 6px;
    }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 32px;
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .pagination-wrapper .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px; height: 38px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        background: #fff;
        color: #004aad;
        border: 2px solid #ddd;
        transition: all .25s;
    }
    .pagination-wrapper .page-link:hover,
    .pagination-wrapper .page-link.active {
        background: #004aad;
        color: #fff;
        border-color: #004aad;
    }
    .pagination-wrapper .page-link.disabled {
        opacity: 0.45;
        pointer-events: none;
    }
</style>
@endsection

@section('content')
<main class="page-destination">
    <div class="container">

        <div class="page-header">
            <h1>{{ $query ? 'Hasil pencarian: "' . $query . '"' : 'Destinasi Wisata Priangan' }}</h1>
            <p>{{ $destinations->total() }} destinasi ditemukan</p>
        </div>

        <div class="card-wrapper">
            <div class="destinations-grid">
                @forelse($destinations as $dest)
                    <div class="dest-card">
                        <img src="{{ Storage::url($dest->image) }}" alt="{{ $dest->name }}">
                        <div class="dest-card-body">
                            <div class="dest-name">{{ $dest->name }}</div>
                            <div class="dest-wilayah">📍 {{ $dest->wilayah }}</div>
                            @if($dest->link)
                                <a href="{{ $dest->link }}" target="_blank" rel="noopener" class="dest-link-btn">
                                    Lihat di Maps 🗺️
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="emoji">🏔️</div>
                        <p>Destinasi tidak ditemukan</p>
                        <small>{{ $query ? 'Coba kata kunci lain.' : 'Belum ada data destinasi.' }}</small>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($destinations->hasPages())
                <div class="pagination-wrapper">
                    {{-- Prev --}}
                    @if($destinations->onFirstPage())
                        <span class="page-link disabled">‹</span>
                    @else
                        <a class="page-link" href="{{ $destinations->previousPageUrl() }}">‹</a>
                    @endif

                    {{-- Halaman --}}
                    @foreach($destinations->getUrlRange(1, $destinations->lastPage()) as $page => $url)
                        <a class="page-link {{ $page == $destinations->currentPage() ? 'active' : '' }}"
                           href="{{ $url }}">{{ $page }}</a>
                    @endforeach

                    {{-- Next --}}
                    @if($destinations->hasMorePages())
                        <a class="page-link" href="{{ $destinations->nextPageUrl() }}">›</a>
                    @else
                        <span class="page-link disabled">›</span>
                    @endif
                </div>
            @endif
        </div>

    </div>
</main>
@endsection
