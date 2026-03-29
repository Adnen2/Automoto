@extends('layouts.auth')

@section('page-title', 'Mot de passe oublié')

@php
    $backUrl   = route('login');
    $backLabel = 'Retour à la connexion';
@endphp

@section('content')

<div class="auth-heading">
    <h2>Mot de passe oublié</h2>
    <p>Saisissez votre email, nous vous enverrons un lien de réinitialisation.</p>
</div>

@if(session('success'))
<div class="alert alert--success">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <polyline points="20 6 9 17 4 12"/>
    </svg>
    {{ session('success') }}
</div>
@endif

<form action="{{ route('password.email') }}" method="POST" class="auth-form">
    @csrf

    <div class="form-group {{ $errors->has('email') ? 'form-group--error' : '' }}">
        <label class="form-label" for="email">Adresse email</label>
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
                autofocus
            >
        </div>
        @error('email')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit" class="btn btn--primary btn--full">
        Envoyer le lien
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="22" y1="2" x2="11" y2="13"/>
            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
    </button>
</form>

@endsection
