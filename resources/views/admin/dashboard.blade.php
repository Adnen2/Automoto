@extends('layouts.admin')

@section('title', 'AutoAdmin | Dashboard')

@section('content')
    <header class="rounded-[2rem] border border-white/10 bg-white/5 px-6 py-6 backdrop-blur sm:px-8">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">Back office</p>
        <h1 class="mt-2 font-[Syne] text-4xl font-extrabold">Dashboard AutoMoto</h1>
        <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">Vue globale du catalogue, des annonces en attente, des utilisateurs clients et de l'activite communautaire.</p>
    </header>

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-[1.75rem] bg-blue-500 p-5 text-slate-950 shadow-lg shadow-blue-500/20">
            <div class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-950/70">Marques</div>
            <div class="mt-3 font-[Syne] text-4xl font-extrabold">{{ $stats['brands'] }}</div>
        </div>
        <div class="rounded-[1.75rem] bg-white/5 p-5 shadow-lg shadow-slate-950/20">
            <div class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Vehicules</div>
            <div class="mt-3 font-[Syne] text-4xl font-extrabold">{{ $stats['cars'] }}</div>
        </div>
        <div class="rounded-[1.75rem] bg-white/5 p-5 shadow-lg shadow-slate-950/20">
            <div class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Clients</div>
            <div class="mt-3 font-[Syne] text-4xl font-extrabold">{{ $stats['users'] }}</div>
        </div>
        <div class="rounded-[1.75rem] bg-white/5 p-5 shadow-lg shadow-slate-950/20">
            <div class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Annonces</div>
            <div class="mt-3 font-[Syne] text-4xl font-extrabold">{{ $stats['listings'] }}</div>
        </div>
        <div class="rounded-[1.75rem] bg-amber-400 p-5 text-slate-950 shadow-lg shadow-amber-400/20">
            <div class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-950/70">Forum</div>
            <div class="mt-3 font-[Syne] text-4xl font-extrabold">{{ $stats['topics'] }}</div>
        </div>
    </section>

    <section class="mt-8 grid gap-8 xl:grid-cols-[1.1fr_0.9fr]">
        <div class="space-y-8">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-[Syne] text-2xl font-extrabold">Vehicules recents</h2>
                    <a href="{{ route('admin.cars.index') }}" class="text-sm font-semibold text-blue-300">Gerer</a>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($recentCars as $car)
                        <div class="rounded-[1.5rem] border border-white/10 bg-slate-900/70 p-5">
                            <img src="{{ $car->image_url }}" alt="{{ $car->brand?->name }} {{ $car->name }}" class="mb-4 h-40 w-full rounded-[1.25rem] object-cover">
                            <div class="text-sm font-semibold text-blue-300">{{ $car->brand?->name }}</div>
                            <div class="mt-2 text-xl font-bold">{{ $car->name }}</div>
                            <div class="mt-3 flex flex-wrap gap-2 text-xs text-slate-400">
                                <span class="rounded-full bg-white/5 px-3 py-2">{{ $car->year ?: '-' }}</span>
                                <span class="rounded-full bg-white/5 px-3 py-2">{{ $car->fuel ?: '-' }}</span>
                                <span class="rounded-full bg-white/5 px-3 py-2">{{ $car->power ?: '-' }} ch</span>
                            </div>
                            <div class="mt-4 text-lg font-extrabold">{{ number_format((int) $car->price, 0, ',', ' ') }} €</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-[Syne] text-2xl font-extrabold">Annonces en attente</h2>
                    <span class="text-sm text-slate-400">{{ $pendingListings->count() }} a moderer</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-slate-400">
                            <tr>
                                <th class="pb-3">Vehicule</th>
                                <th class="pb-3">Vendeur</th>
                                <th class="pb-3">Prix</th>
                                <th class="pb-3">Lieu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse ($pendingListings as $listing)
                                <tr>
                                    <td class="py-4 font-semibold">{{ $listing->car?->brand?->name }} {{ $listing->car?->name }}</td>
                                    <td class="py-4">{{ $listing->user?->full_name ?? 'Membre AutoMoto' }}</td>
                                    <td class="py-4">{{ number_format((int) $listing->price, 0, ',', ' ') }} €</td>
                                    <td class="py-4">{{ $listing->location ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-slate-400">Aucune annonce en attente.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-[Syne] text-2xl font-extrabold">Clients recents</h2>
                    <a href="{{ route('admin.clients.index') }}" class="text-sm font-semibold text-blue-300">Gerer</a>
                </div>
                <div class="space-y-3">
                    @foreach ($latestUsers as $user)
                        <div class="flex items-center justify-between rounded-[1.5rem] bg-slate-900/70 px-4 py-4">
                            <div>
                                <div class="font-bold">{{ $user->full_name }}</div>
                                <div class="text-sm text-slate-400">{{ $user->email }}</div>
                            </div>
                            <div class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-emerald-500/15 text-emerald-200' : 'bg-white/5 text-slate-300' }}">
                                {{ $user->is_active ? 'Actif' : 'Inactif' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-[Syne] text-2xl font-extrabold">Activite forum</h2>
                </div>
                <div class="space-y-3">
                    @foreach ($latestTopics as $topic)
                        <div class="rounded-[1.5rem] bg-slate-900/70 px-4 py-4">
                            <div class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-300">{{ $topic->category }}</div>
                            <div class="mt-2 font-bold">{{ $topic->title }}</div>
                            <div class="mt-2 text-sm text-slate-400">{{ $topic->user?->full_name ?? 'Membre AutoMoto' }} · {{ $topic->created_at->diffForHumans() }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
