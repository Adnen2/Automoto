@extends('layouts.admin')

@section('title', 'AutoAdmin | '.($client->exists ? 'Modifier client' : 'Nouveau client'))

@section('content')
    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">CRUD</p>
        <h1 class="mt-2 font-[Syne] text-4xl font-extrabold">{{ $client->exists ? 'Modifier le client' : 'Ajouter un client' }}</h1>
    </section>

    <form action="{{ $formAction }}" method="POST" class="mt-6 rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        @csrf
        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Prenom</label>
                <input type="text" name="first_name" value="{{ old('first_name', $client->first_name) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Nom</label>
                <input type="text" name="last_name" value="{{ old('last_name', $client->last_name) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-200">Email</label>
                <input type="email" name="email" value="{{ old('email', $client->email) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-200">Mot de passe {{ $client->exists ? '(laisser vide pour conserver)' : '' }}</label>
                <input type="password" name="password" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
        </div>

        <label class="mt-5 flex items-center gap-3 text-sm text-slate-200">
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4" @checked(old('is_active', $client->exists ? $client->is_active : true))>
            Compte actif
        </label>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="rounded-2xl bg-blue-500 px-5 py-3 text-sm font-semibold text-slate-950">Enregistrer</button>
            <a href="{{ route('admin.clients.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-white">Annuler</a>
        </div>
    </form>
@endsection
