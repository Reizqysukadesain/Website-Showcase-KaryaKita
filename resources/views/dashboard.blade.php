<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f2f1 0%, #ffffff 50%, #fff9c4 100%);
            min-height: 100vh;
            padding: 24px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            animation: fadeInDown 0.5s ease-out;
        }

        .header-content h1 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(to right, #00897b, #fdd835);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 4px;
        }

        .header-content p {
            color: #666;
            font-size: 0.95rem;
        }

        .btn-home {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(to right, #00897b, #00796b);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 137, 123, 0.3);
            transition: all 0.3s ease;
        }

        .btn-home:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 137, 123, 0.4);
        }

        .btn-home:active {
            transform: scale(0.95);
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            animation: fadeInUp 0.4s ease-out backwards;
            position: relative;
            overflow: hidden;
        }

        .card:nth-child(1) { animation-delay: 0s; }
        .card:nth-child(2) { animation-delay: 0.05s; }
        .card:nth-child(3) { animation-delay: 0.1s; }
        .card:nth-child(4) { animation-delay: 0.15s; }

        .card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .card.teal .card-icon {
            background: linear-gradient(135deg, #26a69a, #00897b);
            box-shadow: 0 4px 12px rgba(38, 166, 154, 0.3);
        }

        .card.yellow .card-icon {
            background: linear-gradient(135deg, #ffeb3b, #fdd835);
            box-shadow: 0 4px 12px rgba(253, 216, 53, 0.3);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .card:hover .card-icon {
            transform: scale(1.1) rotate(360deg);
        }

        .card-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .card-count {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 4px;
        }

        .card-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #555;
        }

        .card-bar {
            height: 4px;
            background: linear-gradient(to right, #26a69a, #00897b);
            border-radius: 2px;
            margin-top: 12px;
            width: 0;
            transition: width 0.5s ease;
        }

        .card.yellow .card-bar {
            background: linear-gradient(to right, #ffeb3b, #fdd835);
        }

        .card:hover .card-bar {
            width: 100%;
        }

        .stats-section {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-out 0.4s backwards;
        }

        .stats-section h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: scale(1.02);
        }

        .stat-item.teal {
            background: linear-gradient(135deg, #e0f2f1, #b2dfdb);
        }

        .stat-item.yellow {
            background: linear-gradient(135deg, #fff9c4, #fff59d);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .card-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .card-link:hover .card {
            transform: translateY(-6px) scale(1.02);
        }

        .admin-greeting {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.12);
            color: #064e3b;
            font-weight: 700;
            font-size: 0.95rem;
            border: 1px solid rgba(16, 185, 129, 0.18);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4);
            margin-top: 10px;
        }

        .alert-success {
            margin-bottom: 24px;
            padding: 14px 18px;
            border-radius: 14px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.08);
            animation: fadeIn 0.35s ease;
        }

        .stat-item.teal .stat-icon {
            background: linear-gradient(135deg, #26a69a, #00897b);
        }

        .stat-item.yellow .stat-icon {
            background: linear-gradient(135deg, #ffeb3b, #fdd835);
        }

        .stat-pulse {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }

        .stat-content p:first-child {
            font-size: 1.25rem;
            font-weight: 700;
            color: #333;
        }

        .stat-content p:last-child {
            font-size: 0.75rem;
            color: #666;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.8);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.5;
                transform: scale(1.2);
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }

            .header-content h1 {
                font-size: 1.5rem;
            }

            .cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h1>Dashboard Admin</h1>
                <p>Kelola sistem dengan mudah</p>
            </div>
            @if(session('admin_username'))
                <div class="admin-greeting">Halo, <strong>{{ session('admin_username') }}</strong></div>
            @endif
            <a href="{{ route('beranda.index')}}">
            <button class="btn-home">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                <span>Kembali ke Beranda</span>
            </button>
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <!-- Cards Grid -->
        <div class="cards-grid">
            <!-- Admin Card -->
            <a href="{{ route('admin.index') }}" class="card-link">
            <div class="card teal">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>

                <div class="card-count">{{ $adminCount }}</div>
                <div class="card-title">Admin</div>
                <div class="card-bar"></div>
            </div>
</a>
            <!-- Data Produk Card -->
            <a href="{{ route('produk.index') }}" class="card-link">
            <div class="card yellow">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line>
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                </div>
                <div class="card-count">{{ $produkCount }}</div>
                <div class="card-title">Data Produk</div>
                <div class="card-bar"></div>
            </div>
        </a>

            <!-- Jenis Card -->
            <a href="{{ route('jenis.index') }}" class="card-link">
            <div class="card teal">
                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                </div>
                <div class="card-count">{{ $jenisCount }}</div>
                <div class="card-title">Jenis</div>
                <div class="card-bar"></div>
            </div>
        </a>

            <!-- Banner Iklan Card -->
            <a href="{{ route('banner.index') }}" class="card-link">
                <div class="card yellow">
                    <div class="card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                    </div>
                    <div class="card-count">{{ $bannerCount }}</div>
                    <div class="card-title">Banner Iklan</div>
                    <div class="card-bar"></div>
                </div>
            </a>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <h3>Ringkasan Aktivitas</h3>
            <p class="stats-description">Data Yang Baru Saja DItambahkan</p>
            <br>
            <div class="stats-grid">
                <!-- Latest Produk -->
                <div class="stat-item teal">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9l6 4 6-4"></path>
                            <rect x="3" y="5" width="18" height="14" rx="2" ry="2"></rect>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.3rem;">{{ $latestProduk ? substr($latestProduk->nama_produk, 0, 20) . (strlen($latestProduk->nama_produk) > 20 ? '...' : '') : 'Tidak ada' }}</p>
                        <p style="font-size: 0.8rem; opacity: 0.8;">Produk Terbaru</p>
                        @if($latestProduk)
                            <p style="font-size: 0.75rem; opacity: 0.7; margin-top: 0.4rem;">{{ $latestProduk->created_at ? $latestProduk->created_at->format('d M Y') : 'N/A' }}</p>
                        @endif
                    </div>
                </div>

                <!-- Latest Jenis -->
                <div class="stat-item yellow">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 12h16M4 6h16M4 18h16"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.3rem;">{{ $latestJenis ? substr($latestJenis->nama_jenis, 0, 20) . (strlen($latestJenis->nama_jenis) > 20 ? '...' : '') : 'Tidak ada' }}</p>
                        <p style="font-size: 0.8rem; opacity: 0.8;">Jenis Terbaru</p>
                        @if($latestJenis)
                            <p style="font-size: 0.75rem; opacity: 0.7; margin-top: 0.4rem;">{{ $latestJenis->created_at ? $latestJenis->created_at->format('d M Y') : 'N/A' }}</p>
                        @endif
                    </div>
                </div>

                <!-- Latest Banner -->
                <div class="stat-item teal">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="9" y1="9" x2="15" y2="9"></line>
                            <line x1="9" y1="15" x2="15" y2="15"></line>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.3rem;">{{ $latestBanner ? substr($latestBanner->title, 0, 20) . (strlen($latestBanner->title) > 20 ? '...' : '') : 'Tidak ada' }}</p>
                        <p style="font-size: 0.8rem; opacity: 0.8;">Banner Terbaru</p>
                        @if($latestBanner)
                            <p style="font-size: 0.75rem; opacity: 0.7; margin-top: 0.4rem;">{{ $latestBanner->created_at ? $latestBanner->created_at->format('d M Y') : 'N/A' }}</p>
                        @endif
                    </div>
                </div>

                <!-- Latest Admin -->
                <div class="stat-item yellow">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.3rem;">{{ $latestAdmin ? substr($latestAdmin->username, 0, 20) . (strlen($latestAdmin->username) > 20 ? '...' : '') : 'Tidak ada' }}</p>
                        <p style="font-size: 0.8rem; opacity: 0.8;">Admin Terbaru</p>
                        @if($latestAdmin)
                            <p style="font-size: 0.75rem; opacity: 0.7; margin-top: 0.4rem;">{{ $latestAdmin->created_at ? $latestAdmin->created_at->format('d M Y') : 'N/A' }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function goHome() {
            alert('Navigasi ke Beranda');
            // window.location.href = '/beranda';
        }

        // Add click effects to cards
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('click', function() {
                const title = this.querySelector('.card-title').textContent;
                console.log('Card clicked:', title);
                // Add your navigation logic here
            });
        });

        // Add number counter animation on load
        function animateCount(element, target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toString().includes('.') ? target : Math.floor(target);
                    clearInterval(timer);
                } else {
                    element.textContent = target.toString().includes('.') ? current.toFixed(1) : Math.floor(current);
                }
            }, 20);
        }

        // Animate counters on page load
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.querySelectorAll('.card-count').forEach(counter => {
                    const target = parseInt(counter.textContent);
                    counter.textContent = '0';
                    animateCount(counter, target);
                });
            }, 200);
        });

        document.addEventListener('DOMContentLoaded', function () {
            var successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(function () {
                    successAlert.style.transition = 'opacity 0.4s ease';
                    successAlert.style.opacity = '0';
                    setTimeout(function () {
                        successAlert.remove();
                    }, 400);
                }, 2000);
            }
        });
    </script>
</body>
</html>
