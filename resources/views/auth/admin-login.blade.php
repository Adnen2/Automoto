<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>AutoAdmin – Connexion</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<style>
/* Admin-specific overrides */
body { background: #0F1729; }

.admin-login-wrap {
    min-height: 100vh;
    display: flex; align-items: center; justify-content: center;
    padding: 24px;
}
.admin-login-card {
    background: #1E2A45;
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 24px;
    padding: 48px 40px;
    width: 420px;
    text-align: center;
    box-shadow: 0 24px 80px rgba(0,0,0,0.4);
    animation: cardIn .4s cubic-bezier(.22,1,.36,1);
}
@keyframes cardIn {
    from { opacity:0; transform: translateY(20px); }
    to   { opacity:1; transform: translateY(0); }
}
.admin-logo-icon {
    width: 68px; height: 68px;
    background: var(--blue);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 8px 24px rgba(37,99,235,.4);
}
.admin-login-card h1 {
    font-family: 'Syne', sans-serif;
    font-size: 26px; font-weight: 800;
    color: white; margin-bottom: 6px;
}
.admin-login-card .subtitle {
    font-size: 14px; color: rgba(255,255,255,0.4);
    margin-bottom: 36px;
}
.admin-form-group { margin-bottom: 14px; text-align: left; }
.admin-label { display: block; font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.6); margin-bottom: 7px; }
.admin-input {
    width: 100%; padding: 14px 16px;
    background: #0F1729;
    border: 1.5px solid rgba(255,255,255,0.08);
    border-radius: 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 15px; color: white;
    outline: none; transition: border .2s;
}
.admin-input:focus { border-color: rgba(255,255,255,0.25); }
.admin-input::placeholder { color: rgba(255,255,255,0.2); }
.admin-input--error { border-color: rgba(239,68,68,0.6) !important; }
.admin-error { font-size: 12px; color: #FCA5A5; margin-top: 6px; display: block; }

.btn-admin {
    width: 100%; padding: 15px;
    background: var(--amber); color: white;
    border: none; border-radius: 14px;
    font-family: 'Syne', sans-serif;
    font-size: 16px; font-weight: 700;
    cursor: pointer; margin-top: 20px;
    transition: background .2s, transform .15s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-admin:hover { background: var(--amber-dark); transform: translateY(-1px); }
.btn-admin:active { transform: translateY(0); }

.admin-back-link {
    display: block; margin-top: 24px;
    font-size: 13px; color: rgba(255,255,255,0.3);
    text-decoration: none; transition: color .15s;
}
.admin-back-link:hover { color: rgba(255,255,255,0.6); }
</style>
</head>
<body>

<div class="admin-login-wrap">
    <div class="admin-login-card">

        <div class="admin-logo-icon">
            <svg width="32" height="32" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5 17H3a2 2 0 01-2-2v-4l3-9h14l3 9v4a2 2 0 01-2 2h-2"/>
                <circle cx="7.5" cy="17.5" r="2.5"/>
                <circle cx="16.5" cy="17.5" r="2.5"/>
            </svg>
        </div>

        <h1>AutoAdmin</h1>
        <p class="subtitle">Accès réservé aux administrateurs</p>

        {{-- Errors --}}
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#FCA5A5;text-align:left;">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
            @csrf

            <div class="admin-form-group">
                <label class="admin-label" for="email">Email</label>
                <input
                    class="admin-input {{ $errors->has('email') ? 'admin-input--error' : '' }}"
                    type="email" id="email" name="email"
                    value="{{ old('email', 'admin@auto.com') }}"
                    placeholder="admin@auto.com"
                    autocomplete="email" autofocus
                >
            </div>

            <div class="admin-form-group">
                <label class="admin-label" for="password">Mot de passe</label>
                <input
                    class="admin-input"
                    type="password" id="password" name="password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn-admin">
                Se connecter
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </form>

        <a href="{{ route('login') }}" class="admin-back-link">← Retour au site client</a>

    </div>
</div>

</body>
</html>
