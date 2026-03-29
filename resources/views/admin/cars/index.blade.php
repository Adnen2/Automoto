@extends('layouts.admin')

@section('title', 'AutoAdmin | Vehicules')

@section('content')
    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">CRUD</p>
                <h1 class="mt-2 font-[Syne] text-4xl font-extrabold">Gestion des vehicules</h1>
                <p class="mt-3 text-sm leading-7 text-slate-300">Cataloguez les modeles neufs et occasion avec image, prix et statut de publication.</p>
            </div>
            <a href="{{ route('admin.cars.create') }}" class="inline-flex rounded-2xl bg-blue-500 px-5 py-3 text-sm font-semibold text-slate-950">Ajouter un vehicule</a>
        </div>
    </section>

    <section class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($cars as $car)
            <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur">
                <img src="{{ $car->image_url }}" alt="{{ $car->brand->name }} {{ $car->name }}" class="h-48 w-full object-cover">
                <div class="p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-blue-300">{{ $car->brand->name }}</div>
                            <h2 class="mt-2 text-2xl font-bold text-white">{{ $car->name }}</h2>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $car->is_published ? 'bg-emerald-500/15 text-emerald-200' : 'bg-amber-500/15 text-amber-200' }}">
                            {{ $car->is_published ? 'Publie' : 'Brouillon' }}
                        </span>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-300">
                        <span class="rounded-full bg-white/5 px-3 py-2">{{ $car->year ?: '-' }}</span>
                        <span class="rounded-full bg-white/5 px-3 py-2">{{ $car->fuel ?: '-' }}</span>
                        <span class="rounded-full bg-white/5 px-3 py-2">{{ $car->power ?: '-' }} ch</span>
                    </div>
                    <div class="mt-5 flex items-center justify-between">
                        <div class="text-xl font-extrabold text-white">{{ number_format((int) $car->price, 0, ',', ' ') }} €</div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.cars.edit', $car) }}" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10">Modifier</a>
                            <form action="{{ route('admin.cars.destroy', $car) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl bg-red-500/15 px-4 py-2 text-xs font-semibold text-red-200 transition hover:bg-red-500/25">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    <div class="mt-6">
        {{ $cars->links() }}
    </div>
@endsection
