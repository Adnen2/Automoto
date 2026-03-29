@extends('layouts.admin')

@section('title', 'AutoAdmin | '.($brand->exists ? 'Modifier marque' : 'Nouvelle marque'))

@section('content')
    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">CRUD</p>
        <h1 class="mt-2 font-[Syne] text-4xl font-extrabold">{{ $brand->exists ? 'Modifier la marque' : 'Ajouter une marque' }}</h1>
    </section>

    <form action="{{ $formAction }}" method="POST" class="mt-6 rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        @csrf
        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Nom</label>
                <input type="text" name="name" value="{{ old('name', $brand->name) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Pays</label>
                <input type="text" name="country" value="{{ old('country', $brand->country) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Couleur</label>
                <input type="text" name="color" value="{{ old('color', $brand->color) }}" placeholder="#2563EB" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Logo / Initiales</label>
                <input type="text" name="logo" value="{{ old('logo', $brand->logo) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
        </div>

        <label class="mt-5 flex items-center gap-3 text-sm text-slate-200">
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-white/20 bg-slate-900/70" @checked(old('is_active', $brand->exists ? $brand->is_active : true))>
            Marque active
        </label>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="rounded-2xl bg-blue-500 px-5 py-3 text-sm font-semibold text-slate-950">Enregistrer</button>
            <a href="{{ route('admin.brands.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-white">Annuler</a>
        </div>
    </form>
@endsection
