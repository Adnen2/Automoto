@extends('layouts.admin')

@section('title', 'AutoAdmin | '.($car->exists ? 'Modifier vehicule' : 'Nouveau vehicule'))

@section('content')
    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">CRUD</p>
        <h1 class="mt-2 font-[Syne] text-4xl font-extrabold">{{ $car->exists ? 'Modifier le vehicule' : 'Ajouter un vehicule' }}</h1>
    </section>

    <form action="{{ $formAction }}" method="POST" class="mt-6 rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        @csrf
        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Marque</label>
                <select name="brand_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand_id', $car->brand_id) == $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Nom</label>
                <input type="text" name="name" value="{{ old('name', $car->name) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Annee</label>
                <input type="number" name="year" value="{{ old('year', $car->year) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Carburant</label>
                <input type="text" name="fuel" value="{{ old('fuel', $car->fuel) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Puissance</label>
                <input type="number" name="power" value="{{ old('power', $car->power) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Prix</label>
                <input type="number" name="price" value="{{ old('price', $car->price) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Consommation</label>
                <input type="text" name="consumption" value="{{ old('consumption', $car->consumption) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">Image URL</label>
                <input type="text" name="image" value="{{ old('image', $car->image) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">
            </div>
        </div>

        <div class="mt-5">
            <label class="mb-2 block text-sm font-semibold text-slate-200">Description</label>
            <textarea name="description" rows="5" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none">{{ old('description', $car->description) }}</textarea>
        </div>

        <div class="mt-5 flex flex-wrap gap-6 text-sm text-slate-200">
            <label class="flex items-center gap-3">
                <input type="checkbox" name="is_new" value="1" class="h-4 w-4" @checked(old('is_new', $car->exists ? $car->is_new : true))>
                Vehicule neuf
            </label>
            <label class="flex items-center gap-3">
                <input type="checkbox" name="is_published" value="1" class="h-4 w-4" @checked(old('is_published', $car->exists ? $car->is_published : true))>
                Publier
            </label>
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="rounded-2xl bg-blue-500 px-5 py-3 text-sm font-semibold text-slate-950">Enregistrer</button>
            <a href="{{ route('admin.cars.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-white">Annuler</a>
        </div>
    </form>
@endsection
