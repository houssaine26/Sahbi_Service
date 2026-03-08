<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sa7bi Service') âDH” Gestion des Services</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f172a; --paper: #f8fafc; --muted: #f1f5f9; --border: #e2e8f0;
            --accent: #6366f1; --accent-hover: #4f46e5; --accent2: #8b5cf6; --green: #10b981;
            --amber: #f59e0b; --red: #ef4444; --slate: #64748b;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--paper); color: var(--ink); min-height: 100vh; font-size: 15px; }
        h1,h2,h3,h4,.font-display { font-family: 'Outfit', sans-serif; }

        /* â”DHâ”DHâ”DH Sidebar â”DHâ”DHâ”DH */
        .sidebar { width: 280px; background: var(--ink); min-height: 100vh; position: fixed; left:0;top:0;bottom:0; display:flex; flex-direction:column; z-index:50; }
        .sidebar-logo { padding: 28px 28px 22px; border-bottom: 1px solid rgba(255,255,255,0.07); }
        .logo-mark { font-family:'Outfit',sans-serif; font-weight:800; font-size:22px; color:#fff; letter-spacing:-0.5px; }
        .logo-mark span { color:var(--accent); }
        .logo-sub { font-size:10px; color:rgba(255,255,255,0.3); letter-spacing:2.5px; text-transform:uppercase; margin-top:3px; }
        .sidebar nav { padding:16px 0; flex:1; overflow-y:auto; }
        .nav-section { padding:0 14px; margin-bottom:6px; }
        .nav-label { font-size:10px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.22); padding:14px 14px 8px; }

        .nav-item {
            display:flex; align-items:center; gap:14px; padding:13px 14px;
            border-radius:10px; color:rgba(255,255,255,0.5); text-decoration:none;
            font-size:14px; font-weight:500; transition:all .15s; margin-bottom:2px;
        }
        .nav-item:hover { background:rgba(255,255,255,0.07); color:#fff; }
        .nav-item.active { background:rgba(99, 102, 241, 0.18); color:#818cf8; }
        .nav-item.active .ni { opacity:1; color:#818cf8; }
        .nav-item:hover .ni { opacity:1; color:#fff; }
        .ni { width:20px; height:20px; flex-shrink:0; opacity:.55; transition:all .15s; }

        /* Quick-action button in nav */
        .nav-action { display:flex; align-items:center; gap:10px; padding:10px 14px 10px 16px; border-radius:8px; background:rgba(255,255,255,0.05); color:rgba(255,255,255,0.5); text-decoration:none; font-size:13px; font-weight:500; transition:all .15s; margin:0 14px 2px; border:1px solid rgba(255,255,255,0.07); }
        .nav-action:hover { background:rgba(99, 102, 241, 0.15); color:#818cf8; border-color:rgba(99, 102, 241, 0.3); }
        .sidebar-footer { padding:18px 28px; border-top:1px solid rgba(255,255,255,0.07); }
        .sidebar-footer p { font-size:11px; color:rgba(255,255,255,0.2); }

        /* â”DHâ”DHâ”DH Main â”DHâ”DHâ”DH */
        .main-wrap { margin-left:280px; min-height:100vh; }
        .topbar { height:68px; background:var(--paper); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 36px; position:sticky; top:0; z-index:40; }
        .topbar-title { font-family:'Outfit',sans-serif; font-size:19px; font-weight:800; color:var(--ink); }
        .avatar { width:38px;height:38px; background:var(--accent); border-radius:50%; display:flex;align-items:center;justify-content:center; font-family:'Outfit',sans-serif; font-weight:800; font-size:15px; color:#fff; }
        .page-content { padding:32px 36px; }

        /* â”DHâ”DHâ”DH Cards â”DHâ”DHâ”DH */
        .card { background:#fff; border:1px solid var(--border); border-radius:14px; overflow:hidden; }
        .card-header { padding:18px 24px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
        .card-title { font-family:'Outfit',sans-serif; font-size:15px; font-weight:700; }
        .card-body { padding:24px; }

        /* â”DHâ”DHâ”DH Stat cards â”DHâ”DHâ”DH */
        .stat-card { background:#fff; border:1px solid var(--border); border-radius:14px; padding:24px; position:relative; overflow:hidden; transition: transform .15s, box-shadow .15s; }
        .stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 32px rgba(0,0,0,0.07); }
        .stat-card::before { content:''; position:absolute; top:0;left:0;right:0; height:4px; }
        .stat-card.c1::before{background:var(--accent);} .stat-card.c2::before{background:var(--accent2);}
        .stat-card.c3::before{background:var(--green);}  .stat-card.c4::before{background:var(--amber);}
        .stat-value { font-family:'Outfit',sans-serif; font-size:38px; font-weight:800; line-height:1; }
        .stat-label { font-size:13px; color:var(--slate); margin-top:5px; }
        .stat-icon { width:48px;height:48px; border-radius:12px; display:flex;align-items:center;justify-content:center; flex-shrink:0; }

        /* â”DHâ”DHâ”DH Table â”DHâ”DHâ”DH */
        .data-table { width:100%; border-collapse:collapse; }
        .data-table th { text-align:left; font-size:11px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase; color:var(--slate); padding:13px 18px; border-bottom:1px solid var(--border); background:var(--muted); }
        .data-table td { padding:15px 18px; font-size:14px; border-bottom:1px solid var(--border); vertical-align:middle; }
        .data-table tr:last-child td { border-bottom:none; }
        .data-table tbody tr:hover td { background:#fdf9f6; }
        .data-table a { color:inherit; text-decoration:none; }

        /* â”DHâ”DHâ”DH Badges â”DHâ”DHâ”DH */
        .badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }
        .badge::before { content:''; width:7px;height:7px; border-radius:50%; }
        .status-ongoing   { background:#dbeafe; color:#1d4ed8; } .status-ongoing::before   { background:#2563eb; }
        .status-completed { background:#dcfce7; color:#166534; } .status-completed::before { background:#16a34a; }
        .status-pending   { background:#fef9c3; color:#854d0e; } .status-pending::before   { background:#d97706; }
        .status-cancelled { background:#fee2e2; color:#991b1b; } .status-cancelled::before { background:#dc2626; }
        .badge-available  { background:#dcfce7; color:#166534; } .badge-available::before  { background:#16a34a; }
        .badge-busy       { background:#fef9c3; color:#854d0e; } .badge-busy::before       { background:#d97706; }
        .badge-unavailable{ background:#fee2e2; color:#991b1b; } .badge-unavailable::before{ background:#dc2626; }

        /* â”DHâ”DHâ”DH Buttons â”DHâ”DHâ”DH */
        .btn { display:inline-flex;align-items:center;gap:8px; padding:10px 18px; border-radius:9px; font-size:14px;font-weight:600; text-decoration:none;cursor:pointer;border:none;transition:all .15s; font-family:inherit; white-space:nowrap; }
        .btn svg { flex-shrink:0; }
        .btn-primary   { background:var(--accent);  color:#fff; }
        .btn-primary:hover { background:var(--accent-hover); transform:translateY(-1px); box-shadow:0 4px 14px rgba(99, 102, 241, 0.35); }
        .btn-secondary { background:var(--accent2); color:#fff; }
        .btn-secondary:hover { background:#1d4ed8; }
        .btn-success   { background:var(--green);   color:#fff; }
        .btn-success:hover { background:#15803d; }
        .btn-outline   { background:#fff; color:var(--ink); border:1.5px solid var(--border); }
        .btn-outline:hover { background:var(--muted); border-color:#c4bdb6; }
        .btn-ghost     { background:transparent; color:var(--slate); }
        .btn-ghost:hover { background:var(--muted); color:var(--ink); }
        .btn-danger    { background:#fef2f2; color:var(--red); border:1.5px solid #fecaca; }
        .btn-danger:hover { background:#fee2e2; }
        .btn-sm        { padding:7px 13px; font-size:13px; border-radius:7px; }
        .btn-lg        { padding:14px 28px; font-size:16px; border-radius:11px; }

        /* â”DHâ”DHâ”DH Icon buttons (large, for old users) â”DHâ”DHâ”DH */
        .icon-btn { display:inline-flex;flex-direction:column;align-items:center;gap:6px; padding:16px 20px; border-radius:12px; font-size:12px;font-weight:600; text-decoration:none;cursor:pointer;border:1.5px solid var(--border);background:#fff;color:var(--slate);transition:all .15s; font-family:inherit; text-align:center; min-width:80px; }
        .icon-btn svg { width:26px;height:26px; }
        .icon-btn:hover { border-color:var(--accent); color:var(--accent); background:#f8fafc; box-shadow:0 4px 12px rgba(99, 102, 241, 0.12); }
        .icon-btn.active { border-color:var(--accent); color:var(--accent); background:#eef2ff; }

        /* â”DHâ”DHâ”DH Forms â”DHâ”DHâ”DH */
        .form-label { display:block; font-size:13px;font-weight:600; color:var(--ink); margin-bottom:7px; }
        .form-hint  { font-size:12px; color:var(--slate); margin-top:5px; }
        .form-input { width:100%;height:44px;padding:0 14px;border:1.5px solid var(--border);border-radius:9px;font-size:14px;font-family:inherit;background:#fff;color:var(--ink);outline:none;transition:border-color .15s,box-shadow .15s; }
        textarea.form-input { height:auto;padding:12px 14px;resize:vertical; }
        select.form-input   { cursor:pointer; appearance:auto; }
        .form-input:focus   { border-color:var(--accent);box-shadow:0 0 0 3px rgba(99, 102, 241, 0.1); }
        .input-error        { border-color:var(--red)!important; }
        .input-error:focus  { box-shadow:0 0 0 3px rgba(220,38,38,0.1)!important; }
        .form-error         { font-size:12px;color:var(--red);margin-top:5px;display:flex;align-items:center;gap:4px; }

        /* â”DHâ”DHâ”DH Filter bar â”DHâ”DHâ”DH */
        .filter-bar { display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:24px; }
        .search-wrap { position:relative; }
        .search-input { height:42px;padding:0 14px 0 42px;border:1.5px solid var(--border);border-radius:9px;font-size:14px;font-family:inherit;background:#fff;width:280px;outline:none;transition:border-color .15s; }
        .search-input:focus { border-color:var(--accent);box-shadow:0 0 0 3px rgba(99, 102, 241, 0.1); }
        .search-icon { position:absolute;left:13px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:var(--slate); }
        .filter-select { height:42px;padding:0 14px;border:1.5px solid var(--border);border-radius:9px;font-size:14px;font-family:inherit;background:#fff;outline:none;cursor:pointer;min-width:160px;transition:border-color .15s; }
        .filter-select:focus { border-color:var(--accent);box-shadow:0 0 0 3px rgba(99, 102, 241, 0.1); }
        .filter-chip { display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:20px;background:var(--muted);color:var(--slate);font-size:13px;font-weight:500;border:1.5px solid var(--border); }
        .filter-chip.on { background:#eef2ff;color:var(--accent);border-color:rgba(99, 102, 241, 0.3); }

        /* â”DHâ”DHâ”DH Misc â”DHâ”DHâ”DH */
        .breadcrumb { display:flex;align-items:center;gap:8px;font-size:13px;color:var(--slate);margin-bottom:24px; }
        .breadcrumb a { color:var(--slate);text-decoration:none; }
        .breadcrumb a:hover { color:var(--ink); }
        .breadcrumb-sep { color:var(--border); }
        .amount { font-family:'Outfit',sans-serif;font-weight:700; }
        .detail-label { font-size:11px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--slate);margin-bottom:5px; }
        .detail-value { font-size:15px;color:var(--ink); }
        .progress { height:7px;background:var(--muted);border-radius:4px;overflow:hidden; }
        .progress-bar { height:100%;border-radius:4px;transition:width .4s; }
        .empty-state { text-align:center;padding:64px 20px;color:var(--slate); }
        .empty-state .empty-icon { width:64px;height:64px;margin:0 auto 16px;opacity:.25; }
        .empty-state h3 { font-family:'Outfit',sans-serif;font-size:18px;color:var(--ink);margin-bottom:8px; }
        .empty-state p { font-size:14px; }
        .divider { height:1px;background:var(--border);margin:20px 0; }

        /* Pagination */
        .pagination { display:flex;align-items:center;gap:4px; }
        .page-link { display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:7px;font-size:13px;text-decoration:none;color:var(--slate);border:1.5px solid var(--border);background:#fff;transition:all .15s; }
        .page-link:hover,.page-link.active { background:var(--ink);color:#fff;border-color:var(--ink); }
        .page-link.disabled { opacity:.35;pointer-events:none; }

        /* Section title with icon */
        .section-head { display:flex;align-items:center;gap:12px;margin-bottom:20px; }
        .section-head-icon { width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }

        /* Specialty tag */
        .spec-tag { display:inline-block;padding:3px 10px;background:#eff6ff;color:#1d4ed8;border-radius:6px;font-size:12px;font-weight:600; }

        @media(max-width:900px){
            .sidebar{transform:translateX(-100%);}
            .main-wrap{margin-left:0;}
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-mark">Sa7bi<span>Service</span></div>
        <div class="logo-sub">Gestion des Missions</div>
    </div>

    <nav>
        <div class="nav-section">
            <div class="nav-label">Navigation</div>

            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="ni" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                Tableau de bord
            </a>

            @if(Auth::user() && Auth::user()->role === 'admin')
            <a href="{{ route('clients.index') }}" class="nav-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                <svg class="ni" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                Clients
            </a>

            <a href="{{ route('prestataires.index') }}" class="nav-item {{ request()->routeIs('prestataires.*') ? 'active' : '' }}">
                <svg class="ni" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    <line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/>
                </svg>
                Prestataires
            </a>
            @endif

            <a href="{{ route('services.index') }}" class="nav-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
                <svg class="ni" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/>
                </svg>
                Missions
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">CrÃ©er</div>
            @if(Auth::user()->role === 'client' || Auth::user()->role === 'admin')
            <a href="{{ route('services.create') }}" class="nav-action">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
                Nouvelle mission
            </a>
            @endif

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('clients.create') }}" class="nav-action" style="margin-top:6px;">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
                Nouveau client
            </a>
            <a href="{{ route('prestataires.create') }}" class="nav-action" style="margin-top:6px;">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
                Nouveau prestataire
            </a>
            @endif
        </div>
    </nav>

    <div class="sidebar-footer">
        <p>Sa7bi Service v2.0</p>
        <p style="margin-top:2px;">Â© 2024 Tous droits rÃ©servÃ©s</p>
    </div>
</aside>

<div class="main-wrap">
    <header class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div style="display:flex;align-items:center;gap:14px;">
            @if(Auth::user() && (Auth::user()->role === 'client' || Auth::user()->role === 'admin'))
            <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Nouvelle mission
            </a>
            @endif
            
            @auth
            <div style="display:flex;align-items:center;gap:10px; margin-left: 10px;">
                <div style="font-size: 14px; font-weight: 600; color: var(--slate);">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</div>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" style="padding: 5px 10px;">DÃ©connexion</button>
                </form>
            </div>
            @endauth
        </div>
    </header>

    <main class="page-content">

        @if(session('success'))
        <div style="display:flex;align-items:center;gap:12px;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:11px;padding:14px 18px;margin-bottom:24px;font-size:14px;color:#166534;" id="fl-ok">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2.5" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('fl-ok').remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#16a34a;font-size:22px;line-height:1;">&times;</button>
        </div>
        @endif

        @if(session('error'))
        <div style="display:flex;align-items:center;gap:12px;background:#fef2f2;border:1.5px solid #fecaca;border-radius:11px;padding:14px 18px;margin-bottom:24px;font-size:14px;color:#991b1b;" id="fl-err">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#dc2626" stroke-width="2.5" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
            <span>{{ session('error') }}</span>
            <button onclick="document.getElementById('fl-err').remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#dc2626;font-size:22px;line-height:1;">&times;</button>
        </div>
        @endif

        @yield('content')
    </main>
</div>

</body>
</html>

