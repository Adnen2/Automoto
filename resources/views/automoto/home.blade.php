@extends('layouts.app')

@section('title', 'AutoMoto | Accueil')

@section('content')
    <section class="mesh-hero mt-4 overflow-hidden rounded-[2rem] px-6 py-10 text-white shadow-2xl shadow-slate-900/20 sm:px-10 lg:px-14 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-[1.3fr_0.9fr] lg:items-center">
            <div>
                <div class="mb-4 inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium text-white/80">Neuf, occasion, forum et pilotage admin</div>
                <h1 class="max-w-3xl text-4xl font-extrabold leading-tight sm:text-5xl">Trouvez la bonne voiture, puis gerez tout l'ecosysteme depuis Laravel.</h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-slate-200 sm:text-lg">AutoMoto centralise le catalogue neuf, les annonces occasion validees, la discussion communautaire et un espace admin pour garder le contenu propre et a jour.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('cars.catalog') }}" class="rounded-full bg-amber-400 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-300">Explorer les modeles</a>
                    <a href="{{ route('occasions.index') }}" class="rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20">Voir les occasions</a>
                </div>
            </div>

            <div class="glass-panel rounded-[2rem] p-6 text-slate-900">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium text-slate-500">Vue rapide</div>
                        <div class="text-2xl font-extrabold">{{ $brands->count() }} marques actives</div>
                    </div>
                    <div class="rounded-2xl bg-blue-600 px-4 py-3 text-center text-white shadow-lg shadow-blue-600/30">
                        <div class="text-xs uppercase tracking-[0.3em] text-blue-100">Live</div>
                        <div class="text-xl font-bold">AutoMoto</div>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl bg-slate-900 px-5 py-5 text-white">
                        <div class="text-sm text-slate-300">Modeles neufs</div>
                        <div class="mt-2 text-3xl font-extrabold">{{ $featuredCars->count() }}</div>
                    </div>
                    <div class="rounded-3xl bg-blue-50 px-5 py-5">
                        <div class="text-sm text-slate-500">Annonces recentes</div>
                        <div class="mt-2 text-3xl font-extrabold text-blue-700">{{ $latestListings->count() }}</div>
                    </div>
                    <div class="rounded-3xl bg-amber-50 px-5 py-5">
                        <div class="text-sm text-slate-500">Sujets forum</div>
                        <div class="mt-2 text-3xl font-extrabold text-amber-700">{{ $latestTopics->count() }}</div>
                    </div>
                    <div class="rounded-3xl bg-emerald-50 px-5 py-5">
                        <div class="text-sm text-slate-500">Moderation</div>
                        <div class="mt-2 text-sm font-semibold text-emerald-700">Application plus dynamique avec images integrees</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-10">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Catalogue</p>
                <h2 class="mt-2 text-3xl font-extrabold">Marques a explorer</h2>
            </div>
            <a href="{{ route('cars.catalog') }}" class="text-sm font-semibold text-blue-700">Voir tout le catalogue</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($brands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="glass-panel group rounded-[1.75rem] p-5 transition hover:-translate-y-1 hover:shadow-2xl">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-3xl text-xl font-extrabold text-white" style="background: {{ $brand->color ?? '#1d4ed8' }};">
                            {{ $brand->logo ?: strtoupper(substr($brand->name, 0, 2)) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">{{ $brand->name }}</h3>
                            <p class="text-sm text-slate-500">{{ $brand->country ?: 'Constructeur' }}</p>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center justify-between text-sm">
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-medium text-slate-600">{{ $brand->cars_count }} modeles</span>
                        <span class="font-semibold text-blue-700 group-hover:translate-x-1 transition">Explorer</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-12 grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
        <div>
            <div class="mb-5">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Selection</p>
                <h2 class="mt-2 text-3xl font-extrabold">Modeles en vedette</h2>
            </div>
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($featuredCars as $car)
                    <a href="{{ route('cars.show', $car) }}" class="overflow-hidden rounded-[1.75rem] bg-white shadow-lg shadow-slate-200/70 transition hover:-translate-y-1">
                        <div class="h-48 overflow-hidden bg-slate-100">
                            <img src="{{ $car->image_url }}" alt="{{ $car->brand->name }} {{ $car->name }}" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                        </div>
                        <div class="p-5">
                            <div class="text-sm font-semibold text-blue-700">{{ $car->brand->name }}</div>
                            <h3 class="mt-1 text-2xl font-extrabold">{{ $car->name }}</h3>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                                <span class="rounded-full bg-slate-100 px-3 py-2">{{ $car->fuel ?: '-' }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-2">{{ $car->power ?: '-' }} ch</span>
                            </div>
                            <div class="mt-5 flex items-center justify-between">
                                <div class="text-2xl font-extrabold">{{ number_format((int) $car->price, 0, ',', ' ') }} €</div>
                                <div class="text-sm font-semibold text-blue-700">Voir la fiche</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="space-y-5">
            <div class="rounded-[1.75rem] bg-slate-900 p-6 text-white shadow-xl shadow-slate-900/20">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-400">Occasion</p>
                <h2 class="mt-2 text-3xl font-extrabold">Dernieres annonces</h2>
                <div class="mt-5 space-y-4">
                    @foreach ($latestListings as $listing)
                        <a href="{{ route('occasions.index') }}" class="flex items-center gap-4 rounded-3xl bg-white/5 p-3 transition hover:bg-white/10">
                            <img src="{{ $listing->car->image_url }}" alt="{{ $listing->car->brand->name }} {{ $listing->car->name }}" class="h-20 w-28 rounded-2xl object-cover">
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-lg font-bold">{{ $listing->car->brand->name }} {{ $listing->car->name }}</div>
                                <div class="mt-1 text-sm text-slate-300">{{ number_format((int) $listing->km, 0, ',', ' ') }} km · {{ $listing->location ?: 'Tunisie' }}</div>
                                <div class="mt-2 text-sm font-semibold text-amber-300">{{ number_format((int) $listing->price, 0, ',', ' ') }} €</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
