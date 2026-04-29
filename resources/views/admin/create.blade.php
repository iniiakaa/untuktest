@extends('layouts.admin')

@section('title', 'Tambah Destinasi')
@section('page-title', '➕ Tambah Destinasi')

@section('styles')
<style>
    .form-card {
        background: #fff; border-radius: 20px; padding: 32px 28px;
        box-shadow: 0 6px 24px rgba(0,74,173,0.08);
        max-width: 580px;
    }
    .form-card h1 {
        font-size: 22px; font-weight: 800; color: #004aad; margin-bottom: 24px;
        display: none; /* page-title sudah di topbar */
    }
    .form-group { margin-bottom: 20px; }
    .form-group label {
        display: block; font-weight: 700; color: #333;
        font-size: 14px; margin-bottom: 6px;
    }
    .form-group input, .form-group select {
        width: 100%; padding: 12px 14px; border-radius: 10px;
        border: 2px solid #dcdcdc; font-size: 15px;
        transition: border-color .25s, box-shadow .25s;
    }
    .form-group input:focus, .form-group select:focus {
        border-color: #004aad; box-shadow: 0 0 0 3px rgba(0,74,173,0.1); outline: none;
    }
    .form-group input[type="file"] {
        padding: 8px; cursor: pointer;
    }
    .error-text { color: #d64545; font-size: 13px; margin-top: 4px; font-weight: 600; }
    .btn-row { display: flex; gap: 12px; margin-top: 8px; }
    .btn-submit {
        flex: 1; padding: 13px; background: #004aad; border: none; color: #fff;
        font-size: 15px; font-weight: 800; border-radius: 10px; cursor: pointer;
        transition: background .25s, transform .2s;
    }
    .btn-submit:hover { background: #003680; transform: translateY(-1px); }
    .btn-cancel {
        flex: 1; padding: 13px; background: #e9ecef; border: none; color: #555;
        font-size: 15px; font-weight: 700; border-radius: 10px; cursor: pointer;
        text-align: center; text-decoration: none;
        transition: background .25s;
    }
    .btn-cancel:hover { background: #dee2e6; }
</style>
@endsection

@section('content')
<div class="form-card">

    <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Destinasi</label>
                    <input id="name" type="text" name="name"
                           value="{{ old('name') }}" placeholder="Contoh: Situ Cileunca" required>
                    @error('name') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="wilayah">Wilayah</label>
                    <select id="wilayah" name="wilayah" required>
                        <option value="" disabled {{ old('wilayah') ? '' : 'selected' }}>-- Pilih Wilayah --</option>
                        @foreach(['Priangan Barat', 'Priangan Tengah', 'Priangan Timur'] as $w)
                            <option value="{{ $w }}" {{ old('wilayah') == $w ? 'selected' : '' }}>{{ $w }}</option>
                        @endforeach
                    </select>
                    @error('wilayah') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="link">Link Google Maps (opsional)</label>
                    <input id="link" type="url" name="link"
                           value="{{ old('link') }}" placeholder="https://maps.google.com/...">
                    @error('link') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="image">Foto Destinasi</label>
                    <input id="image" type="file" name="image" accept="image/*" required>
                    <small style="color:#999; font-size:12px; margin-top:4px; display:block;">
                        Format: JPG, PNG, WEBP. Maks 5MB.
                    </small>
                    @error('image') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="btn-row">
            <button type="submit" class="btn-submit">💾 Simpan</button>
            <a href="{{ route('admin.index') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>
@endsection
