<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Custom ServiceHub Premium Design System (V2) -->
        <style>
            :root {
                /* Core Palette */
                --ink: #0f0e17;
                --paper: #fafaf8;
                --muted: #f3f4f6;
                --border: #e5e7eb;
                --accent: #ff6b35; /* Orange Principal */
                --accent-soft: rgba(255, 107, 53, 0.1);
                --accent2: #4f46e5; /* Indigo */
                --accent2-soft: rgba(79, 70, 229, 0.1);
                
                /* Semantic Colors */
                --green: #10b981;
                --amber: #f59e0b;
                --red: #ef4444;
                --slate: #6b7280;
                
                /* Shadows & Blurs */
                --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
                --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                --shadow-premium: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
                --glass-bg: rgba(255, 255, 255, 0.7);
                --glass-border: rgba(255, 255, 255, 0.3);
            }

            body { font-family: 'Inter', sans-serif; color: var(--ink); background-color: #f9fafb; }
            h1, h2, h3, h4, h5, h6 { font-family: 'Syne', sans-serif; font-weight: 800; }

            /* Premium Components */
            .card { 
                background: #fff; 
                border: 1px solid var(--border); 
                border-radius: 20px; 
                box-shadow: var(--shadow-sm); 
                transition: transform 0.2s, box-shadow 0.2s;
                overflow: hidden;
            }
            .card:hover { 
                transform: translateY(-2px); 
                box-shadow: var(--shadow-premium); 
            }
            .card-header { padding: 20px 28px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; background: var(--glass-bg); backdrop-filter: blur(8px); }
            .card-title { font-size: 16px; font-weight: 700; color: var(--ink); }
            .card-body { padding: 28px; }

            /* Modern Tables */
            .data-table { width: 100%; border-collapse: separate; border-spacing: 0; }
            .data-table th { text-align: left; font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--slate); padding: 14px 20px; border-bottom: 1px solid var(--border); background: #fcfcfc; }
            .data-table td { padding: 16px 20px; font-size: 14px; border-bottom: 1px solid var(--border); vertical-align: middle; transition: background 0.15s; }
            .data-table tr:hover td { background: var(--muted); }
            .data-table tr:last-child td { border-bottom: none; }

            /* Enhanced Badges */
            .badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 600; border: 1px solid transparent; }
            .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
            
            .status-ongoing    { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; } .status-ongoing::before    { background: #3b82f6; }
            .status-completed  { background: #ecfdf5; color: #065f46; border-color: #d1fae5; } .status-completed::before  { background: #10b981; }
            .status-pending    { background: #fffbeb; color: #92400e; border-color: #fef3c7; } .status-pending::before    { background: #f59e0b; }
            .status-cancelled  { background: #fef2f2; color: #991b1b; border-color: #fee2e2; } .status-cancelled::before  { background: #ef4444; }

            /* Premium Buttons */
            .btn { 
                display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; border-radius: 12px; 
                font-size: 14px; font-weight: 600; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); 
                cursor: pointer; border: 1.5px solid transparent; font-family: inherit;
            }
            .btn-primary   { background: var(--accent); color: #fff; }
            .btn-primary:hover { background: #e55a28; transform: scale(1.02); box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3); }
            .btn-secondary { background: var(--accent2); color: #fff; }
            .btn-secondary:hover { background: #4338ca; transform: scale(1.02); box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3); }
            .btn-outline   { background: #fff; color: var(--ink); border-color: var(--border); }
            .btn-outline:hover { background: var(--muted); border-color: #d1d5db; }
            .btn-ghost     { background: transparent; color: var(--slate); }
            .btn-ghost:hover { background: var(--muted); color: var(--ink); }

            /* Glassmorphic Navigation */
            nav { background: var(--glass-bg) !important; backdrop-filter: blur(12px); border-bottom: 1px solid var(--glass-border) !important; }

            /* Transitions */
            .page-enter { opacity: 0; transform: translateY(10px); }
            .page-enter-active { opacity: 1; transform: translateY(0); transition: opacity 0.4s, transform 0.4s; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </body>
</html>
