<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AutoAdmin')</title>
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
</head>
<body class="min-h-screen bg-slate-950 font-[DM_Sans,sans-serif] text-slate-100">
    <style>
        @media (min-width: 1024px) {
            body.sidebar-collapsed #admin-sidebar {
                width: 104px;
            }

            body.sidebar-collapsed #admin-sidebar-spacer {
                width: 104px;
            }

            body.sidebar-open #admin-sidebar {
                width: 304px;
            }

            body.sidebar-open #admin-sidebar-spacer {
                width: 304px;
            }

            body.sidebar-collapsed .sidebar-label {
                display: none;
            }

            body.sidebar-collapsed .sidebar-icon {
                display: inline-flex;
            }
        }
    </style>
    <div id="admin-backdrop" class="fixed inset-0 z-30 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between gap-4 lg:hidden">
            <a href="{{ route('admin.dashboard') }}" class="block">
                <div class="text-xs font-semibold uppercase tracking-[0.25em] text-blue-300">Back office</div>
                <div class="mt-1 font-[Syne] text-2xl font-extrabold">AutoAdmin</div>
            </a>
            <button id="admin-sidebar-open" type="button" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white">
                Menu
            </button>
        </div>

        <div class="flex gap-6">
            <div id="admin-sidebar-spacer" class="hidden w-[304px] shrink-0 transition-all duration-300 lg:block"></div>

            <aside id="admin-sidebar" class="fixed inset-y-4 left-4 z-40 flex w-[304px] -translate-x-[120%] flex-col overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur transition-all duration-300 lg:sticky lg:top-8 lg:h-[calc(100vh-4rem)] lg:translate-x-0 lg:shrink-0">
                <div class="flex items-start justify-between gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="block">
                        <div class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">Back office</div>
                        <div class="mt-2 font-[Syne] text-3xl font-extrabold sidebar-label">AutoAdmin</div>
                    </a>
                    <div class="flex gap-2">
                        <button id="admin-sidebar-collapse" type="button" class="hidden rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-white lg:block">
                            <span class="sidebar-label">Reduire</span>
                            <span class="sidebar-icon hidden">+</span>
                        </button>
                        <button id="admin-sidebar-close" type="button" class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-white lg:hidden">
                            Fermer
                        </button>
                    </div>
                </div>

                <nav class="mt-8 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-500 text-slate-950' : 'bg-white/5 text-slate-200 hover:bg-white/10' }}">
                        <span class="sidebar-icon text-base !inline-flex">▣</span>
                        <span class="sidebar-label">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.brands.*') ? 'bg-blue-500 text-slate-950' : 'bg-white/5 text-slate-200 hover:bg-white/10' }}">
                        <span class="sidebar-icon text-base !inline-flex">⌘</span>
                        <span class="sidebar-label">Marques</span>
                    </a>
                    <a href="{{ route('admin.cars.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.cars.*') ? 'bg-blue-500 text-slate-950' : 'bg-white/5 text-slate-200 hover:bg-white/10' }}">
                        <span class="sidebar-icon text-base !inline-flex">◈</span>
                        <span class="sidebar-label">Vehicules</span>
                    </a>
                    <a href="{{ route('admin.clients.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.clients.*') ? 'bg-blue-500 text-slate-950' : 'bg-white/5 text-slate-200 hover:bg-white/10' }}">
                        <span class="sidebar-icon text-base !inline-flex">◉</span>
                        <span class="sidebar-label">Clients</span>
                    </a>
                </nav>

                <div class="mt-8 rounded-[1.5rem] bg-slate-900/80 p-4">
                    <div class="text-sm font-semibold text-slate-300 sidebar-label">{{ auth()->user()->full_name }}</div>
                    <div class="mt-1 text-xs uppercase tracking-[0.2em] text-slate-500 sidebar-label">Administrateur</div>
                    <div class="sidebar-icon hidden justify-center text-center text-xs font-semibold text-slate-300">{{ auth()->user()->initials }}</div>
                </div>

                <div class="mt-6 space-y-3">
                    <a href="{{ route('home') }}" class="flex items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-white/10">
                        <span class="sidebar-label">Retour au site</span>
                        <span class="sidebar-icon hidden">↗</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-red-500/15 px-4 py-3 text-sm font-semibold text-red-200 transition hover:bg-red-500/25">
                            <span class="sidebar-label">Deconnexion</span>
                            <span class="sidebar-icon hidden">×</span>
                        </button>
                    </form>
                </div>
            </aside>

            <main id="admin-content" class="min-w-0 flex-1 transition-all duration-300 lg:ml-0">
                @if (session('success'))
                    <div class="mb-6 rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-4 text-sm font-medium text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-400/20 bg-red-500/10 px-5 py-4 text-sm font-medium text-red-200">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');
            const collapseBtn = document.getElementById('admin-sidebar-collapse');
            const desktopMedia = window.matchMedia('(min-width: 1024px)');
            const storageKey = 'automoto-admin-sidebar-collapsed';
            const body = document.body;

            function setMobileOpen(isOpen) {
                if (desktopMedia.matches) {
                    backdrop.classList.add('hidden');
                    sidebar.classList.remove('-translate-x-[120%]');
                    return;
                }

                sidebar.classList.toggle('-translate-x-[120%]', !isOpen);
                backdrop.classList.toggle('hidden', !isOpen);
            }

            function setDesktopCollapsed(isCollapsed) {
                if (!desktopMedia.matches) {
                    body.classList.remove('sidebar-collapsed', 'sidebar-open');
                    return;
                }

                body.classList.toggle('sidebar-collapsed', isCollapsed);
                body.classList.toggle('sidebar-open', !isCollapsed);
                localStorage.setItem(storageKey, isCollapsed ? '1' : '0');
            }

            openBtn?.addEventListener('click', () => setMobileOpen(true));
            closeBtn?.addEventListener('click', () => setMobileOpen(false));
            backdrop?.addEventListener('click', () => setMobileOpen(false));

            collapseBtn?.addEventListener('click', () => {
                const next = !sidebar.classList.contains('w-[88px]');
                setDesktopCollapsed(next);
            });

            desktopMedia.addEventListener('change', () => {
                const collapsed = localStorage.getItem(storageKey) === '1';
                setDesktopCollapsed(collapsed);
                setMobileOpen(false);
            });

            setDesktopCollapsed(localStorage.getItem(storageKey) === '1');
            setMobileOpen(false);
        })();
    </script>
</body>
</html>
