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
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Syne:wght@700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            :root {
                --accent-primary: #6366f1;
                --accent-secondary: #4f46e5;
                --glass-bg: rgba(255, 255, 255, 0.7);
                --glass-border: rgba(255, 255, 255, 0.3);
            }
            body { 
                font-family: 'Inter', sans-serif;
                background: radial-gradient(circle at 0% 0%, #f8fafc 0%, #f1f5f9 100%);
                position: relative;
                overflow-x: hidden;
            }
            body::before {
                content: '';
                position: absolute;
                top: -10%;
                left: -10%;
                width: 40%;
                height: 40%;
                background: radial-gradient(circle, rgba(99, 102, 241, 0.08) 0%, transparent 70%);
                z-index: -1;
            }
            .glass-card {
                background: var(--glass-bg);
                backdrop-filter: blur(12px);
                border: 1px solid var(--glass-border);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
            }
            .syne { font-family: 'Syne', sans-serif; }
        </style>
    </head>
    <body class="antialiased min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <div class="flex flex-col items-center mb-10">
                <a href="/" class="group transition-transform hover:scale-110 duration-500">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-xl flex items-center justify-center border border-indigo-50">
                        <x-application-logo class="w-10 h-10 fill-current text-indigo-600" />
                    </div>
                </a>
                <h1 class="syne text-2xl mt-6 font-black tracking-tight text-slate-900">{{ config('app.name', 'ServiceHub') }}</h1>
            </div>

            <div class="glass-card rounded-[2.5rem] p-10">
                {{ $slot }}
            </div>
            
            <p class="text-center mt-12 text-slate-400 text-xs font-bold uppercase tracking-widest">&copy; {{ date('Y') }} ServiceHub. Made with &hearts; for experts.</p>
        </div>
    </body>
</html>
