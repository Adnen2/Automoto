@extends('layouts.auth')

@section('page-title', $tab === 'register' ? 'Créer un compte' : 'Connexion')

@section('content')

{{-- ── Page Heading ──────────────────────────────────────────────── --}}
<div class="auth-heading">
    <h2>{{ $tab === 'register' ? 'Créer un compte' : 'Connexion' }}</h2>
    <p>{{ $tab === 'register' ? 'Rejoignez notre communauté de passionnés.' : 'Heureux de vous revoir !' }}</p>
</div>

{{-- ── Tabs ─────────────────────────────────────────────────────── --}}
<div class="auth-tabs" role="tablist">
    <a href="{{ route('login') }}"
       class="auth-tab {{ $tab === 'login' ? 'auth-tab--active' : '' }}"
       role="tab" aria-selected="{{ $tab === 'login' ? 'true' : 'false' }}">
        Connexion
    </a>
    <a href="{{ route('register') }}"
       class="auth-tab {{ $tab === 'register' ? 'auth-tab--active' : '' }}"
       role="tab" aria-selected="{{ $tab === 'register' ? 'true' : 'false' }}">
        Inscription
    </a>
</div>

{{-- ── Login Form ───────────────────────────────────────────────── --}}
@if($tab === 'login')
<form action="{{ route('login.submit') }}" method="POST" class="auth-form" novalidate>
    @csrf

    {{-- Email --}}
    <div class="form-group {{ $errors->has('email') ? 'form-group--error' : '' }}">
        <label class="form-label" for="email">Email</label>
        <div class="input-wrapper">
            <svg class="input-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M2 7l10 7 10-7"/>
            </svg>
            <input
                class="form-input"
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="exemple@email.com"
                autocomplete="email"
                autofocus
            >
        </div>
        @error('email')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Password --}}
    <div class="form-group {{ $errors->has('password') ? 'form-group--error' : '' }}">
        <label class="form-label" for="password">
            Mot de passe
            <a href="{{ route('password.request') }}" class="form-label__link">Oublié ?</a>
        </label>
        <div class="input-wrapper">
            <svg class="input-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0110 0v4"/>
            </svg>
            <input
                class="form-input form-input--password"
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
            >
            <button type="button" class="password-toggle" aria-label="Afficher le mot de passe">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        @error('password')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Remember me --}}
    <label class="checkbox-label">
        <input type="checkbox" name="remember" class="checkbox-input">
        <span class="checkbox-custom"></span>
        <span>Se souvenir de moi</span>
    </label>

    {{-- Submit --}}
    <button type="submit" class="btn btn--primary btn--full">
        Se connecter
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </button>

</form>

{{-- ── Register Form ────────────────────────────────────────────── --}}
@else
<form action="{{ route('register.submit') }}" method="POST" class="auth-form" novalidate>
    @csrf

    {{-- Name row --}}
    <div class="form-row">
        <div class="form-group {{ $errors->has('first_name') ? 'form-group--error' : '' }}">
            <label class="form-label" for="first_name">Prénom</label>
            <input
                class="form-input"
                type="text"
                id="first_name"
                name="first_name"
                value="{{ old('first_name') }}"
                placeholder="Jean"
                autocomplete="given-name"
            >
            @error('first_name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group {{ $errors->has('last_name') ? 'form-group--error' : '' }}">
            <label class="form-label" for="last_name">Nom</label>
            <input
                class="form-input"
                type="text"
                id="last_name"
                name="last_name"
                value="{{ old('last_name') }}"
                placeholder="Dupont"
                autocomplete="family-name"
            >
            @error('last_name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>
    </div>

    {{-- Email --}}
    <div class="form-group {{ $errors->has('email') ? 'form-group--error' : '' }}">
        <label class="form-label" for="email">Email</label>
        <div class="input-wrapper">
            <svg class="input-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M2 7l10 7 10-7"/>
            </svg>
            <input
                class="form-input"
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="exemple@email.com"
                autocomplete="email"
            >
        </div>
        @error('email')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Password --}}
    <div class="form-group {{ $errors->has('password') ? 'form-group--error' : '' }}">
        <label class="form-label" for="password">Mot de passe</label>
        <div class="input-wrapper">
            <svg class="input-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0110 0v4"/>
            </svg>
            <input
                class="form-input form-input--password"
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                autocomplete="new-password"
            >
            <button type="button" class="password-toggle" aria-label="Afficher">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        @error('password')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    {{-- Password confirm --}}
    <div class="form-group">
        <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
        <div class="input-wrapper">
            <svg class="input-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0110 0v4"/>
            </svg>
            <input
                class="form-input form-input--password"
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="••••••••"
                autocomplete="new-password"
            >
        </div>
    </div>

    {{-- Password strength indicator --}}
    <div class="password-strength" id="passwordStrength" aria-live="polite">
        <div class="strength-bar">
            <div class="strength-bar__fill" id="strengthFill"></div>
        </div>
        <span class="strength-label" id="strengthLabel"></span>
    </div>

    {{-- Submit --}}
    <button type="submit" class="btn btn--amber btn--full">
        Créer mon compte
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </button>

</form>
@endif

@endsection

@push('scripts')
<script>
// Password toggle
document.querySelectorAll('.password-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = btn.previousElementSibling;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.querySelector('svg').style.opacity = isHidden ? '0.4' : '1';
    });
});

// Password strength (register form only)
const pwdInput = document.getElementById('password');
if (pwdInput && document.getElementById('strengthFill')) {
    pwdInput.addEventListener('input', () => {
        const val = pwdInput.value;
        const score = [
            val.length >= 8,
            /[A-Z]/.test(val),
            /[0-9]/.test(val),
            /[^A-Za-z0-9]/.test(val),
        ].filter(Boolean).length;

        const fill   = document.getElementById('strengthFill');
        const label  = document.getElementById('strengthLabel');
        const colors = ['', '#EF4444', '#F59E0B', '#3B82F6', '#22C55E'];
        const labels = ['', 'Faible', 'Moyen', 'Bon', 'Fort'];

        fill.style.width = `${score * 25}%`;
        fill.style.background = colors[score] || 'transparent';
        label.textContent = val.length ? labels[score] : '';
        label.style.color = colors[score];
    });
}
</script>
@endpush
