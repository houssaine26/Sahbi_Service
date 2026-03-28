<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sa7bi Service') }} — @yield('title', 'Authentification')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #0f172a; --paper: #f8fafc; --muted: #f1f5f9; --border: #e2e8f0;
            --accent: #6366f1; --accent-hover: #4f46e5; --accent2: #8b5cf6;
            --green: #10b981; --red: #ef4444; --slate: #64748b;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--ink);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── Left brand panel ── */
        .auth-brand {
            width: 420px;
            flex-shrink: 0;
            background: linear-gradient(160deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 44px;
            position: relative;
            overflow: hidden;
        }
        .auth-brand::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99,102,241,0.25) 0%, transparent 70%);
            top: -80px; right: -100px;
        }
        .auth-brand::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(139,92,246,0.18) 0%, transparent 70%);
            bottom: 40px; left: -60px;
        }

        .brand-logo { position: relative; z-index: 1; }
        .logo-mark { font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 26px; color: #fff; letter-spacing: -0.5px; }
        .logo-mark span { color: var(--accent); }
        .logo-sub { font-size: 11px; color: rgba(255,255,255,0.3); letter-spacing: 2.5px; text-transform: uppercase; margin-top: 4px; }

        .brand-body { position: relative; z-index: 1; }
        .brand-tagline { font-family: 'Outfit', sans-serif; font-size: 32px; font-weight: 800; color: #fff; line-height: 1.2; margin-bottom: 16px; }
        .brand-tagline span { color: #a5b4fc; }
        .brand-desc { font-size: 14px; color: rgba(255,255,255,0.45); line-height: 1.7; }

        .brand-features { display: flex; flex-direction: column; gap: 12px; position: relative; z-index: 1; }
        .brand-feature { display: flex; align-items: center; gap: 12px; }
        .brand-feature-icon { width: 34px; height: 34px; border-radius: 9px; background: rgba(99,102,241,0.2); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .brand-feature-icon svg { width: 16px; height: 16px; color: #a5b4fc; }
        .brand-feature-text { font-size: 13px; color: rgba(255,255,255,0.55); font-weight: 500; }

        /* ── Right form area ── */
        .auth-form-area {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--paper);
            padding: 48px 32px;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
        }
        .auth-card-title {
            font-family: 'Outfit', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 6px;
        }
        .auth-card-sub {
            font-size: 14px;
            color: var(--slate);
            margin-bottom: 32px;
        }

        /* Form elements matching the app style */
        .auth-form-group { margin-bottom: 20px; }
        .auth-label { display: block; font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 7px; }
        .auth-input {
            width: 100%; height: 46px; padding: 0 14px;
            border: 1.5px solid var(--border); border-radius: 10px;
            font-size: 14px; font-family: 'Inter', sans-serif;
            background: #fff; color: var(--ink); outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        textarea.auth-input { height: auto; padding: 12px 14px; resize: vertical; }
        select.auth-input { cursor: pointer; appearance: auto; }
        .auth-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        .auth-input.is-error { border-color: var(--red); }
        .auth-input.is-error:focus { box-shadow: 0 0 0 3px rgba(239,68,68,0.1); }
        .auth-error { font-size: 12px; color: var(--red); margin-top: 5px; display: flex; align-items: center; gap: 4px; }

        /* Buttons */
        .auth-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px 20px; border-radius: 10px; font-size: 14px; font-weight: 600;
            font-family: 'Inter', sans-serif; cursor: pointer; border: none;
            text-decoration: none; transition: all .15s; white-space: nowrap;
        }
        .auth-btn-primary { background: var(--accent); color: #fff; width: 100%; }
        .auth-btn-primary:hover { background: var(--accent-hover); transform: translateY(-1px); box-shadow: 0 4px 18px rgba(99,102,241,0.35); }
        .auth-btn-ghost { background: transparent; color: var(--accent); border: 1.5px solid rgba(99,102,241,0.3); }
        .auth-btn-ghost:hover { background: #eef2ff; }

        /* Divider */
        .auth-divider { display: flex; align-items: center; gap: 12px; margin: 24px 0; }
        .auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .auth-divider span { font-size: 12px; color: var(--slate); font-weight: 500; }

        /* Remember me / checkbox */
        .auth-check-row { display: flex; align-items: center; gap: 10px; }
        .auth-check-row input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--accent); border-radius: 4px; cursor: pointer; }
        .auth-check-row label { font-size: 13px; color: var(--slate); cursor: pointer; }

        /* Link */
        .auth-link { color: var(--accent); text-decoration: none; font-weight: 600; font-size: 13px; }
        .auth-link:hover { color: var(--accent-hover); text-decoration: underline; }

        /* Flash / alert */
        .auth-alert { display: flex; align-items: flex-start; gap: 10px; padding: 13px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }
        .auth-alert-info { background: #eff6ff; border: 1.5px solid #bfdbfe; color: #1d4ed8; }
        .auth-alert-success { background: #f0fdf4; border: 1.5px solid #bbf7d0; color: #166534; }
        .auth-alert-error { background: #fef2f2; border: 1.5px solid #fecaca; color: #991b1b; }

        /* Bottom link row */
        .auth-footer-row { display: flex; align-items: center; justify-content: space-between; margin-top: 24px; flex-wrap: wrap; gap: 10px; }

        @media (max-width: 768px) {
            .auth-brand { display: none; }
            .auth-form-area { padding: 32px 20px; }
        }
    </style>
</head>
<body>

    <div class="auth-brand">
        <div class="brand-logo">
            <div class="logo-mark">Sa7bi<span>Service</span></div>
            <div class="logo-sub">Gestion des Missions</div>
        </div>

        <div class="brand-body">
            <div class="brand-tagline">Gérez vos<br><span>missions</span> en toute<br>simplicité.</div>
            <p class="brand-desc">Connectez clients et prestataires sur une plateforme centralisée, moderne et efficace.</p>
        </div>

        <div class="brand-features">
            <div class="brand-feature">
                <div class="brand-feature-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <span class="brand-feature-text">Suivi des missions en temps réel</span>
            </div>
            <div class="brand-feature">
                <div class="brand-feature-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
                <span class="brand-feature-text">Gestion unifiée clients & prestataires</span>
            </div>
            <div class="brand-feature">
                <div class="brand-feature-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                </div>
                <span class="brand-feature-text">Tableau de bord analytique</span>
            </div>
        </div>
    </div>

    <div class="auth-form-area">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
