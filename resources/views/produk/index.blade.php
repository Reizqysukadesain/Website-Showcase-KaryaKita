<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Data Produk</title>
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8fbfb; color: #102a43; min-height: 100vh; }
            a { color: inherit; text-decoration: none; }
            .page-shell { max-width: 1180px; margin: 0 auto; padding: 32px 24px; }
            .page-header { display: flex; flex-direction: column; gap: 18px; margin-bottom: 28px; padding: 30px; background: rgba(255,255,255,0.96); border: 1px solid #d8e3e7; border-radius: 28px; box-shadow: 0 22px 60px rgba(15,23,42,0.08); }
            .page-header .eyebrow { font-size: 0.8rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: #0f766e; }
            .page-header h1 { font-size: clamp(2.4rem, 2.6vw, 3.2rem); line-height: 1.05; margin-top: 6px; }
            .page-header p { max-width: 760px; color: #475569; margin-top: 8px; font-size: 1rem; line-height: 1.8; }
            .header-actions { display: flex; flex-wrap: wrap; gap: 12px; }
            .button-primary, .button-secondary { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 14px 24px; font-weight: 700; transition: transform 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease; }
            .button-primary { background: linear-gradient(135deg, #0f766e, #115e59); color: #ffffff; box-shadow: 0 16px 28px rgba(15, 118, 110, 0.18); }
            .button-primary:hover { transform: translateY(-2px); background: linear-gradient(135deg, #115e59, #0f6260); }
            .button-secondary { background: #fef9c3; color: #334155; border: 1px solid #e2d740; }
            .panel { background: #ffffff; border-radius: 28px; border: 1px solid #d8e3e7; box-shadow: 0 20px 80px rgba(15,23,42,0.08); overflow: hidden; }
            .panel-banner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 18px; padding: 28px 32px; background: linear-gradient(90deg, #d8f7ef, #a7f3d0 45%, #fff9c2); }
            .panel-banner .panel-title { font-size: 1.5rem; font-weight: 700; color: #0f3349; margin-bottom: 6px; }
            .panel-banner .panel-subtitle { color: #334155; font-size: 0.95rem; line-height: 1.6; }
            .panel-banner .panel-chip { background: rgba(255,255,255,0.82); padding: 12px 18px; border-radius: 999px; color: #475569; font-weight: 600; box-shadow: 0 8px 20px rgba(15,23,42,0.08); }
            .panel-body { padding: 30px 32px 34px; }
            .stats-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 28px; }
            .stat-card { background: #f5fffb; padding: 22px 24px; border-radius: 24px; border: 1px solid #d8e6e4; box-shadow: 0 12px 30px rgba(15,23,42,0.06); }
            .stat-card:nth-child(2) { background: #fffbe5; }
            .stat-card p:first-child { font-size: 0.9rem; color: #475569; margin-bottom: 8px; }
            .stat-card p:last-child { font-size: 2rem; font-weight: 700; color: #102a43; }
            .table-wrap { overflow-x: auto; border-radius: 24px; border: 1px solid #d8e3e7; box-shadow: inset 0 0 0 1px rgba(15,23,42,0.04); }
            .data-table { width: 100%; border-collapse: collapse; min-width: 720px; }
            .data-table th, .data-table td { padding: 18px 22px; text-align: left; }
            .data-table th { background: #dff6f0; color: #334155; font-weight: 700; font-size: 0.95rem; letter-spacing: 0.01em; }
            .data-table tr + tr { border-top: 1px solid #e2e8f0; }
            .data-table tbody tr:hover { background: #ecfdf5; }
            .data-table td { color: #475569; vertical-align: middle; }
            .data-table td strong { color: #0f172a; }
            .pill-group { display: flex; flex-wrap: wrap; gap: 10px; }
            .pill { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 10px 16px; font-size: 0.75rem; font-weight: 700; border: 1px solid transparent; transition: background-color 0.25s ease, color 0.25s ease; }
            .pill.teal { background: #effcf6; color: #0f766e; border-color: #0f766e; }
            .pill.teal:hover { background: #0f766e; color: #ffffff; }
            .pill.yellow { background: #fffbeb; color: #92400e; border-color: #fbbf24; }
            .pill.yellow:hover { background: #fbbf24; color: #0f172a; }
            .empty-state { text-align: center; color: #64748b; padding: 40px 0; }
            @media (max-width: 900px) {
                .page-header { padding: 28px 22px; }
                .panel-banner { padding: 24px 22px; }
                .panel-body { padding: 24px 22px 28px; }
                .stats-row { grid-template-columns: 1fr; }
                .page-shell { padding: 24px 18px; }
            }
        </style>
    </head>
    <body>
        @include('components.notification')

        <div class="page-shell">
            <header class="page-header">
                <div>
                    <div class="eyebrow">Produk Panel</div>
                    <h1>Tabel Data Produk</h1>
                    <p>Kelola semua produk dengan tampilan modern, ringkas, dan mudah dioperasikan.</p>
                </div>
                <div class="header-actions">
                    <a href="{{ route('produk.create') }}" class="button-primary">Tambah Produk</a>
                </div>
            </header>

            <section class="panel">
                <div class="panel-banner">
                    <div>
                        <div class="panel-title">Data Produk</div>
                        <div class="panel-subtitle">Lihat semua produk yang tersedia dan atur stok dengan cepat.</div>
                    </div>
                    <div class="panel-chip">Interaktif · Produk · Modern</div>
                </div>
                <div class="panel-body">
                    <div class="stats-row">
                        <div class="stat-card">
                            <p>Total produk</p>
                            <p>{{ isset($produks) ? count($produks) : 0 }}</p>
                        </div>
                        <div class="stat-card">
                            <p>Status stok</p>
                            <p>Terupdate</p>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Gambar</th>
                                    <th>Jenis</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($produks) && $produks->count())
                                    @foreach($produks as $index => $produk)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><strong>{{ $produk->nama_produk ?? '-' }}</strong></td>
                                            <td>
                                                @if($produk->gambar)
                                                    <img src="{{ asset('uploads/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" style="max-width:100px; height:auto; border-radius:12px; object-fit:cover;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $produk->jenis->nama_jenis ?? ($produk->id_jenis ?? '-') }}</td>
                                            <td>{{ $produk->deskripsi ?? '-' }}</td>
                                            <td>
                                                <div class="pill-group">
                                                    <a href="{{ route('produk.edit', $produk->id ?? '#') }}" class="pill teal">Edit</a>
                                                    <form action="{{ route('produk.destroy', $produk->id ?? '#') }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="pill yellow" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="empty-state">Belum ada data produk. Klik tombol "Tambah Produk" untuk mulai menambahkan.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="footer-actions" style="margin-top: 22px; display: flex; justify-content: flex-start;">
                        <a href="{{ route('dashboard.index') }}" class="button-secondary">Kembali ke Dashboard</a>
                    </div>
                </div>
            </section>
        </div>
    </body>
</html>
