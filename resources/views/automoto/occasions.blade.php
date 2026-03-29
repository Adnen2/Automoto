@extends('layouts.app')

@section('title', 'AutoMoto | Occasions')

@section('content')
    <section class="mt-6 grid gap-8 xl:grid-cols-[1.15fr_0.85fr]">
        <div>
            <div class="mb-5">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Marche occasion</p>
                <h1 class="mt-2 text-4xl font-extrabold">Annonces publiees et depots a moderer</h1>
                <p class="mt-3 text-slate-500">Les annonces visibles ci-dessous proviennent de <code>listings</code>. Les nouveaux depots sont enregistres avec validation admin avant publication.</p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-2">
                @forelse ($listings as $listing)
                    <article class="overflow-hidden rounded-[1.75rem] bg-white shadow-lg shadow-slate-200/70">
                        <div class="relative h-44 overflow-hidden bg-slate-100">
                            <img src="{{ $listing->car->image_url }}" alt="{{ $listing->car->brand->name }} {{ $listing->car->name }}" class="h-full w-full object-cover">
                            <div class="absolute inset-0 flex items-end justify-between bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent p-5 text-white">
                                <div class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em]">{{ $listing->car->brand->name }}</div>
                                <div class="rounded-full bg-black/20 px-3 py-1 text-xs font-semibold">{{ $listing->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="text-xl font-extrabold">{{ $listing->car->name }}</h2>
                                    <p class="mt-1 text-sm text-slate-500">{{ $listing->year }} · {{ $listing->fuel }}</p>
                                </div>
                                <div class="text-xl font-extrabold text-amber-600">{{ number_format((int) $listing->price, 0, ',', ' ') }} €</div>
                            </div>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                                <span class="rounded-full bg-slate-100 px-3 py-2">{{ number_format((int) $listing->km, 0, ',', ' ') }} km</span>
                                <span class="rounded-full bg-slate-100 px-3 py-2">{{ $listing->location ?: 'Tunisie' }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-2">{{ $listing->user?->full_name ?? 'Membre AutoMoto' }}</span>
                            </div>
                            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $listing->notes ?: 'Aucune precision complementaire.' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-[1.75rem] border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500">
                        Aucune annonce active pour le moment.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $listings->links() }}
            </div>
        </div>

        <aside class="glass-panel rounded-[2rem] p-6">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Depot</p>
                <h2 class="mt-2 text-3xl font-extrabold">Publier une annonce</h2>
                <p class="mt-3 text-sm leading-7 text-slate-500">Le formulaire cree un vehicule occasion non publie et une annonce en attente. L'admin peut ensuite la moderer depuis son dashboard.</p>
            </div>

            <form action="{{ route('occasions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Marque</label>
                    <select name="brand_id" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500">
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" @selected(old('brand_id') == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Modele</label>
                        <input type="text" name="model" value="{{ old('model') }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500" placeholder="Ex: Clio">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Annee</label>
                        <input type="number" name="year" value="{{ old('year') }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500" placeholder="2022">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Kilometrage</label>
                        <input type="number" name="km" value="{{ old('km') }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500" placeholder="45000">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Prix</label>
                        <input type="number" name="price" value="{{ old('price') }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500" placeholder="15000">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Carburant</label>
                        <select name="fuel" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500">
                            @foreach (['Essence', 'Diesel', 'Hybride', 'Electrique'] as $fuel)
                                <option value="{{ $fuel }}" @selected(old('fuel') === $fuel)>{{ $fuel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Localisation</label>
                        <input type="text" name="location" value="{{ old('location') }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500" placeholder="Tunis">
                    </div>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                    <textarea name="notes" rows="5" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-blue-500" placeholder="Etat du vehicule, options, historique...">{{ old('notes') }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-full bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">Envoyer pour validation</button>
            </form>
        </aside>
    </section>
@endsection
