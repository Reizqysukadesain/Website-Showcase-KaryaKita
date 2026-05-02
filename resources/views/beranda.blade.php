<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KaryaKita | Creative Showcase</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        :root {
            --bg-dark: #040b16;
            --surface: rgba(10, 21, 40, 0.93);
            --surface-strong: rgba(8, 17, 31, 0.98);
            --accent: #53c3b7;
            --accent-soft: #7ee6d3;
            --text: #f8fbff;
            --muted: #9bb4d4;
            --gold: #f8d25c;
            --shadow: 0 30px 90px rgba(0, 0, 0, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
        }

        html {
            background: radial-gradient(circle at top left, rgba(83, 195, 183, 0.14), transparent 18%),
                        radial-gradient(circle at bottom right, rgba(248, 210, 92, 0.1), transparent 16%),
                        #020612;
        }

        body {
            min-height: 100vh;
            color: var(--text);
            background: transparent;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .promo-banner {
            position: sticky;
            top: 0;
            z-index: 3000;
            background: linear-gradient(135deg, rgba(83, 195, 183, 0.98), rgba(255, 215, 92, 0.94));
            color: #081525;
            text-align: center;
            padding: 0.95rem 1.5rem;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            backdrop-filter: blur(12px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 2500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 6%;
            background: rgba(4, 10, 25, 0.82);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(18px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.28);
        }

        .logo {
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .logo span {
            color: var(--accent);
        }

        nav ul {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        nav ul li a {
            color: var(--text);
            font-weight: 600;
            transition: color 0.25s ease, transform 0.25s ease;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 2500;
        }

        .sidebar-overlay.visible {
            opacity: 1;
            visibility: visible;
        }

        .hamburger-btn {
            position: fixed;
            top: 18px;
            left: 18px;
            z-index: 2600;
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 14px;
            background: rgba(4, 10, 25, 0.88);
            cursor: pointer;
            display: grid;
            place-items: center;
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.22);
        }

        .hamburger-btn span {
            display: block;
            width: 18px;
            height: 2.5px;
            background: var(--text);
            border-radius: 999px;
            transition: transform 0.25s ease;
        }

        .hamburger-btn span + span {
            margin-top: 4px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: min(320px, 90vw);
            height: 100vh;
            padding: 2rem 1.5rem;
            background: rgba(4, 10, 25, 0.98);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transform: translateX(-110%);
            transition: transform 0.35s ease;
            z-index: 2700;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-title {
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.24em;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .sidebar-close {
            border: none;
            background: transparent;
            color: var(--text);
            font-size: 1.75rem;
            cursor: pointer;
        }

        .sidebar-user {
            color: var(--text);
            font-size: 1.1rem;
            line-height: 1.7;
        }

        .sidebar-note {
            color: rgba(255, 255, 255, 0.78);
            line-height: 1.8;
            font-size: 0.95rem;
        }

        .sidebar-link,
        .sidebar-button {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            padding: 0 1rem;
            height: 40px;
            font-size: 0.95rem;
            line-height: 1;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.08);
            color: var(--text);
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            margin-bottom: 0;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.03);
        }
        .sidebar-body {
            display: flex;
            flex-direction: column;
            gap: 0;
            flex: 1;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .sidebar-footer {
            margin-top: auto;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
            margin: 0.25rem 0 0.5rem;
        }

        .sidebar-link:hover,
        .sidebar-button:hover {
            background: rgba(83, 195, 183, 0.18);
            transform: translateX(1px);
            color: white;
            border-color: rgba(83, 195, 183, 0.45);
        }

        .sidebar-link.primary,
        .sidebar-button.primary {
            background: rgba(35, 197, 154, 0.18);
            border-color: rgba(35, 197, 154, 0.35);
            color: #d7fff1;
        }

        .sidebar-link.primary:hover,
        .sidebar-button.primary:hover {
            background: rgba(35, 197, 154, 0.32);
            color: #fff;
        }

        .sidebar-button {
            cursor: pointer;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
            margin: 0.25rem 0 1rem;
        }

        nav ul li a:hover {
            color: var(--accent);
            transform: translateY(-1px);
        }

        .flash-message {
            position: fixed;
            top: 78px;
            left: 1.25rem;
            right: 1.25rem;
            max-width: 420px;
            margin: 0 auto;
            z-index: 2800;
            background: rgba(83, 195, 183, 0.18);
            color: #f8fbff;
            border: 1px solid rgba(83, 195, 183, 0.35);
            padding: 1rem 1.2rem;
            border-radius: 18px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.2);
        }

        nav ul li a:hover {
            color: var(--accent);
            transform: translateY(-1px);
        }

        .btn-main {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 2rem;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--accent), var(--accent-soft));
            color: #081525;
            font-weight: 700;
            box-shadow: 0 18px 45px rgba(83, 195, 183, 0.22);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 55px rgba(83, 195, 183, 0.3);
        }

        .banner-slider {
            position: relative;
            margin: 0 auto;
            max-width: 1180px;
            padding: 2rem 0 4rem;
        }

        .slider-wrapper {
            overflow: hidden;
            border-radius: 30px;
            box-shadow: 0 35px 80px rgba(0, 0, 0, 0.18);
            position: relative;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .slider-track {
            display: flex;
            transition: transform 0.7s ease;
            will-change: transform;
        }

        .slide {
            min-width: 100%;
            position: relative;
            color: white;
            display: grid;
            place-items: center;
            min-height: 470px;
        }

        .slide::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(4, 10, 25, 0.1), rgba(4, 10, 25, 0.75));
            pointer-events: none;
        }

        .slide-image {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
        }

        .slide-copy {
            position: relative;
            z-index: 2;
            max-width: 720px;
            padding: 2rem 3rem;
            text-align: left;
        }

        .slide-copy span {
            display: inline-flex;
            margin-bottom: 1rem;
            padding: 0.75rem 1.25rem;
            border-radius: 999px;
            background: rgba(83, 195, 183, 0.16);
            color: var(--accent);
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .slide-copy h2 {
            font-size: clamp(2.6rem, 4vw, 4.4rem);
            margin-bottom: 1rem;
            line-height: 1.02;
        }

        .slide-copy p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1rem;
            line-height: 1.8;
            max-width: 42rem;
            margin-bottom: 2rem;
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 54px;
            height: 54px;
            border-radius: 50%;
            border: none;
            background: rgba(3, 22, 40, 0.72);
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
            display: grid;
            place-items: center;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.25);
            transition: transform 0.2s ease, background 0.2s ease;
            z-index: 3;
        }

        .slider-btn:hover {
            transform: translateY(-50%) scale(1.05);
            background: rgba(83, 195, 183, 0.9);
        }

        .slider-btn.prev { left: 18px; }
        .slider-btn.next { right: 18px; }

        .slider-dots {
            position: absolute;
            left: 50%;
            bottom: 18px;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 3;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.45);
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .slider-dot.active {
            background: rgba(255, 255, 255, 0.95);
            transform: scale(1.15);
        }

        .hero {
            min-height: 90vh;
            padding: 4rem 6%;
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, rgba(6, 17, 40, 0.94), rgba(4, 10, 25, 0.98)),
                        url('https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 18% 24%, rgba(83, 195, 183, 0.16), transparent 18%),
                        radial-gradient(circle at 80% 18%, rgba(255, 215, 92, 0.12), transparent 14%);
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            width: min(1180px, 100%);
            display: grid;
            gap: 2rem;
        }

        .hero-copy {
            max-width: 680px;
        }

        .hero-copy p {
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: var(--accent);
            font-size: 0.9rem;
            margin-bottom: 1.3rem;
        }

        .hero-copy h1 {
            font-size: clamp(3rem, 5vw, 5rem);
            line-height: 0.98;
            letter-spacing: -0.04em;
            margin-bottom: 1.5rem;
        }

        .hero-copy h1 span {
            color: var(--gold);
        }

        .hero-copy p.description {
            max-width: 44rem;
            color: var(--muted);
            font-size: 1.03rem;
            line-height: 1.85;
            margin-bottom: 2.2rem;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2.8rem;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 2rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: var(--text);
            transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        .btn-secondary:hover {
            background: rgba(83, 195, 183, 0.12);
            color: var(--accent);
            transform: translateY(-2px);
        }

        .hero-highlight {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 26px;
            padding: 1.6rem;
            box-shadow: var(--shadow);
            transition: transform 0.35s ease, border-color 0.35s ease;
        }

        .hero-card:hover {
            transform: translateY(-8px);
            border-color: rgba(83, 195, 183, 0.3);
        }

        .hero-card span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.8rem;
            height: 2.8rem;
            border-radius: 18px;
            background: rgba(83, 195, 183, 0.18);
            color: var(--accent);
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .hero-card h3 {
            font-size: 1.08rem;
            margin-bottom: 0.75rem;
        }

        .hero-card p {
            color: var(--muted);
            line-height: 1.85;
            font-size: 0.96rem;
        }

        .showcase {
            padding: 8rem 6rem 6rem;
            position: relative;
        }

        .showcase::before {
            content: '';
            position: absolute;
            top: 20px;
            right: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(83, 195, 183, 0.14);
            filter: blur(28px);
            pointer-events: none;
        }

        .section-title {
            max-width: 720px;
            margin-bottom: 3.5rem;
        }

        .section-title p {
            color: var(--accent);
            font-size: 0.86rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            margin-bottom: 0.9rem;
        }

        .section-title h2 {
            font-size: clamp(2.5rem, 4vw, 3.4rem);
            line-height: 1.05;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(280px, 1fr));
            gap: 2rem;
            justify-items: center;
        }

        .card {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.18);
            transition: transform 0.35s ease, border-color 0.35s ease;
            width: 100%;
            max-width: 360px;
            display: flex;
            flex-direction: column;
        }

        .card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(83, 195, 183, 0.16), transparent 24%),
                        radial-gradient(circle at bottom right, rgba(255, 215, 92, 0.12), transparent 18%);
            opacity: 0.8;
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-10px);
            border-color: rgba(83, 195, 183, 0.28);
        }

        .card-img {
            height: 220px;
            overflow: hidden;
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
        }

        .card:hover .card-img img {
            transform: scale(1.12) rotate(0.5deg);
        }

        .card-body {
            position: relative;
            z-index: 1;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .tag {
            display: inline-flex;
            width: auto;
            max-width: max-content;
            align-self: flex-start;
            white-space: nowrap;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            background: rgba(83, 195, 183, 0.14);
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .card-body h3 {
            margin: 1rem 0 0.9rem;
            font-size: 1.45rem;
            line-height: 1.08;
        }

        .card-body p {
            color: var(--muted);
            line-height: 1.85;
            margin-bottom: 2rem;
            font-size: 0.96rem;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: auto;
        }

        .price {
            font-weight: 800;
            color: var(--accent);
            font-size: 1.15rem;
        }

        .card-link {
            color: var(--text);
            font-weight: 700;
            transition: transform 0.25s ease, color 0.25s ease;
        }

        .card-link:hover {
            color: var(--accent);
            transform: translateX(4px);
        }

        .contact-section {
            padding: 6rem 0 3rem;
            background: linear-gradient(180deg, rgba(5,14,30,0.95) 0%, rgba(4,10,25,0.98) 100%);
        }

        .contact-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .contact-head {
            text-align: center;
            margin-bottom: 2rem;
        }

        .contact-head p {
            margin: 0;
            color: var(--accent);
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .contact-head h2 {
            margin: 0.85rem auto 0;
            max-width: 720px;
            color: var(--text);
            font-size: clamp(2rem, 3vw, 2.8rem);
            line-height: 1.05;
        }

        .support-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 24px;
        }

        .support-card,
        .support-panel {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.18);
        }

        .support-card h3,
        .support-panel h3 {
            margin: 0 0 1rem;
            color: var(--text);
            font-size: 1.35rem;
        }

        .support-card p,
        .support-panel p {
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 1.4rem;
        }

        .support-list {
            display: grid;
            gap: 14px;
            margin-top: 1rem;
        }

        .support-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .support-item span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(52, 211, 153, 0.18);
            color: #d4f7e8;
            font-weight: 700;
            flex-shrink: 0;
        }

        .support-item div {
            min-width: 0;
        }

        .support-item strong {
            display: block;
            color: var(--text);
            margin-bottom: 0.2rem;
            font-size: 0.96rem;
        }

        .support-item small {
            display: block;
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .support-panel .panel-title {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 1.3rem;
            border-radius: 999px;
            background: rgba(52, 211, 153, 0.14);
            color: #d4f7e8;
            font-weight: 700;
            margin-bottom: 1.8rem;
        }

        .support-panel a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            width: 100%;
            padding: 0 1.5rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #22c55e, #10b981);
            color: white;
            font-weight: 700;
            border: none;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 16px 30px rgba(16, 185, 129, 0.22);
        }

        .support-panel a:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #14b8a6, #0f766e);
        }

        .support-panel small {
            display: block;
            color: var(--muted);
            line-height: 1.8;
            margin-top: 1rem;
        }

        footer {
            padding: 4rem 6rem 3rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        footer p {
            color: var(--muted);
        }

        footer p:first-child {
            font-weight: 800;
            color: var(--text);
            margin-bottom: 0.85rem;
            font-size: 1.1rem;
        }

        @media (max-width: 900px) {
            nav { padding: 1rem 5%; }
            .hero { padding: 3.5rem 5%; }
            .showcase { padding: 6rem 5rem 4.5rem; }
        }

        @media (max-width: 720px) {
            .promo-banner { font-size: 0.75rem; padding: 0.75rem 1rem; }
            nav { flex-wrap: wrap; justify-content: center; }
            nav ul { gap: 1.1rem; flex-wrap: wrap; }
            .hero-copy h1 { font-size: 3.2rem; }
            .hero-actions { flex-direction: column; align-items: stretch; }
            .hero-highlight { grid-template-columns: 1fr; }
            .section-title h2 { font-size: 2.3rem; }
        }

        @media (max-width: 560px) {
            .hero { padding: 3rem 1.5rem 4rem; }
            .hero-copy h1 { font-size: 2.6rem; }
            .card-img { height: 220px; }
            .showcase { padding: 4rem 1.5rem 3rem; }
            footer { padding: 3rem 1.5rem 2rem; }
        }

        .page-loader {
            position: fixed;
            inset: 0;
            width: 100vw;
            min-height: 100vh;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at center, rgba(248, 210, 92, 0.16), transparent 35%), rgba(4, 10, 22, 0.98);
            color: #fff;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.6s ease, visibility 0.6s ease;
            pointer-events: all;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        html.page-loader-skip .page-loader {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .page-loader__content {
            width: 100%;
            height: 100%;
            padding: 0;
            border-radius: 0;
            background: rgba(2, 7, 18, 0.92);
            border: none;
            box-shadow: none;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: none;
        }

        .page-loader__panel {
            width: min(640px, calc(100% - 3rem));
            padding: 2.5rem;
            border-radius: 34px;
            background: rgba(8, 15, 38, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 40px 120px rgba(0, 0, 0, 0.32);
            backdrop-filter: blur(12px);
        }

        .page-loader__title {
            margin-bottom: 0.85rem;
            font-size: clamp(1.95rem, 2.6vw, 2.4rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #f8fbff;
        }

        .page-loader__subtitle {
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.72);
            line-height: 1.8;
            font-size: 0.98rem;
        }

        .page-loader__spinner {
            margin: 0 auto 1.8rem;
            width: 72px;
            height: 72px;
            border-radius: 50%;
            border: 6px solid rgba(255, 255, 255, 0.1);
            border-top-color: #f8d25c;
            border-right-color: #53c3b7;
            animation: loader-spin 1.25s linear infinite;
        }

        @keyframes loader-spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .page-loader__bar {
            width: 100%;
            height: 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06);
        }

        .page-loader__progress {
            width: 0%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #f8d25c 0%, #53c3b7 40%, #45e3cf 100%);
            transition: width 0.35s ease;
        }
    </style>
</head>
<body>

    <script>
        (function () {
            var skipOnLoad = sessionStorage.getItem('pageLoaderSkip') === 'true';
            var navType = 'navigate';
            if (performance.getEntriesByType) {
                var entries = performance.getEntriesByType('navigation');
                if (entries.length) navType = entries[0].type;
            } else if (performance.navigation) {
                navType = performance.navigation.type === 1 ? 'reload' : performance.navigation.type === 2 ? 'back_forward' : 'navigate';
            }

            if (skipOnLoad || navType === 'back_forward') {
                sessionStorage.removeItem('pageLoaderSkip');
                document.documentElement.classList.add('page-loader-skip');
            }
        })();
    </script>

    <div class="page-loader" id="pageLoader" aria-hidden="true">
        <div class="page-loader__content">
            <div class="page-loader__panel">
                <div class="page-loader__spinner" aria-hidden="true"></div>
                <div class="page-loader__title">Selamat Datang di KaryaKita</div>
                <div class="page-loader__subtitle">Memuat sajian kreatif digital dan fisik dengan cepat, rapi, dan penuh gaya.</div>
                <div class="page-loader__bar">
                    <div class="page-loader__progress" id="pageLoaderProgress"></div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="flash-message">{{ session('success') }}</div>
    @endif

    <div class="sidebar-overlay" data-sidebar-overlay></div>
    <button class="hamburger-btn" type="button" data-sidebar-toggle aria-label="Buka menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <aside class="sidebar" data-sidebar>
        <div class="sidebar-header">
            <div class="sidebar-title">Menu</div>
            <button class="sidebar-close" type="button" data-sidebar-close aria-label="Tutup menu">×</button>
        </div>

        <div class="sidebar-body">
            @if(session('admin_id'))
                <div class="sidebar-user">Selamat datang, <strong>{{ session('admin_username') }}</strong></div>
                <p class="sidebar-note">Ini adalah akun admin. Dashboard dan pengelolaan data tersedia di bawah.</p>
                <a class="sidebar-link" href="{{ route('dashboard.index') }}">Dashboard Admin</a>
            @elseif(session('user_id'))
                <div class="sidebar-user">Halo, <strong>{{ session('user_name') }}</strong></div>
                <p class="sidebar-note">Selamat Datang DI KaryaKita!.</p>
            @endif

            <div class="sidebar-divider"></div>
            <div class="sidebar-menu">
                <a class="sidebar-link" href="#koleksi">Koleksi</a>
                <a class="sidebar-link" href="#support">Layanan</a>
            </div>
        </div>

        @if(session('admin_id') || session('user_id'))
            <div class="sidebar-footer">
                <div class="sidebar-divider"></div>
                <form action="{{ session('admin_id') ? route('admin.logout') : route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-button">{{ session('admin_id') ? 'Logout Admin' : 'Logout' }}</button>
                </form>
            </div>
        @endif
    </aside>

    <nav>
        <a href="#" class="logo">Karya<span>Kita.</span></a>
        <ul>
            <li><a href="#">Beranda</a></li>
            <li><a href="#koleksi">Koleksi</a></li>
            <li><a href="#support">Layanan</a></li>
            @if(session('admin_id'))
                <li><a href="{{ route('dashboard.index') }}">Admin</a></li>
            @endif
        </ul>
    </nav>

    <header class="hero">
        <div class="hero-inner">
            <div class="hero-copy">
                <p>Desain Premium • Interaktif • Future-ready</p>
                <h1>Kualitas Terbaik Dalam <span class="text-yellow-400">Kreativitas</span></h1>
                <p class="description">Produk kreatif kami dirancang untuk karya digital maupun fisik, menghadirkan keunikan, estetika, dan fungsi yang memperkaya ruang serta pengalaman Anda.</p>
                <div class="hero-actions">
                    <a href="#koleksi" class="btn-main">Jelajahi Galeri</a>
                    <a href="#support" class="btn-secondary">Hubungi Kami</a>
                </div>
                <div class="hero-highlight">
                    <div class="hero-card">
                        <span>01</span>
                        <h3>Support cepat</h3>
                        <p>Respon cepat untuk setiap permintaan desain, konsultasi, dan kustomisasi produk.</p>
                    </div>
                    <div class="hero-card">
                        <span>02</span>
                        <h3>Garansi kualitas</h3>
                        <p>Setiap karya dibuat dengan detail teliti dan bahan premium untuk hasil tahan lama.</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="banner-slider" aria-label="Slider Banner Promosi">
        <div class="slider-wrapper">
            <div class="slider-track" data-slider-track>
                @foreach($banners as $banner)
                    @php
                        $imageUrl = filter_var($banner->image, FILTER_VALIDATE_URL)
                            ? $banner->image
                            : asset('uploads/banners/' . $banner->image);
                    @endphp
                    <article class="slide">
                        <div class="slide-image" style="background-image: url('{{ $imageUrl }}');"></div>
                        <div class="slide-copy">
                            <span>Promosi Kreatif</span>
                            <h2>{{ $banner->title }}</h2>
                            <p>{{ $banner->subtitle }}</p>
                            <a href="{{ $banner->button_url ?: '#koleksi' }}" class="btn-main">{{ $banner->button_text ?: 'Jelajahi Sekarang' }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
        <button class="slider-btn prev" type="button" data-slider-prev>&lsaquo;</button>
        <button class="slider-btn next" type="button" data-slider-next>&rsaquo;</button>
        <div class="slider-dots" data-slider-dots></div>
    </section>

    <section id="koleksi" class="showcase">
        <div class="section-title">
            <p>Terbaru</p>
            <h2>Karya Eksklusif</h2>
        </div>

        <div class="grid">
            @forelse($produks as $produk)
                @php
                    $imageUrl = filter_var($produk->gambar, FILTER_VALIDATE_URL)
                        ? $produk->gambar
                        : asset('uploads/' . $produk->gambar);
                @endphp
                <div class="card">
                    <div class="card-img">
                        <img src="{{ $imageUrl }}" alt="{{ $produk->nama_produk }}">
                    </div>
                    <div class="card-body">
                        <span class="tag">{{ $produk->jenis->nama_jenis ?? 'Produk Kreatif' }}</span>
                        <h3>{{ $produk->nama_produk }}</h3>
                        <p>{{ $produk->deskripsi ?? 'Deskripsi produk belum tersedia.' }}</p>
                        <div class="card-footer">
                            <a href="{{ route('produk.show', $produk->id) }}" class="card-link">Detail →</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem;">
                    <div class="card-body" style="padding: 0;">
                        <h3>Tidak ada produk tersedia saat ini.</h3>
                        <p style="color: var(--muted); margin-top: 0.75rem;">Tambahkan produk baru melalui dashboard untuk menampilkan di beranda.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section id="support" class="contact-section">
        <div class="contact-wrapper">
            <div class="contact-head">
                <p>Hubungi Kami</p>
                <h2>Butuh bantuan atau ingin pesan produk di atas?</h2>
            </div>
            <div class="support-grid">
                <div class="support-card">
                    <h3>Layanan Support KaryaKita</h3>
                    <p>Kami siap membantu Anda dengan konsultasi desain, pemesanan custom, dan pertanyaan seputar produk. Silakan pilih cara yang paling nyaman untuk menghubungi tim support kami.</p>

                    <div class="support-list">
                        <div class="support-item">
                            <span>01</span>
                            <div>
                                <strong>Email Support</strong>
                                <small>support@karyakita.id</small>
                            </div>
                        </div>
                        <div class="support-item">
                            <span>02</span>
                            <div>
                                <strong>WhatsApp</strong>
                                <small>+62 838-0813-3278</small>
                            </div>
                        </div>
                        <div class="support-item">
                            <span>03</span>
                            <div>
                                <strong>Jam Operasional</strong>
                                <small>Senin sampai Jumat, 08.00 - 17.00 WIB</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="support-panel">
                    <div class="panel-title">Kontak Cepat</div>
                    <p>Tekan tombol di bawah untuk membuka chat WhatsApp langsung, atau kirim email detail ke tim kami. Kami akan merespon secepat mungkin.</p>
                    <a href="https://wa.me/6283808133278" target="_blank">Hubungi via WhatsApp</a>
                    <small>Jika ingin response lebih cepat, gunakan WhatsApp. Alternatifnya, kirim email dengan detail pesanan.</small>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>KaryaKita.</p>
        <p>&copy; 2026 KaryaKita. All rights reserved.</p>
    </footer>

    <script>
        const track = document.querySelector('[data-slider-track]');
        const slides = Array.from(track.querySelectorAll('.slide'));
        const prevButton = document.querySelector('[data-slider-prev]');
        const nextButton = document.querySelector('[data-slider-next]');
        const dotsContainer = document.querySelector('[data-slider-dots]');
        let currentIndex = 0;

        function updateSlider(index) {
            if (!slides.length) return;
            const width = slides[0].getBoundingClientRect().width;
            track.style.transform = `translateX(-${index * width}px)`;
            dotsContainer.querySelectorAll('.slider-dot').forEach((dot, dotIndex) => {
                dot.classList.toggle('active', dotIndex === index);
            });
        }

        function createDots() {
            slides.forEach((_, index) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'slider-dot';
                dot.addEventListener('click', () => {
                    currentIndex = index;
                    updateSlider(currentIndex);
                });
                dotsContainer.appendChild(dot);
            });
        }

        prevButton.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateSlider(currentIndex);
        });

        nextButton.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSlider(currentIndex);
        });

        window.addEventListener('resize', () => updateSlider(currentIndex));

        createDots();
        updateSlider(0);

        const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
        const sidebarClose = document.querySelector('[data-sidebar-close]');
        const sidebar = document.querySelector('[data-sidebar]');
        const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');

        function setSidebarOpen(value) {
            if (!sidebar || !sidebarOverlay) return;
            sidebar.classList.toggle('open', value);
            sidebarOverlay.classList.toggle('visible', value);
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => setSidebarOpen(true));
        }

        if (sidebarClose) {
            sidebarClose.addEventListener('click', () => setSidebarOpen(false));
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => setSidebarOpen(false));
        }

        var flashMessage = document.querySelector('.flash-message');
        if (flashMessage) {
            setTimeout(function () {
                flashMessage.style.transition = 'opacity 0.4s ease';
                flashMessage.style.opacity = '0';
                setTimeout(function () {
                    flashMessage.style.display = 'none';
                }, 400);
            }, 2000);
        }

        var pageLoader = document.getElementById('pageLoader');
        var pageLoaderProgress = document.getElementById('pageLoaderProgress');
        var skipLoader = sessionStorage.getItem('pageLoaderSkip') === 'true';
        var navigationEntries = performance.getEntriesByType && performance.getEntriesByType('navigation');
        var navigationType = navigationEntries && navigationEntries[0] ? navigationEntries[0].type : (performance.navigation && performance.navigation.type === 1 ? 'reload' : (performance.navigation && performance.navigation.type === 2 ? 'back_forward' : 'navigate'));

        if (pageLoader && pageLoaderProgress) {
            if ((skipLoader && navigationType !== 'reload') || navigationType === 'back_forward') {
                pageLoaderProgress.style.width = '100%';
                pageLoader.classList.add('hidden');
                sessionStorage.removeItem('pageLoaderSkip');
            } else {
                sessionStorage.removeItem('pageLoaderSkip');
                var loadProgress = 0;
                pageLoaderProgress.style.width = '0%';
                var progressInterval = setInterval(function () {
                    if (loadProgress >= 88) return;
                    loadProgress = Math.min(loadProgress + 0.8 + Math.random() * 1.6, 88);
                    pageLoaderProgress.style.width = loadProgress + '%';
                }, 240);

                window.addEventListener('load', function () {
                    clearInterval(progressInterval);
                    pageLoaderProgress.style.width = '100%';
                    setTimeout(function () {
                        pageLoader.classList.add('hidden');
                    }, 320);
                });
            }
        }

        document.addEventListener('click', function (event) {
            var anchor = event.target.closest('a');
            if (!anchor || anchor.target || anchor.hasAttribute('download')) return;
            if (anchor.hostname !== location.hostname) return;
            if (anchor.href.indexOf('mailto:') === 0 || anchor.href.indexOf('tel:') === 0) return;
            if (anchor.hash && anchor.pathname === location.pathname && anchor.search === location.search) return;
            sessionStorage.setItem('pageLoaderSkip', 'true');
        });
    </script>
</body>
</html>
