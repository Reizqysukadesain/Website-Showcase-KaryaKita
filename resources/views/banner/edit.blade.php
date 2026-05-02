<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Banner Iklan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f7fafc; color: #102a43; }
        .page-shell { max-width: 860px; margin: 0 auto; padding: 32px 24px; }
        .header { margin-bottom: 24px; }
        .header h1 { font-size: 2.2rem; margin-bottom: 8px; }
        .header p { color: #475569; }
        .form-card { background: white; border-radius: 28px; padding: 28px; box-shadow: 0 20px 50px rgba(15,23,42,0.08); border: 1px solid #e2e8f0; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 700; }
        .form-group input[type="text"], .form-group textarea, .form-group input[type="url"], .form-group input[type="number"] { width: 100%; border: 1px solid #cbd5e1; border-radius: 16px; padding: 14px 16px; font-size: 0.96rem; }
        .form-group textarea { min-height: 120px; resize: vertical; }
        .form-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 14px; }
        .button-primary, .button-secondary { border: none; border-radius: 999px; padding: 14px 22px; font-weight: 700; cursor: pointer; }
        .button-primary { background: #0f766e; color: white; }
        .button-secondary { background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; }
        .form-note { color: #64748b; font-size: 0.9rem; margin-top: 8px; }
        .image-preview { margin-top: 12px; max-width: 100%; border-radius: 18px; overflow: hidden; }
        .image-preview img { width: 100%; display: block; }
    </style>
</head>
<body>
    @include('components.notification')

    <div class="page-shell">
        <div class="header">
            <h1>Edit Banner Iklan</h1>
            <p>Perbarui banner promosi untuk halaman utama.</p>
        </div>

        @if($errors->any())
            <div style="margin-bottom: 18px; padding: 16px 20px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 18px;">
                <ul style="list-style: disc; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form action="{{ route('banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="title">Judul Banner</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $banner->title) }}" required>
                </div>

                <div class="form-group">
                    <label for="subtitle">Sub Judul</label>
                    <textarea id="subtitle" name="subtitle">{{ old('subtitle', $banner->subtitle) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="button_text">Teks Tombol</label>
                    <input id="button_text" type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}">
                </div>

                <div class="form-group">
                    <label for="button_url">URL Tombol</label>
                    <input id="button_url" type="url" name="button_url" value="{{ old('button_url', $banner->button_url) }}">
                </div>

                <div class="form-group">
                    <label for="position">Posisi Slide</label>
                    <input id="position" type="number" name="position" value="{{ old('position', $banner->position) }}">
                </div>

                <div class="form-group">
                    <label for="image">Gambar Banner</label>
                    <input id="image" type="file" name="image">
                    <div class="image-preview">
                        <img src="{{ asset('uploads/banners/' . $banner->image) }}" alt="Preview Banner">
                    </div>
                </div>

                <div class="form-group">
                    <label for="is_active">
                        <input id="is_active" type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}>
                        Aktifkan banner
                    </label>
                </div>

                <div class="form-actions">
                    <a href="{{ route('banner.index') }}" class="button-secondary">Batal</a>
                    <button type="submit" class="button-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
