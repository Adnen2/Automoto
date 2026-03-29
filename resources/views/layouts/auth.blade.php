<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>AutoMoto – @yield('page-title', 'Authentification')</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">

@stack('styles')
</head>
<body>

<div class="auth-wrapper">

    {{-- ── Left Panel ──────────────────────────────────────────────── --}}
    <aside class="auth-panel">
        <div class="auth-panel__inner">
            <div class="auth-panel__logo">
                <svg width="64" height="64" fill="none" viewBox="0 0 64 64">
                    <rect width="64" height="64" rx="18" fill="rgba(255,255,255,0.12)"/>
                    <path d="M16 38l5-12h22l5 12H16z" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M12 38h40M21 38v4M43 38v4" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="24" cy="44" r="2.5" fill="white"/>
                    <circle cx="40" cy="44" r="2.5" fill="white"/>
                </svg>
            </div>
            <h1 class="auth-panel__title">Bienvenue sur<br><span>AutoMoto</span></h1>
            <p class="auth-panel__sub">
                La plateforme numéro 1 pour acheter,<br>
                vendre et comparer vos véhicules préférés.
            </p>
            <ul class="auth-panel__features">
                <li>
                    <span class="feature-icon">🚗</span>
                    <span>+10 000 véhicules neufs et d'occasion</span>
                </li>
                <li>
                    <span class="feature-icon">⚡</span>
                    <span>Comparateur intelligent de modèles</span>
                </li>
                <li>
                    <span class="feature-icon">💬</span>
                    <span>Communauté de passionnés actifs</span>
                </li>
            </ul>
        </div>
        {{-- Decorative circles --}}
        <div class="auth-panel__deco auth-panel__deco--1"></div>
        <div class="auth-panel__deco auth-panel__deco--2"></div>
    </aside>

    {{-- ── Right Form Area ─────────────────────────────────────────── --}}
    <main class="auth-form-area">
        <div class="auth-form-area__inner">

            {{-- Back button --}}
            @if(isset($backUrl))
            <a href="{{ $backUrl }}" class="auth-back">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 12H5M5 12l7 7M5 12l7-7"/>
                </svg>
                {{ $backLabel ?? 'Retour' }}
            </a>
            @endif

            {{-- Flash messages --}}
            @if(session('success'))
            <div class="alert alert--success">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                {{ session('success') }}
            </div>
            @endif

            {{-- Page content --}}
            @yield('content')

        </div>

        {{-- Admin access link --}}
        <div class="auth-admin-link">
            <a href="{{ route('admin.login') }}">Accès administration</a>
        </div>
    </main>

</div>

<script src="{{ asset('js/auth.js') }}"></script>
@stack('scripts')
</body>
</html>
