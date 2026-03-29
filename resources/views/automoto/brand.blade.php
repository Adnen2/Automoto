@extends('layouts.app')

@section('title', 'AutoMoto | '.$brand->name)

@section('content')
    <section class="mt-6 rounded-[2rem] bg-white px-6 py-8 shadow-lg shadow-slate-200/60 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-center">
            <div class="flex h-20 w-20 items-center justify-center rounded-[1.75rem] text-2xl font-extrabold text-white shadow-lg" style="background: {{ $brand->color ?? '#1d4ed8' }};">
                {{ $brand->logo ?: strtoupper(substr($brand->name, 0, 2)) }}
            </div>
            <div class="flex-1">
                <a href="{{ route('cars.catalog') }}" class="text-sm font-semibold text-blue-700">Retour au catalogue</a>
                <h1 class="mt-2 text-4xl font-extrabold">{{ $brand->name }}</h1>
                <p class="mt-2 text-slate-500">{{ $brand->country ?: 'Constructeur' }} · {{ $brand->cars->count() }} modele(s) neuf(s) publie(s)</p>
            </div>
        </div>
    </section>

    <section class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($brand->cars as $car)
            <a href="{{ route('cars.show', $car) }}" class="overflow-hidden rounded-[1.75rem] bg-white shadow-lg shadow-slate-200/70 transition hover:-translate-y-1">
                <div class="h-48 overflow-hidden bg-slate-100">
                    <img src="{{ $car->image_url }}" alt="{{ $brand->name }} {{ $car->name }}" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                </div>
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-sm font-semibold text-blue-700">{{ $car->year ?: 'Nouveau' }}</div>
                            <h2 class="mt-1 text-2xl font-extrabold">{{ $car->name }}</h2>
                        </div>
                        <div class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $car->fuel ?: '-' }}</div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2 text-sm text-slate-500">
                        <span class="rounded-full bg-slate-100 px-3 py-2">{{ $car->power ?: '-' }} ch</span>
                        <span class="rounded-full bg-slate-100 px-3 py-2">{{ $car->consumption ?: 'N/A' }}</span>
                    </div>
                    <div class="mt-6 flex items-center justify-between">
                        <div class="text-2xl font-extrabold">{{ number_format((int) $car->price, 0, ',', ' ') }} €</div>
                        <div class="text-sm font-semibold text-blue-700">Ouvrir</div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full rounded-[1.75rem] border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500">
                Aucun modele publie pour cette marque.
            </div>
        @endforelse
    </section>
@endsection
