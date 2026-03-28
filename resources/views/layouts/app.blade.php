<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sa7bi Service') — Gestion des Services</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1e293b; 
            --paper: rgba(255, 255, 255, 0.45); 
            --muted: rgba(255, 255, 255, 0.6); 
            --border: rgba(255, 255, 255, 0.5);
            --accent: #6366f1; 
            --accent-hover: #4f46e5; 
            --accent2: #8b5cf6; 
            --green: #10b981;
            --amber: #f59e0b; 
            --red: #ef4444; 
            --slate: #64748b;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #fafaf9;
            background-image: 
                radial-gradient(circle at 10% 10%, rgba(253, 230, 138, 0.4), transparent 40%),
                radial-gradient(circle at 90% 10%, rgba(191, 219, 254, 0.4), transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(221, 214, 254, 0.4), transparent 40%),
                radial-gradient(circle at 10% 90%, rgba(254, 205, 211, 0.4), transparent 40%);
            background-attachment: fixed;
            color: var(--ink); 
            min-height: 100vh; 
            font-size: 15px; 
        }
        h1,h2,h3,h4,.font-display { font-family: 'Outfit', sans-serif; }

        /* ─── Sidebar ─── */
        .sidebar { 
            width: 280px; 
            background: rgba(255, 255, 255, 0.5); 
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-right: 1px solid rgba(255, 255, 255, 0.6);
            min-height: 100vh; 
            position: fixed; left:0;top:0;bottom:0; 
            display:flex; flex-direction:column; z-index:50; 
            box-shadow: 4px 0 24px rgba(0,0,0,0.02);
        }
        .sidebar-logo { padding: 28px 28px 22px; border-bottom: 1px solid rgba(0,0,0,0.04); }
        .logo-mark { font-family:'Outfit',sans-serif; font-weight:800; font-size:22px; color:var(--ink); letter-spacing:-0.5px; }
        .logo-mark span { color:var(--accent); }
        .logo-sub { font-size:10px; color:var(--slate); letter-spacing:2.5px; text-transform:uppercase; margin-top:3px; }
        .sidebar nav { padding:16px 0; flex:1; overflow-y:auto; }
        .nav-section { padding:0 14px; margin-bottom:6px; }
        .nav-label { font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:#94a3b8; padding:14px 14px 8px; }

        .nav-item {
            display:flex; align-items:center; gap:14px; padding:13px 14px;
            border-radius:12px; color:#475569; text-decoration:none;
            font-size:14px; font-weight:600; transition:all .2s; margin-bottom:2px;
        }
        .nav-item:hover { background:rgba(255,255,255,0.8); color:var(--ink); box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
        .nav-item.active { background:#fff; color:var(--accent); box-shadow: 0 4px 16px rgba(99, 102, 241, 0.1); }
        .nav-item.active .ni { opacity:1; color:var(--accent); }
        .nav-item:hover .ni { opacity:1; color:var(--accent); }
        .ni { width:20px; height:20px; flex-shrink:0; opacity:.55; transition:all .2s; }

        /* Quick-action button in nav */
        .nav-action { display:flex; align-items:center; gap:10px; padding:10px 14px 10px 16px; border-radius:10px; background:rgba(255,255,255,0.7); color:#475569; text-decoration:none; font-size:13px; font-weight:600; transition:all .2s; margin:0 14px 2px; border:1px solid rgba(255,255,255,0.8); box-shadow: 0 2px 8px rgba(0,0,0,0.02); }
        .nav-action:hover { background:#fff; color:var(--accent); border-color:#fff; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.08); }
        .sidebar-footer { padding:18px 28px; border-top:1px solid rgba(0,0,0,0.04); }
        .sidebar-footer p { font-size:11px; color:var(--slate); }

        /* ─── Main ─── */
        .main-wrap { margin-left:280px; min-height:100vh; }
        .topbar { height:76px; background:rgba(255,255,255,0.4); backdrop-filter:blur(24px); -webkit-backdrop-filter:blur(24px); border-bottom:1px solid rgba(255,255,255,0.5); display:flex; align-items:center; justify-content:space-between; padding:0 36px; position:sticky; top:0; z-index:40; }
        .topbar-title { font-family:'Outfit',sans-serif; font-size:20px; font-weight:800; color:var(--ink); }
        .avatar { width:38px;height:38px; background:linear-gradient(135deg, var(--accent), var(--accent2)); border-radius:50%; display:flex;align-items:center;justify-content:center; font-family:'Outfit',sans-serif; font-weight:800; font-size:15px; color:#fff; box-shadow: 0 4px 12px rgba(99,102,241,0.25); border: 2px solid #fff; }
        .page-content { padding:36px; }

        /* ─── Cards ─── */
        .card { background:rgba(255,255,255,0.65); backdrop-filter:blur(16px); -webkit-backdrop-filter:blur(16px); border:1px solid #fff; border-radius:20px; overflow:hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.04); }
        .card-header { padding:20px 24px; border-bottom:1px solid rgba(255,255,255,0.6); display:flex; align-items:center; justify-content:space-between; }
        .card-title { font-family:'Outfit',sans-serif; font-size:17px; font-weight:800; color:var(--ink); }
        .card-body { padding:24px; }

        /* ─── Stat cards ─── */
        .stat-card { background:rgba(255,255,255,0.7); backdrop-filter:blur(12px); border:1px solid #fff; border-radius:20px; padding:24px; position:relative; overflow:hidden; transition: transform .2s, box-shadow .2s; box-shadow: 0 8px 24px rgba(0,0,0,0.03); }
        .stat-card:hover { transform:translateY(-3px); box-shadow:0 12px 40px rgba(0,0,0,0.08); }
        .stat-card::before { content:''; position:absolute; top:0;left:0;right:0; height:4px; }
        .stat-card.c1::before{background:var(--accent);} .stat-card.c2::before{background:var(--accent2);}
        .stat-card.c3::before{background:var(--green);}  .stat-card.c4::before{background:var(--amber);}
        .stat-value { font-family:'Outfit',sans-serif; font-size:38px; font-weight:800; line-height:1; color:var(--ink); }
        .stat-label { font-size:13px; color:var(--slate); margin-top:5px; font-weight:600; }
        .stat-icon { width:48px;height:48px; border-radius:14px; display:flex;align-items:center;justify-content:center; flex-shrink:0; background:#fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        /* ─── Table ─── */
        .data-table { width:100%; border-collapse:collapse; }
        .data-table th { text-align:left; font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:var(--slate); padding:16px 20px; border-bottom:1px solid rgba(255,255,255,0.8); background:rgba(255,255,255,0.4); }
        .data-table td { padding:16px 20px; font-size:14px; border-bottom:1px solid rgba(255,255,255,0.6); vertical-align:middle; transition: background .2s; }
        .data-table tr:last-child td { border-bottom:none; }
        .data-table tbody tr:hover td { background:rgba(255,255,255,0.8); }
        .data-table a { color:inherit; text-decoration:none; }

        /* ─── Badges ─── */
        .badge { display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:20px; font-size:12px; font-weight:700; box-shadow: 0 2px 8px rgba(0,0,0,0.02); }
        .badge::before { content:''; width:6px;height:6px; border-radius:50%; }
        .status-ongoing   { background:linear-gradient(135deg, #e0e7ff, #c7d2fe); color:#4f46e5; } .status-ongoing::before   { background:#4f46e5; }
        .status-completed { background:linear-gradient(135deg, #dcfce7, #bbf7d0); color:#166534; } .status-completed::before { background:#16a34a; }
        .status-pending   { background:linear-gradient(135deg, #fef3c7, #fde68a); color:#b45309; } .status-pending::before   { background:#d97706; }
        .status-cancelled { background:linear-gradient(135deg, #fee2e2, #fecaca); color:#b91c1c; } .status-cancelled::before { background:#dc2626; }
        .badge-available  { background:linear-gradient(135deg, #dcfce7, #bbf7d0); color:#166534; } .badge-available::before  { background:#16a34a; }
        .badge-busy       { background:linear-gradient(135deg, #fef3c7, #fde68a); color:#b45309; } .badge-busy::before       { background:#d97706; }
        .badge-unavailable{ background:linear-gradient(135deg, #fee2e2, #fecaca); color:#b91c1c; } .badge-unavailable::before{ background:#dc2626; }

        /* ─── Buttons ─── */
        .btn { display:inline-flex;align-items:center;justify-content:center;gap:8px; padding:12px 22px; border-radius:12px; font-size:14px;font-weight:700; text-decoration:none;cursor:pointer;border:none;transition:all .2s; font-family:inherit; white-space:nowrap; }
        .btn svg { flex-shrink:0; }
        .btn-primary   { background:linear-gradient(135deg, var(--accent), var(--accent2)); color:#fff; box-shadow: 0 4px 16px rgba(99,102,241,0.25); }
        .btn-primary:hover { transform:translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,0.35); }
        .btn-secondary { background:var(--ink); color:#fff; }
        .btn-secondary:hover { background:#334155; transform:translateY(-2px); }
        .btn-success   { background:linear-gradient(135deg, #10b981, #059669); color:#fff; }
        .btn-success:hover { transform:translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.3); }
        .btn-outline   { background:rgba(255,255,255,0.7); color:var(--ink); border:1.5px solid rgba(255,255,255,0.8); backdrop-filter:blur(8px); }
        .btn-outline:hover { background:#fff; border-color:#fff; box-shadow:0 4px 16px rgba(0,0,0,0.05); }
        .btn-ghost     { background:transparent; color:var(--slate); }
        .btn-ghost:hover { background:rgba(255,255,255,0.8); color:var(--ink); }
        .btn-danger    { background:#fef2f2; color:var(--red); border:1.5px solid #fecaca; }
        .btn-danger:hover { background:#fee2e2; }
        .btn-sm        { padding:8px 16px; font-size:13px; border-radius:10px; }
        .btn-lg        { padding:16px 32px; font-size:16px; border-radius:14px; }

        /* ─── Icon buttons (large, for old users) ─── */
        .icon-btn { display:inline-flex;flex-direction:column;align-items:center;gap:8px; padding:20px 24px; border-radius:18px; font-size:13px;font-weight:700; text-decoration:none;cursor:pointer;border:1px solid #fff;background:rgba(255,255,255,0.65);color:var(--slate);transition:all .2s; font-family:inherit; text-align:center; min-width:90px; backdrop-filter:blur(12px); box-shadow:0 6px 20px rgba(0,0,0,0.03); }
        .icon-btn svg { width:28px;height:28px; transition:transform .2s; }
        .icon-btn:hover { border-color:var(--accent); color:var(--accent); background:#fff; transform:translateY(-3px); box-shadow:0 12px 32px rgba(99, 102, 241, 0.15); }
        .icon-btn:hover svg { transform:scale(1.1); }
        .icon-btn.active { border-color:var(--accent); color:var(--accent); background:#fff; }

        /* ─── Forms ─── */
        .form-label { display:block; font-size:13px;font-weight:700; color:var(--ink); margin-bottom:8px; }
        .form-hint  { font-size:12px; color:var(--slate); margin-top:6px; }
        .form-input { width:100%;height:48px;padding:0 16px;border:1px solid rgba(255,255,255,0.8);border-radius:12px;font-size:14px;font-family:inherit;background:rgba(255,255,255,0.7);color:var(--ink);outline:none;transition:all .2s;box-shadow:inset 0 2px 4px rgba(0,0,0,0.01); }
        textarea.form-input { height:auto;padding:16px;resize:vertical; }
        select.form-input   { cursor:pointer; appearance:auto; }
        .form-input:focus   { background:#fff; border-color:var(--accent);box-shadow:0 0 0 4px rgba(99, 102, 241, 0.15); }
        .input-error        { border-color:var(--red)!important; }
        .input-error:focus  { box-shadow:0 0 0 4px rgba(239,68,68,0.15)!important; }
        .form-error         { font-size:12px;color:var(--red);margin-top:6px;display:flex;align-items:center;gap:4px; font-weight:600; }

        /* ─── Filter bar ─── */
        .filter-bar { display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:28px; background:rgba(255,255,255,0.5); padding:16px; border-radius:16px; border:1px solid rgba(255,255,255,0.6); backdrop-filter:blur(12px); }
        .search-wrap { position:relative; flex:1; min-width:240px; }
        .search-input { height:46px;padding:0 16px 0 46px;border:1px solid #fff;border-radius:12px;font-size:14px;font-family:inherit;background:rgba(255,255,255,0.8);width:100%;outline:none;transition:all .2s; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
        .search-input:focus { background:#fff; border-color:var(--accent);box-shadow:0 0 0 4px rgba(99, 102, 241, 0.15); }
        .search-icon { position:absolute;left:16px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--slate); }
        .filter-select { height:46px;padding:0 16px;border:1px solid #fff;border-radius:12px;font-size:14px;font-family:inherit;background:rgba(255,255,255,0.8);outline:none;cursor:pointer;min-width:180px;transition:all .2s; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
        .filter-select:focus { background:#fff; border-color:var(--accent);box-shadow:0 0 0 4px rgba(99, 102, 241, 0.15); }
        .filter-chip { display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;background:rgba(255,255,255,0.8);color:var(--slate);font-size:13px;font-weight:600;border:1px solid #fff; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
        .filter-chip.on { background:#eef2ff;color:var(--accent);border-color:rgba(99, 102, 241, 0.3); }

        /* ─── Misc ─── */
        .breadcrumb { display:flex;align-items:center;gap:8px;font-size:13px;color:var(--slate);margin-bottom:24px; font-weight:500; }
        .breadcrumb a { color:var(--slate);text-decoration:none; transition:color .2s; }
        .breadcrumb a:hover { color:var(--accent); }
        .breadcrumb-sep { color:var(--slate); opacity:0.5; }
        .amount { font-family:'Outfit',sans-serif;font-weight:800; color:var(--ink); }
        .detail-label { font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--slate);margin-bottom:6px; }
        .detail-value { font-size:15px;color:var(--ink); font-weight:500; }
        .progress { height:8px;background:rgba(255,255,255,0.8);border-radius:4px;overflow:hidden; box-shadow:inset 0 1px 3px rgba(0,0,0,0.05); }
        .progress-bar { height:100%;border-radius:4px;transition:width .6s ease-out; }
        .empty-state { text-align:center;padding:72px 24px;color:var(--slate); }
        .empty-state .empty-icon { width:72px;height:72px;margin:0 auto 20px;opacity:.25; }
        .empty-state h3 { font-family:'Outfit',sans-serif;font-size:20px;font-weight:800;color:var(--ink);margin-bottom:10px; }
        .empty-state p { font-size:15px; }
        .divider { height:1px;background:rgba(255,255,255,0.6);margin:24px 0; }

        /* Nexus Premium Forms */
        .nexus-form-label { display:block;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.25em;color:#94a3b8;margin-bottom:12px; }
        .nexus-form-input { width:100%;font-family:'Outfit',sans-serif;font-size:24px;font-weight:700;color:var(--ink);background:transparent;border:none;border-bottom:2px solid #f1f5f9;padding:0 0 10px 0;transition:all 0.3s ease;outline:none; }
        .nexus-form-input:focus { border-bottom-color:var(--accent); }
        .nexus-form-textarea { width:100%;font-size:16px;font-weight:500;color:#475569;background:transparent;border:none;border-bottom:2px solid #f1f5f9;padding:0 0 10px 0;resize:none;outline:none;transition:all 0.3s ease; }
        .nexus-form-textarea:focus { border-bottom-color:var(--accent); }
        .nexus-form-select { width:100%;padding:16px 20px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:16px;font-weight:700;color:#334155;outline:none;transition:box-shadow 0.2s; }
        .nexus-form-select:focus { border-color:var(--accent);box-shadow:0 4px 12px rgba(99,102,241,0.1); }
        .nexus-card { background:#fff;border-radius:40px;padding:40px;box-shadow:0 12px 40px rgba(0,0,0,0.04);border:1px solid rgba(0,0,0,0.05);margin-bottom:32px; }
        .nexus-form-error { color:#ef4444;font-size:12px;font-weight:600;margin-top:8px; }
        @media (max-width: 768px) { .nexus-card { border-radius:24px;padding:24px; } .nexus-grid-2 { grid-template-columns:1fr !important; } }

        /* Pagination */
        .pagination { display:flex;align-items:center;gap:6px; }
        .page-link { display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;color:var(--slate);border:1px solid #fff;background:rgba(255,255,255,0.6);transition:all .2s; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
        .page-link:hover,.page-link.active { background:#fff;color:var(--accent);border-color:#fff; box-shadow:0 4px 12px rgba(99, 102, 241, 0.15); transform:translateY(-1px); }
        .page-link.disabled { opacity:.4;pointer-events:none; }

        /* Section title with icon */
        .section-head { display:flex;align-items:center;gap:14px;margin-bottom:24px; }
        .section-head-icon { width:46px;height:46px;border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,0.05); }

        /* Specialty tag */
        .spec-tag { display:inline-block;padding:4px 12px;background:linear-gradient(135deg, #e0e7ff, #c7d2fe);color:#4f46e5;border-radius:8px;font-size:12px;font-weight:700; box-shadow:0 2px 8px rgba(0,0,0,0.02); }

        @media(max-width:900px){
            .sidebar{transform:translateX(-100%);}
            .main-wrap{margin-left:0;}
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-logo" style="text-decoration:none; display:block; transition:background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.7)'" onmouseout="this.style.background='transparent'">
        <div class="logo-mark">Sa7bi<span>Service</span></div>
        <div class="logo-sub">Gestion des Missions</div>
    </a>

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

            <a href="{{ route('catalogue.index') }}" class="nav-item {{ request()->routeIs('catalogue.*') ? 'active' : '' }}">
                <svg class="ni" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                Nos Prestataires
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">Créer</div>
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
        <p style="margin-top:2px;">© 2024 Tous droits réservés</p>
    </div>
</aside>

<div class="main-wrap">
    <header class="topbar">
        <a href="{{ url()->current() }}" class="topbar-title" style="text-decoration:none; display:inline-block; transition:color 0.2s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">
            @yield('page-title', 'Dashboard')
        </a>
        <div style="display:flex;align-items:center;gap:14px;">
            @if(Auth::user() && (Auth::user()->role === 'client' || Auth::user()->role === 'admin'))
            <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Nouvelle mission
            </a>
            @endif
            
            @auth
            <div style="display:flex;align-items:center;gap:10px; margin-left: 10px;">
                <a href="{{ route('profile.edit') }}" style="text-decoration:none; display:flex; align-items:center; gap:8px; padding:6px 12px; border-radius:12px; transition:background 0.2s; cursor:pointer;" onmouseover="this.style.background='rgba(99,102,241,0.05)'" onmouseout="this.style.background='transparent'">
                    <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;color:#fff;font-family:'Outfit',sans-serif;font-weight:800;font-size:12px;">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <div style="font-size: 14px; font-weight: 700; color: var(--ink);">{{ Auth::user()->name }} <span style="font-weight:500;color:#94a3b8;font-size:12px;margin-left:4px;">({{ ucfirst(Auth::user()->role) }})</span></div>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" style="padding: 5px 10px;">Déconnexion</button>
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

