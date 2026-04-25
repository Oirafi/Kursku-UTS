<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KursKu - Exchange Rate App')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #0a0a0f;
            --surface:  #111118;
            --card:     #16161f;
            --border:   #2a2a3a;
            --accent:   #f0c040;
            --accent2:  #40c0f0;
            --text:     #e8e8f0;
            --muted:    #8888aa;
            --success:  #40e0a0;
            --danger:   #f06060;
            --warning:  #f0a040;
            --radius:   12px;
            --font-display: 'Syne', sans-serif;
            --font-mono: 'DM Mono', monospace;
            --font-body: 'DM Sans', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* ─── NAV ─── */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 2rem;
            border-bottom: 1px solid var(--border);
            background: rgba(10,10,15,0.85);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-logo {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: -0.03em;
        }

        .nav-logo span { color: var(--accent2); }

        .nav-links { display: flex; gap: 0.5rem; align-items: center; }

        .nav-links a {
            font-family: var(--font-mono);
            font-size: 0.8rem;
            color: var(--muted);
            text-decoration: none;
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
            border: 1px solid transparent;
            transition: all 0.2s;
            letter-spacing: 0.05em;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--accent);
            border-color: var(--accent);
            background: rgba(240,192,64,0.08);
        }

        .nav-divider {
            width: 1px;
            height: 20px;
            background: var(--border);
            margin: 0 0.4rem;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-family: var(--font-mono);
            font-size: 0.75rem;
            color: var(--muted);
        }

        .nav-user-name {
            color: var(--accent2);
            font-weight: 500;
        }

        .btn-nav-auth {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            padding: 0.4rem 1rem;
            border-radius: 6px;
            border: 1px solid var(--accent);
            background: rgba(240,192,64,0.1);
            color: var(--accent);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.05em;
        }

        .btn-nav-auth:hover {
            background: var(--accent);
            color: var(--bg);
        }

        /* ─── CONTAINER ─── */
        .container { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }

        /* ─── HERO ─── */
        .hero {
            text-align: center;
            padding: 3rem 0 2rem;
        }

        .hero-tag {
            display: inline-block;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            letter-spacing: 0.15em;
            color: var(--accent2);
            background: rgba(64,192,240,0.1);
            border: 1px solid rgba(64,192,240,0.25);
            padding: 0.3rem 0.8rem;
            border-radius: 100px;
            margin-bottom: 1.2rem;
            text-transform: uppercase;
        }

        .hero h1 {
            font-family: var(--font-display);
            font-size: clamp(2.2rem, 6vw, 3.6rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.04em;
            margin-bottom: 1rem;
        }

        .hero h1 em {
            font-style: normal;
            color: var(--accent);
        }

        .hero p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 460px;
            margin: 0 auto;
        }

        /* ─── CARD ─── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2rem;
        }

        .card-title {
            font-family: var(--font-display);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .card-title::before {
            content: '';
            display: block;
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--accent);
        }

        /* ─── FORM ─── */
        .form-group { margin-bottom: 1.2rem; }

        label {
            display: block;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            color: var(--muted);
            text-transform: uppercase;
            margin-bottom: 0.45rem;
        }

        input[type="number"],
        input[type="email"],
        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: var(--font-mono);
            font-size: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            appearance: none;
        }

        input[type="number"]:focus,
        input[type="email"]:focus,
        input[type="text"]:focus,
        input[type="password"]:focus,
        select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240,192,64,0.12);
        }

        select option { background: var(--surface); }

        .form-row {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 1rem;
            align-items: end;
        }

        .swap-btn {
            background: rgba(240,192,64,0.12);
            border: 1px solid var(--accent);
            color: var(--accent);
            width: 44px; height: 44px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1rem;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .swap-btn:hover {
            background: var(--accent);
            color: var(--bg);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.04em;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--accent);
            color: var(--bg);
            width: 100%;
            justify-content: center;
            margin-top: 0.5rem;
        }

        .btn-primary:hover {
            background: #f5d060;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(240,192,64,0.25);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
        }

        .btn-outline:hover {
            border-color: var(--accent2);
            color: var(--accent2);
        }

        .btn-danger {
            background: rgba(240,96,96,0.12);
            border: 1px solid rgba(240,96,96,0.4);
            color: var(--danger);
        }

        .btn-danger:hover {
            background: var(--danger);
            color: var(--bg);
        }

        .btn-success {
            background: var(--success);
            color: var(--bg);
            width: 100%;
            justify-content: center;
            margin-top: 0.5rem;
        }

        .btn-success:hover {
            background: #60f0b8;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(64,224,160,0.25);
        }

        /* ─── RESULT BOX ─── */
        .result-box {
            background: linear-gradient(135deg, rgba(64,192,240,0.08) 0%, rgba(240,192,64,0.08) 100%);
            border: 1px solid rgba(64,192,240,0.3);
            border-radius: var(--radius);
            padding: 2rem;
            margin: 1.5rem 0;
            text-align: center;
        }

        .result-amount {
            font-family: var(--font-display);
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            color: var(--accent2);
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }

        .result-detail {
            font-family: var(--font-mono);
            font-size: 0.8rem;
            color: var(--muted);
        }

        .result-rate {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-family: var(--font-mono);
            font-size: 0.78rem;
            color: var(--success);
            background: rgba(64,224,160,0.1);
            border: 1px solid rgba(64,224,160,0.2);
            padding: 0.25rem 0.7rem;
            border-radius: 100px;
            margin-top: 0.75rem;
        }

        /* ─── ALERT ─── */
        .alert {
            padding: 0.9rem 1.2rem;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 1.5rem;
            font-family: var(--font-mono);
        }

        .alert-error {
            background: rgba(240,96,96,0.1);
            border: 1px solid rgba(240,96,96,0.3);
            color: var(--danger);
        }

        .alert-success {
            background: rgba(64,224,160,0.1);
            border: 1px solid rgba(64,224,160,0.3);
            color: var(--success);
        }

        /* ─── TABLE ─── */
        .table-wrap {
            overflow-x: auto;
            border-radius: var(--radius);
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-family: var(--font-mono);
            font-size: 0.85rem;
        }

        thead th {
            background: var(--surface);
            padding: 0.9rem 1.2rem;
            text-align: left;
            color: var(--muted);
            font-size: 0.72rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid rgba(42,42,58,0.5);
            transition: background 0.15s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(240,192,64,0.04); }

        tbody td { padding: 0.8rem 1.2rem; }

        .currency-code {
            font-weight: 500;
            color: var(--accent);
        }

        .rate-value { color: var(--text); }

        /* ─── FILTER BAR ─── */
        .filter-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-bar input {
            flex: 1;
            min-width: 200px;
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: var(--font-mono);
            font-size: 0.88rem;
            padding: 0.65rem 1rem;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s;
        }

        .filter-bar input:focus { border-color: var(--accent); }

        /* ─── BADGE ─── */
        .badge {
            display: inline-block;
            font-family: var(--font-mono);
            font-size: 0.7rem;
            padding: 0.2rem 0.6rem;
            border-radius: 100px;
            letter-spacing: 0.05em;
        }

        .badge-blue {
            background: rgba(64,192,240,0.15);
            color: var(--accent2);
            border: 1px solid rgba(64,192,240,0.25);
        }

        .badge-success {
            background: rgba(64,224,160,0.12);
            color: var(--success);
            border: 1px solid rgba(64,224,160,0.25);
        }

        .badge-warning {
            background: rgba(240,160,64,0.12);
            color: var(--warning);
            border: 1px solid rgba(240,160,64,0.25);
        }

        .badge-danger {
            background: rgba(240,96,96,0.12);
            color: var(--danger);
            border: 1px solid rgba(240,96,96,0.25);
        }

        /* ─── CURRENCY RATE CARDS ─── */
        .rate-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .rate-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
        }

        .rate-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            opacity: 0;
            transition: opacity 0.2s;
        }

        .rate-card:hover {
            border-color: rgba(240,192,64,0.35);
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }

        .rate-card:hover::before { opacity: 1; }

        .rate-card-currency {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--accent);
            letter-spacing: -0.02em;
        }

        .rate-card-label {
            font-family: var(--font-mono);
            font-size: 0.68rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 0.1rem;
            margin-bottom: 1rem;
        }

        .rate-card-value {
            font-family: var(--font-mono);
            font-size: 0.88rem;
            color: var(--text);
            margin-bottom: 0.25rem;
        }

        .rate-card-value span {
            color: var(--muted);
            font-size: 0.75rem;
        }

        .rate-card-buy-btn {
            display: block;
            text-align: center;
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background: rgba(240,192,64,0.1);
            border: 1px solid rgba(240,192,64,0.3);
            color: var(--accent);
            border-radius: 6px;
            font-family: var(--font-mono);
            font-size: 0.75rem;
            font-weight: 500;
            text-decoration: none;
            letter-spacing: 0.05em;
            transition: all 0.2s;
        }

        .rate-card-buy-btn:hover {
            background: var(--accent);
            color: var(--bg);
            border-color: var(--accent);
        }

        /* ─── GRID LAYOUT ─── */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        @media (max-width: 700px) { .two-col { grid-template-columns: 1fr; } }

        /* ─── DIVIDER ─── */
        .divider { border: none; border-top: 1px solid var(--border); margin: 2rem 0; }

        /* ─── AUTH FORM ─── */
        .auth-wrap {
            max-width: 440px;
            margin: 3rem auto;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-header h1 {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }

        .auth-header p {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-family: var(--font-mono);
            font-size: 0.78rem;
            color: var(--muted);
        }

        .auth-footer a {
            color: var(--accent2);
            text-decoration: none;
        }

        .auth-footer a:hover { text-decoration: underline; }

        /* ─── SUMMARY BOX ─── */
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(42,42,58,0.5);
            font-family: var(--font-mono);
            font-size: 0.85rem;
        }

        .summary-row:last-child { border-bottom: none; }

        .summary-label { color: var(--muted); }
        .summary-value { color: var(--text); font-weight: 500; }
        .summary-value.highlight { color: var(--accent); font-size: 1.1rem; }

        /* ─── STATUS PAGE ─── */
        .status-icon {
            font-size: 4rem;
            text-align: center;
            margin-bottom: 1rem;
        }

        /* ─── FOOTER ─── */
        footer {
            text-align: center;
            padding: 2rem;
            font-family: var(--font-mono);
            font-size: 0.72rem;
            color: var(--muted);
            border-top: 1px solid var(--border);
            margin-top: 3rem;
        }

        footer a { color: var(--accent); text-decoration: none; }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .animate { animation: fadeUp 0.4s ease both; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        /* ─── UPDATED TAG ─── */
        .updated-tag {
            font-family: var(--font-mono);
            font-size: 0.7rem;
            color: var(--muted);
            text-align: center;
            margin-top: 1rem;
        }

        .dot-live {
            display: inline-block;
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--success);
            margin-right: 0.4rem;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        /* ─── INPUT ERROR ─── */
        .input-error {
            color: var(--danger);
            font-family: var(--font-mono);
            font-size: 0.72rem;
            margin-top: 0.35rem;
        }

        /* ─── PAGE SECTION TITLE ─── */
        .section-title {
            font-family: var(--font-display);
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .section-sub {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            color: var(--muted);
            margin-bottom: 1.25rem;
        }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ route('currency.index') }}" class="nav-logo">Kurs<span>Ku</span></a>
    <div class="nav-links">
        <a href="{{ route('currency.index') }}" class="{{ request()->routeIs('currency.index') ? 'active' : '' }}">Konversi</a>
        <a href="{{ route('currency.rates') }}" class="{{ request()->routeIs('currency.rates') ? 'active' : '' }}">Tabel Kurs</a>

        @auth
            <div class="nav-divider"></div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <div class="nav-user">
                <span>👤</span>
                <span class="nav-user-name">{{ Auth::user()->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="btn-nav-auth" style="background:transparent; border-color:rgba(240,96,96,0.4); color:var(--danger);">
                    Keluar
                </button>
            </form>
        @else
            <div class="nav-divider"></div>
            <a href="{{ route('login') }}" class="btn-nav-auth" style="border-color:var(--border); background:transparent; color:var(--muted);">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="btn-nav-auth">Daftar</a>
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('error'))
        <div class="alert alert-error animate">⚠ {{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success animate">✓ {{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<footer>
    Data kurs dari <a href="https://open.er-api.com" target="_blank">ExchangeRate-API</a> · Diperbarui setiap jam
    <br><br>
    Dibuat untuk Tugas Individu IEA - Raffi Faza Fadhlan Prasetya
</footer>

@stack('scripts')
</body>
</html>