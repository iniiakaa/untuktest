@extends('layouts.admin')

@section('title', 'Manajemen Destinasi')
@section('page-title', '🗂️ Manajemen Destinasi')

@section('styles')
<style>
    .admin-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 24px;
    }
    .admin-header h1 {
        font-size: 24px; font-weight: 800; color: #004aad;
    }
    .btn-add {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 10px 22px; background: #004aad; color: #fff;
        border-radius: 10px; font-weight: 700; font-size: 14px;
        text-decoration: none; transition: background .25s, transform .2s;
    }
    .btn-add:hover { background: #003680; transform: translateY(-1px); }

    /* TABLE */
    .table-wrapper {
        background: #fff; border-radius: 16px; overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,74,173,0.08);
    }
    table { width: 100%; border-collapse: collapse; }
    thead th {
        background: #004aad; color: #fff;
        padding: 13px 16px; text-align: left; font-size: 13px; font-weight: 700;
    }
    tbody tr { border-bottom: 1px solid #eef1f8; transition: background .15s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #f4f8ff; }
    tbody td { padding: 12px 16px; font-size: 14px; vertical-align: middle; }

    .dest-thumb {
        width: 72px; height: 50px; object-fit: cover; border-radius: 8px;
    }
    .wilayah-badge {
        display: inline-block; padding: 3px 10px; border-radius: 20px;
        font-size: 12px; font-weight: 700;
        background: #e8f0fe; color: #004aad;
    }
    .action-btns { display: flex; gap: 8px; }
    .btn-edit, .btn-delete {
        padding: 6px 14px; border-radius: 8px; font-size: 13px;
        font-weight: 700; cursor: pointer; text-decoration: none;
        border: none; transition: all .2s; display: inline-flex; align-items: center; gap: 4px;
    }
    .btn-edit { background: #fff3cd; color: #856404; }
    .btn-edit:hover { background: #ffc107; color: #333; }
    .btn-delete { background: #f8d7da; color: #721c24; }
    .btn-delete:hover { background: #dc3545; color: #fff; }

    .empty-row td {
        text-align: center; padding: 48px; color: #aaa;
        font-size: 15px; font-weight: 600;
    }

    /* Stats cards */
    .stat-cards {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,74,173,0.06);
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .stat-icon { font-size: 28px; }
    .stat-value { font-size: 26px; font-weight: 800; color: #004aad; line-height: 1; }
    .stat-label { font-size: 12px; color: #888; margin-top: 3px; }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 20px; display: flex; justify-content: center; gap: 8px;
    }
    .pagination-wrapper .page-link {
        display: inline-flex; align-items: center; justify-content: center;
        width: 36px; height: 36px; border-radius: 8px; font-size: 14px;
        font-weight: 700; text-decoration: none;
        background: #fff; color: #004aad; border: 2px solid #ddd;
        transition: all .2s;
    }
    .pagination-wrapper .page-link:hover,
    .pagination-wrapper .page-link.active {
        background: #004aad; color: #fff; border-color: #004aad;
    }
    .pagination-wrapper .page-link.disabled { opacity: 0.4; pointer-events: none; }
</style>
@endsection

@section('content')

    {{-- Stat cards --}}
    <div class="stat-cards">
        <div class="stat-card">
            <div class="stat-icon">🏔️</div>
            <div>
                <div class="stat-value">{{ $destinations->total() }}</div>
                <div class="stat-label">Total Destinasi</div>
            </div>
        </div>
    </div>

    <div class="admin-header">
        <h1>Daftar Destinasi</h1>
        <a href="{{ route('admin.create') }}" class="btn-add">+ Tambah Destinasi</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama Destinasi</th>
                    <th>Wilayah</th>
                    <th>Link Maps</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinations as $i => $dest)
                    <tr>
                        <td style="color:#aaa; font-size:13px;">{{ $destinations->firstItem() + $i }}</td>
                        <td>
                            <img class="dest-thumb"
                                 src="{{ Storage::url($dest->image) }}"
                                 alt="{{ $dest->name }}">
                        </td>
                        <td><strong>{{ $dest->name }}</strong></td>
                        <td><span class="wilayah-badge">{{ $dest->wilayah }}</span></td>
                        <td>
                            @if($dest->link)
                                <a href="{{ $dest->link }}" target="_blank" rel="noopener"
                                   style="color:#004aad; font-size:13px;">🗺️ Lihat</a>
                            @else
                                <span style="color:#ccc; font-size:13px;">–</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.edit', $dest->id) }}" class="btn-edit">✏️ Edit</a>
                                <form action="{{ route('admin.destroy', $dest->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus destinasi ini? Tindakan tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="6">
                            <div style="font-size:36px; margin-bottom:10px;">🏔️</div>
                            Belum ada destinasi.
                            <a href="{{ route('admin.create') }}" style="color:#004aad; font-weight:800;">Tambah sekarang!</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($destinations->hasPages())
        <div class="pagination-wrapper">
            @if($destinations->onFirstPage())
                <span class="page-link disabled">‹</span>
            @else
                <a class="page-link" href="{{ $destinations->previousPageUrl() }}">‹</a>
            @endif

            @foreach($destinations->getUrlRange(1, $destinations->lastPage()) as $page => $url)
                <a class="page-link {{ $page == $destinations->currentPage() ? 'active' : '' }}"
                   href="{{ $url }}">{{ $page }}</a>
            @endforeach

            @if($destinations->hasMorePages())
                <a class="page-link" href="{{ $destinations->nextPageUrl() }}">›</a>
            @else
                <span class="page-link disabled">›</span>
            @endif
        </div>
    @endif

@endsection
