@extends('layouts.app')

@section('title', 'AutoMoto | Voitures neuves')

@section('content')
    <section class="mt-6 rounded-[2rem] bg-white px-6 py-8 shadow-lg shadow-slate-200/60 sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Catalogue neuf</p>
                <h1 class="mt-2 text-4xl font-extrabold">Selectionnez une marque ou entrez par modele</h1>
                <p class="mt-3 max-w-3xl text-slate-500">Chaque fiche est desormais alimentee depuis la base Laravel. Vous pouvez enrichir le catalogue via le back-office puis le retrouver ici sans modifier le HTML statique.</p>
            </div>
            <div class="rounded-3xl bg-slate-100 px-5 py-4 text-sm text-slate-600">Total: {{ $featuredCars->total() }} modeles publies</div>
        </div>
    </section>

    <section class="mt-8">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @foreach ($brands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="glass-panel rounded-[1.5rem] p-4 transition hover:-translate-y-1">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl text-sm font-extrabold text-white" style="background: {{ $brand->color ?? '#1d4ed8' }};">
                            {{ $brand->logo ?: strtoupper(substr($brand->name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="font-bold">{{ $brand->name }}</div>
                            <div class="text-sm text-slate-500">{{ $brand->cars_count }} modeles</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($featuredCars as $car)
            <a href="{{ route('cars.show', $car) }}" class="overflow-hidden rounded-[1.75rem] bg-white shadow-lg shadow-slate-200/70 transition hover:-translate-y-1">
                <div class="h-48 overflow-hidden bg-slate-100">
                    <img src="{{ $car->image_url }}" alt="{{ $car->brand->name }} {{ $car->name }}" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                </div>
                <div class="p-6">
                    <div class="text-sm font-semibold text-blue-700">{{ $car->brand->name }}</div>
                    <h2 class="mt-1 text-2xl font-extrabold">{{ $car->name }}</h2>
                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm text-slate-500">
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">{{ $car->year ?: '-' }}</div>
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">{{ $car->fuel ?: '-' }}</div>
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">{{ $car->power ?: '-' }} ch</div>
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">{{ $car->consumption ?: 'N/A' }}</div>
                    </div>
                    <div class="mt-5 flex items-center justify-between">
                        <div class="text-2xl font-extrabold">{{ number_format((int) $car->price, 0, ',', ' ') }} €</div>
                        <div class="text-sm font-semibold text-blue-700">Voir la fiche</div>
                    </div>
                </div>
            </a>
        @endforeach
    </section>

    <div class="mt-8">
        {{ $featuredCars->links() }}
    </div>
@endsection
