<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | KaryaKita</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            min-height: 100%;
            background: radial-gradient(circle at top left, #53c3b7 10%, transparent 18%),
                        radial-gradient(circle at bottom right, #f8d25c 10%, transparent 18%),
                        #040b16;
            color: #f8fbff;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            display: grid;
            place-items: center;
            padding: 32px;
        }

        .login-shell {
            width: min(520px, 100%);
            padding: 2.75rem;
            border-radius: 30px;
            background: rgba(6, 17, 40, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 35px 90px rgba(0, 0, 0, 0.3);
        }

        .login-shell h1 {
            font-size: 2.35rem;
            margin-bottom: 1rem;
            letter-spacing: -0.04em;
        }

        .login-shell p {
            color: #9bb4d4;
            margin-bottom: 1.8rem;
            line-height: 1.8;
        }

        .login-form {
            display: grid;
            gap: 1.25rem;
        }

        .login-form label {
            display: block;
            color: #c9d7ef;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .login-form input {
            width: 100%;
            padding: 14px 18px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.05);
            color: #f8fbff;
            outline: none;
            transition: border-color 0.25s ease, background 0.25s ease;
        }

        .login-form input:focus {
            border-color: rgba(83, 195, 183, 0.8);
            background: rgba(255, 255, 255, 0.08);
        }

        .login-form button {
            padding: 14px 18px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, #53c3b7, #f8d25c);
            color: #081525;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .login-form button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 45px rgba(83, 195, 183, 0.22);
        }

        .notice {
            padding: 16px 18px;
            border-radius: 18px;
            background: rgba(248, 210, 92, 0.14);
            color: #f8fbff;
            border: 1px solid rgba(248, 210, 92, 0.25);
        }

        .footer-link {
            display: inline-flex;
            margin-top: 1rem;
            color: #53c3b7;
            text-decoration: none;
            font-weight: 600;
        }

        .google-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 14px 18px;
            border-radius: 18px;
            background: #ffffff;
            color: #111827;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .google-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.12);
        }

        .login-errors {
            color: #fecaca;
            font-size: 0.95rem;
            background: rgba(248, 210, 92, 0.1);
            padding: 12px 14px;
            border-radius: 16px;
            border: 1px solid rgba(254, 202, 202, 0.3);
        }

        .field-note {
            color: #9bb4d4;
            font-size: 0.87rem;
        }

        @media (max-width: 620px) {
            body {
                padding: 18px;
            }

            .login-shell {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <h1>Login Admin KaryaKita</h1>
        <p class="field-note">Login hanya dapat diakses oleh admin melalui URL <strong>/karyakitaadmin</strong>.</p>

        @if(session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="login-errors">
                <ul style="margin:0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="login-form" action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div>
                <label for="identifier">Username / Email</label>
                <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" placeholder="Masukkan username atau email" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit">Masuk</button>
        </form>

        <div style="margin: 1.25rem 0; text-align: center; color: #9bb4d4;">atau</div>

        <a href="{{ route('google.redirect') }}" class="login-form google-button">
            <svg width="20" height="20" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg" style="margin-right: 10px; vertical-align: middle;">
                <path fill="#4285f4" d="M533.5 278.4c0-17.4-1.6-34.2-4.6-50.4H272.1v95.5h146.6c-6.3 34-25.6 62.9-54.6 82.1v68h88.2c51.5-47.4 81.2-117.3 81.2-195.2z"/>
                <path fill="#34a853" d="M272.1 544.3c73.8 0 135.8-24.4 181-66.3l-88.2-68c-24.5 16.5-55.8 26.3-92.8 26.3-71.1 0-131.4-47.9-153.1-112.3h-89.9v70.5c45.6 90.2 139.7 150.8 243 150.8z"/>
                <path fill="#fbbc04" d="M119 324.5c-10.2-30.5-10.2-63.4 0-93.9v-70.5H29.1c-40.8 81.1-40.8 176.4 0 257.5l89.9-70.5z"/>
                <path fill="#ea4335" d="M272.1 107.7c39.9 0 75.8 13.7 104 40.7l78.1-78.1C404.2 24.5 344.9 0 272.1 0 169.1 0 75 60.6 29.4 150.8l89.9 70.5c21.7-64.4 82-112.3 153-112.3z"/>
            </svg>
            Masuk dengan Google
        </a>

        <a class="footer-link" href="{{ route('beranda.index') }}">Kembali ke Beranda</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var notice = document.querySelector('.notice');
            if (notice) {
                setTimeout(function () {
                    notice.style.transition = 'opacity 0.4s ease';
                    notice.style.opacity = '0';
                    setTimeout(function () {
                        notice.style.display = 'none';
                    }, 400);
                }, 2000);
            }
        });
    </script>
</body>
</html>
