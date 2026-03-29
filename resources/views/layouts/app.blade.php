<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AutoMoto')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    @php
        $hasViteManifest = file_exists(public_path('build/manifest.json'));
        $hasViteHotFile = file_exists(public_path('hot'));
    @endphp

    @if ($hasViteManifest || $hasViteHotFile)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        :root {
            --am-navy: #0f1729;
            --am-royal: #2563eb;
            --am-amber: #f59e0b;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: #0f172a;
            background:
                radial-gradient(circle at top, rgba(37, 99, 235, 0.18), transparent 28%),
                linear-gradient(180deg, #f8fbff 0%, #f8fafc 32%, #eef2f7 100%);
        }

        h1, h2, h3, h4 {
            font-family: 'Syne', sans-serif;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 16px 60px rgba(15, 23, 42, 0.08);
        }

        .mesh-hero {
            background:
                radial-gradient(circle at 20% 10%, rgba(245, 158, 11, 0.25), transparent 25%),
                radial-gradient(circle at 80% 20%, rgba(37, 99, 235, 0.35), transparent 28%),
                linear-gradient(135deg, #09101f 0%, #15284c 45%, #102344 100%);
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">
    <div class="mx-auto max-w-7xl px-4 pb-10 sm:px-6 lg:px-8">
        <header class="sticky top-0 z-40 py-4">
            <div class="glass-panel flex items-center gap-6 rounded-3xl px-5 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/30">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 17H3a2 2 0 0 1-2-2v-4l3-9h14l3 9v4a2 2 0 0 1-2 2h-2"/>
                            <circle cx="7.5" cy="17.5" r="2.5"/>
                            <circle cx="16.5" cy="17.5" r="2.5"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-lg font-extrabold tracking-tight">AutoMoto</div>
                        <div class="text-xs text-slate-500">Plateforme automobile</div>
                    </div>
                </a>

                <nav class="hidden flex-1 items-center justify-center gap-2 lg:flex">
                    <a href="{{ route('cars.catalog') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('cars.*', 'brands.*') ? 'bg-blue-50 text-blue-700' : '' }}">Voitures neuves</a>
                    <a href="{{ route('compare') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('compare') ? 'bg-blue-50 text-blue-700' : '' }}">Comparer</a>
                    <a href="{{ route('occasions.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('occasions.*') ? 'bg-blue-50 text-blue-700' : '' }}">Occasions</a>
                    <a href="{{ route('forum.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 {{ request()->routeIs('forum.*') ? 'bg-blue-50 text-blue-700' : '' }}">Forum</a>
                </nav>

                <div class="ml-auto flex items-center gap-3">
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="hidden rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-blue-300 hover:text-blue-700 sm:inline-flex">Admin</a>
                    @endif
                    <div class="hidden rounded-full bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 sm:block">
                        {{ auth()->user()->full_name }}
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-100">Deconnexion</button>
                    </form>
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
