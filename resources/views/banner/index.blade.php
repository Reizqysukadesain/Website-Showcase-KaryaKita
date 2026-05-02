<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner Iklan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7fb; color: #102a43; }
        .page-shell { max-width: 1180px; margin: 0 auto; padding: 32px 24px; }
        .header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 24px; }
        .header h1 { font-size: 2.3rem; }
        .header p { color: #475569; margin-top: 8px; }
        .button-primary { display: inline-flex; align-items: center; justify-content: center; background: #0f766e; color: white; border-radius: 999px; padding: 14px 24px; text-decoration: none; font-weight: 700; }
        .button-secondary { display: inline-flex; align-items: center; justify-content: center; background: white; color: #334155; border: 1px solid #cbd5e1; border-radius: 999px; padding: 14px 24px; text-decoration: none; font-weight: 700; }
        .banner-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 22px; }
        .banner-card { background: white; border-radius: 24px; border: 1px solid #dae4eb; overflow: hidden; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06); }
        .banner-image { height: 220px; width: 100%; object-fit: cover; display: block; }
        .banner-body { padding: 22px; }
        .banner-body h3 { margin-bottom: 10px; font-size: 1.3rem; }
        .banner-body p { color: #475569; margin-bottom: 18px; line-height: 1.7; }
        .banner-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .banner-actions a, .banner-actions button { border: none; cursor: pointer; border-radius: 999px; padding: 10px 18px; font-weight: 700; }
        .banner-actions a { background: #0f766e; color: white; text-decoration: none; }
        .banner-actions form button { background: #fde047; color: #334155; }
        .empty-state { text-align: center; padding: 50px 20px; color: #64748b; }
    </style>
</head>
<body>
    @include('components.notification')

    <div class="page-shell">
        <div class="header">
            <div>
                <h1>Banner Iklan</h1>
                <p>Kelola banner promosi yang tampil di halaman utama.</p>
            </div>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="{{ route('dashboard.index') }}" class="button-secondary">Kembali ke Dashboard</a>
                <a href="{{ route('banner.create') }}" class="button-primary">Tambah Banner</a>
            </div>
        </div>

        @if(session('success'))
            <div style="margin-bottom: 18px; padding: 16px 20px; background: #ecfdf5; border: 1px solid #d1fae5; color: #065f46; border-radius: 18px;">{{ session('success') }}</div>
        @endif

        @if($banners->count())
            <div class="banner-grid">
                @foreach($banners as $banner)
                    <div class="banner-card">
                        <img src="{{ asset('uploads/banners/' . $banner->image) }}" alt="Banner {{ $banner->title }}" class="banner-image" />
                        <div class="banner-body">
                            <h3>{{ $banner->title }}</h3>
                            <p>{{ $banner->subtitle ?? 'Tidak ada deskripsi tambahan.' }}</p>
                            <div class="banner-actions">
                                <a href="{{ route('banner.edit', $banner->id) }}">Edit</a>
                                <form action="{{ route('banner.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Hapus banner ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">Belum ada banner iklan. Tambahkan satu agar slider halaman utama bisa berfungsi.</div>
        @endif
    </div>
</body>
</html>
