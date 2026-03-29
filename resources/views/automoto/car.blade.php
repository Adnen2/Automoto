@extends('layouts.app')

@section('title', 'AutoMoto | '.$car->brand->name.' '.$car->name)

@section('content')
    <section class="mt-6 grid gap-8 lg:grid-cols-[1.25fr_0.75fr]">
        <div>
            <div class="overflow-hidden rounded-[2rem] bg-white shadow-lg shadow-slate-200/60">
                <div class="relative h-[24rem] overflow-hidden bg-slate-100">
                    <img src="{{ $car->image_url }}" alt="{{ $car->brand->name }} {{ $car->name }}" class="h-full w-full object-cover">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent p-8">
                        <div class="rounded-full bg-white/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.25em] text-white">{{ $car->brand->name }}</div>
                    </div>
                </div>
                <div class="grid gap-3 border-t border-slate-200 p-5 sm:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 px-4 py-4 text-sm font-medium text-slate-600">Annee: {{ $car->year ?: '-' }}</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-4 text-sm font-medium text-slate-600">Carburant: {{ $car->fuel ?: '-' }}</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-4 text-sm font-medium text-slate-600">Puissance: {{ $car->power ?: '-' }} ch</div>
                </div>
            </div>

            <div class="mt-6 rounded-[2rem] bg-white p-6 shadow-lg shadow-slate-200/60">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-2xl font-extrabold">Description</h2>
                    <a href="{{ route('brands.show', $car->brand) }}" class="text-sm font-semibold text-blue-700">Retour a {{ $car->brand->name }}</a>
                </div>
                <p class="text-base leading-8 text-slate-600">{{ $car->description ?: 'Description a completer depuis le back-office.' }}</p>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="glass-panel rounded-[2rem] p-6">
                <div class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">{{ $car->brand->name }}</div>
                <h1 class="mt-2 text-4xl font-extrabold">{{ $car->name }}</h1>
                <div class="mt-3 text-sm text-slate-500">{{ $car->year ?: '-' }} · {{ $car->fuel ?: 'Motorisation a definir' }}</div>
                <div class="mt-6 text-sm text-slate-500">Prix a partir de</div>
                <div class="mt-1 text-4xl font-extrabold text-slate-950">{{ number_format((int) $car->price, 0, ',', ' ') }} €</div>

                <div class="mt-6 grid gap-3">
                    <a href="{{ route('compare') }}" class="rounded-full bg-amber-400 px-5 py-3 text-center text-sm font-bold text-slate-950 transition hover:bg-amber-300">Ajouter au comparateur</a>
                    <a href="{{ route('occasions.index') }}" class="rounded-full border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">Voir des occasions similaires</a>
                </div>

                <dl class="mt-8 grid grid-cols-2 gap-4 border-t border-slate-200 pt-6 text-sm">
                    <div class="rounded-2xl bg-white/80 px-4 py-4">
                        <dt class="text-slate-500">Consommation</dt>
                        <dd class="mt-1 font-bold text-slate-900">{{ $car->consumption ?: 'N/A' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-white/80 px-4 py-4">
                        <dt class="text-slate-500">Statut</dt>
                        <dd class="mt-1 font-bold text-slate-900">{{ $car->is_new ? 'Neuf' : 'Occasion' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-[2rem] bg-slate-900 p-6 text-white shadow-xl shadow-slate-900/20">
                <h2 class="text-2xl font-extrabold">Autres modeles {{ $car->brand->name }}</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($relatedCars as $relatedCar)
                        <a href="{{ route('cars.show', $relatedCar) }}" class="flex items-center justify-between rounded-2xl bg-white/5 px-4 py-4 transition hover:bg-white/10">
                            <div class="flex items-center gap-3">
                                <img src="{{ $relatedCar->image_url }}" alt="{{ $relatedCar->brand->name }} {{ $relatedCar->name }}" class="h-14 w-20 rounded-2xl object-cover">
                                <div>
                                    <div class="font-bold">{{ $relatedCar->name }}</div>
                                    <div class="text-sm text-slate-300">{{ $relatedCar->fuel ?: '-' }} · {{ $relatedCar->power ?: '-' }} ch</div>
                                </div>
                            </div>
                            <div class="text-sm font-semibold">{{ number_format((int) $relatedCar->price, 0, ',', ' ') }} €</div>
                        </a>
                    @empty
                        <div class="rounded-2xl bg-white/5 px-4 py-4 text-sm text-slate-300">Aucun autre modele disponible pour cette marque.</div>
                    @endforelse
                </div>
            </div>
        </aside>
    </section>
@endsection
