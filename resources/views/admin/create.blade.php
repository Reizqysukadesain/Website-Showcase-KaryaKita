<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Data Admin</title>
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8fbfb; color: #102a43; min-height: 100vh; }
            a { color: inherit; text-decoration: none; }
            .page-shell { max-width: 900px; margin: 0 auto; padding: 32px 24px; }
            .page-header { background: rgba(255,255,255,0.96); border: 1px solid #d8e3e7; border-radius: 28px; padding: 30px; box-shadow: 0 22px 60px rgba(15,23,42,0.08); margin-bottom: 28px; }
            .page-header .eyebrow { font-size: 0.8rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: #0f766e; }
            .page-header h1 { font-size: clamp(2rem, 2.5vw, 2.8rem); margin-top: 8px; }
            .page-header p { color: #475569; margin-top: 12px; line-height: 1.75; }
            .panel { background: #ffffff; border-radius: 28px; border: 1px solid #d8e3e7; box-shadow: 0 20px 80px rgba(15,23,42,0.08); overflow: hidden; }
            .panel-banner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 18px; padding: 28px 32px; background: linear-gradient(90deg, #d8f7ef, #a7f3d0 45%, #fff9c2); }
            .panel-banner .panel-title { font-size: 1.5rem; font-weight: 700; color: #0f3349; }
            .panel-banner .panel-subtitle { color: #334155; font-size: 0.98rem; margin-top: 6px; }
            .button-yellow { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 14px 24px; background: linear-gradient(135deg, #fde047, #facc15); color: #0f172a; font-weight: 700; box-shadow: 0 14px 30px rgba(253, 215, 53, 0.18); transition: transform 0.25s ease, background-color 0.25s ease; }
            .button-yellow:hover { transform: translateY(-2px); background: linear-gradient(135deg, #facc15, #f7c948); }
            .panel-body { padding: 30px 32px 34px; }
            .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; margin-bottom: 22px; }
            .form-group { display: flex; flex-direction: column; gap: 10px; }
            .form-group label { font-size: 0.95rem; font-weight: 600; color: #334155; }
            .form-control { width: 100%; border: 1px solid #cbd5e1; border-radius: 22px; background: #f8fafc; padding: 14px 16px; color: #0f172a; font-size: 0.98rem; transition: border-color 0.2s ease, box-shadow 0.2s ease; }
            .form-control:focus { outline: none; border-color: #0f766e; box-shadow: 0 0 0 6px rgba(15, 118, 110, 0.12); }
            .form-control textarea { min-height: 140px; resize: vertical; }
            .form-actions { display: flex; flex-wrap: wrap; gap: 14px; justify-content: flex-end; margin-top: 6px; }
            .button-secondary { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 14px 24px; background: #ffffff; color: #334155; border: 1px solid #cbd5e1; font-weight: 700; transition: transform 0.25s ease, border-color 0.25s ease, color 0.25s ease; }
            .button-secondary:hover { transform: translateY(-2px); border-color: #0f766e; color: #0f766e; }
            .button-primary { display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; padding: 14px 24px; background: linear-gradient(135deg, #0f766e, #115e59); color: #ffffff; font-weight: 700; box-shadow: 0 16px 28px rgba(15, 118, 110, 0.18); transition: transform 0.25s ease, background-color 0.25s ease; }
            .button-primary:hover { transform: translateY(-2px); background: linear-gradient(135deg, #115e59, #0f6260); }
            @media (max-width: 860px) {
                .page-shell { padding: 24px 18px; }
                .panel-banner { padding: 24px 22px; }
                .panel-body { padding: 24px 22px 28px; }
                .form-grid { grid-template-columns: 1fr; }
            }
        </style>
    </head>
    <body>
        @include('components.notification')

        <div class="page-shell">
            <header class="page-header">
                <div>
                    <div class="eyebrow">Admin Panel</div>
                    <h1>Form Tambah Data Admin</h1>
                    <p>Masukkan informasi dasar admin baru dengan desain modern dan konsisten.</p>
                </div>
            </header>

            <section class="panel">
                <div class="panel-banner">
                    <div>
                        <div class="panel-title">Form Admin Baru</div>
                        <div class="panel-subtitle">Data admin yang rapi dan cepat</div>
                    </div>
                    <a href="{{ route('admin.index') }}" class="button-yellow">Kembali ke Index</a>
                </div>

                <div class="panel-body">
                    <form action="{{ route('admin.store') }}" method="POST" class="grid gap-6">
                        @csrf
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input id="username" type="text" name="username" placeholder="Masukkan nama admin" class="form-control" />
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" class="form-control" />
                            </div>
                        </div>
                        <div class="form-actions">
                            <a href="{{ route('admin.index') }}" class="button-secondary">Batal</a>
                            <button type="submit" class="button-primary">Simpan Admin</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </body>
</html>
