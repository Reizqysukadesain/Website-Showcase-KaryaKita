<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - {{ $produk->nama_produk }}</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #06131d;
            --surface: rgba(12, 28, 42, 0.94);
            --surface-soft: rgba(16, 39, 61, 0.95);
            --text: #f8fbff;
            --muted: #98a8b9;
            --accent: #34d399;
            --accent-strong: #22c55e;
            --border: rgba(255, 255, 255, 0.1);
            --shadow: 0 28px 70px rgba(1, 12, 29, 0.35);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: radial-gradient(circle at top, rgba(52, 211, 153, 0.18), transparent 35%),
                        linear-gradient(180deg, #01121e 0%, #05131f 60%, #071822 100%);
        }

        a { color: inherit; text-decoration: none; }

        .page-shell {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 24px 48px;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 26px;
        }

        .topbar-title {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .topbar-title p {
            margin: 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .topbar-title h1 {
            margin: 0;
            font-size: clamp(2rem, 2.4vw, 3rem);
            letter-spacing: -0.04em;
            line-height: 1.05;
        }

        .breadcrumbs {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .breadcrumbs a { color: var(--accent); }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.8fr);
            gap: 24px;
            align-items: start;
            margin-bottom: 36px;
        }

        .product-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .product-image {
            position: relative;
            min-height: 420px;
            background: #0a243b;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .product-badge {
            position: absolute;
            left: 20px;
            bottom: 20px;
            padding: 0.75rem 1rem;
            background: rgba(16, 185, 129, 0.18);
            border: 1px solid rgba(52, 211, 153, 0.28);
            border-radius: 999px;
            color: #d4f7e8;
            font-weight: 700;
            backdrop-filter: blur(12px);
        }

        .product-details {
            padding: 30px;
            display: grid;
            gap: 22px;
        }

        .product-details h2 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 2.5rem);
            line-height: 1.05;
        }

        .product-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: center;
        }

        .tag-pill {
            padding: 0.65rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(52, 211, 153, 0.28);
            background: rgba(16, 185, 129, 0.08);
            color: #d4f7e8;
            font-weight: 700;
            font-size: 0.92rem;
        }

        .label-block {
            color: var(--muted);
            font-size: 0.9rem;
            letter-spacing: 0.02em;
        }

        .product-description {
            margin-top: 10px;
            color: #d8e8f5;
            line-height: 1.8;
            font-size: 1rem;
        }

        .product-info {
            display: grid;
            gap: 14px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 22px;
            padding: 22px;
        }

        .product-info h3 {
            margin: 0;
            font-size: 1.05rem;
            color: var(--text);
        }

        .product-info p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .action-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .button-back,
        .button-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0.95rem 1.5rem;
            border-radius: 999px;
            border: 1px solid transparent;
            transition: all 0.25s ease;
            font-weight: 700;
        }

        .button-back {
            color: var(--text);
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.08);
        }

        .button-back:hover {
            background: rgba(255,255,255,0.12);
        }

        .button-primary {
            color: white;
            background: linear-gradient(135deg, #22c55e, #10b981);
            box-shadow: 0 18px 30px rgba(16, 185, 129, 0.28);
        }

        .button-primary:hover {
            transform: translateY(-1px);
        }

        .data-grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }

        .data-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 22px;
            padding: 20px;
            color: #e6f3fb;
        }

        .data-card h4 {
            margin: 0 0 10px;
            font-size: 0.95rem;
            color: var(--muted);
        }

        .data-card p {
            margin: 0;
            font-size: 1rem;
            line-height: 1.7;
        }

        .section-divider {
            height: 1px;
            background: rgba(255,255,255,0.08);
            margin: 34px 0;
        }

        @media (max-width: 900px) {
            .hero-grid { grid-template-columns: 1fr; }
            .topbar { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="topbar">
            <div class="topbar-title">
                <p class="breadcrumbs"><a href="{{ route('beranda.index') }}">Beranda</a> · Produk</p>
                <h1>{{ $produk->nama_produk }}</h1>
            </div>
            <div class="action-group">
                <a href="{{ route('beranda.index') }}" class="button-back">Kembali</a>
                <a href="{{ route('beranda.index') }}#koleksi" class="button-primary">Lihat Koleksi</a>
            </div>
        </div>

        <div class="hero-grid">
            <div class="product-card product-image">
                @php
                    $imageUrl = filter_var($produk->gambar, FILTER_VALIDATE_URL)
                        ? $produk->gambar
                        : ($produk->gambar ? asset('uploads/' . $produk->gambar) : 'https://via.placeholder.com/800x520?text=No+Image');
                @endphp
                <img src="{{ $imageUrl }}" alt="{{ $produk->nama_produk }}">
                <div class="product-badge">{{ $produk->jenis->nama_jenis ?? 'Produk Kreatif' }}</div>
            </div>

            <div class="product-details">
                <div>
                    <div class="label-block">Detail Produk</div>
                    <h2>{{ $produk->nama_produk }}</h2>
                </div>
                <div class="product-meta">
                    <span class="tag-pill">{{ $produk->jenis->nama_jenis ?? 'Umum' }}</span>
                </div>

                <div class="product-description">
                    {!! nl2br(e($produk->deskripsi ?: 'Belum ada deskripsi produk.')) !!}
                </div>
            </div>
        </div>

        <div class="section-divider"></div>
    </div>
</body>
</html>
