@extends('layouts.app')

@section('title', 'AutoMoto | Comparateur')

@section('content')
    <section class="mt-6 rounded-[2rem] bg-white p-6 shadow-lg shadow-slate-200/60 sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Comparateur</p>
        <h1 class="mt-2 text-4xl font-extrabold">Vue cote a cote des modeles du moment</h1>
        <p class="mt-3 max-w-3xl text-slate-500">Le comparateur n'utilise plus un bloc statique vide: il affiche des vehicules reels de la base avec leurs informations principales.</p>

        <div class="mt-8 overflow-x-auto">
            <table class="min-w-full overflow-hidden rounded-[1.5rem]">
                <thead>
                    <tr class="bg-slate-900 text-left text-sm text-white">
                        <th class="px-5 py-4">Critere</th>
                        @foreach ($carsToCompare as $car)
                            <th class="px-5 py-4">{{ $car->brand->name }} {{ $car->name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white text-sm">
                    <tr>
                        <td class="px-5 py-4 font-semibold">Image</td>
                        @foreach ($carsToCompare as $car)
                            <td class="px-5 py-4">
                                <label for="image-{{ $car->id }}">
                                    {{ $car->name }}
                                </label>
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-5 py-4 font-semibold">Prix</td>
                        @foreach ($carsToCompare as $car)
                            <td class="px-5 py-4">{{ number_format((int) $car->price, 0, ',', ' ') }} €</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-5 py-4 font-semibold">Carburant</td>
                        @foreach ($carsToCompare as $car)
                            <td class="px-5 py-4">{{ $car->fuel ?: '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-5 py-4 font-semibold">Puissance</td>
                        @foreach ($carsToCompare as $car)
                            <td class="px-5 py-4">{{ $car->power ?: '-' }} ch</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-5 py-4 font-semibold">Consommation</td>
                        @foreach ($carsToCompare as $car)
                            <td class="px-5 py-4">{{ $car->consumption ?: 'N/A' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="px-5 py-4 font-semibold">Detail</td>
                        @foreach ($carsToCompare as $car)
                            <td class="px-5 py-4"><a href="{{ route('cars.show', $car) }}" class="font-semibold text-blue-700">Ouvrir la fiche</a></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
