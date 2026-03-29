@extends('layouts.admin')

@section('title', 'AutoAdmin | Marques')

@section('content')
    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">CRUD</p>
                <h1 class="mt-2 font-[Syne] text-4xl font-extrabold">Gestion des marques</h1>
                <p class="mt-3 text-sm leading-7 text-slate-300">Creation, mise a jour et suppression des constructeurs.</p>
            </div>
            <a href="{{ route('admin.brands.create') }}" class="inline-flex rounded-2xl bg-blue-500 px-5 py-3 text-sm font-semibold text-slate-950">Ajouter une marque</a>
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-900/70 text-left text-slate-400">
                <tr>
                    <th class="px-6 py-4">Marque</th>
                    <th class="px-6 py-4">Pays</th>
                    <th class="px-6 py-4">Modeles</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach ($brands as $brand)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl text-sm font-bold text-white" style="background: {{ $brand->color ?: '#2563eb' }}">
                                    {{ $brand->logo ?: strtoupper(substr($brand->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-white">{{ $brand->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $brand->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-300">{{ $brand->country ?: '-' }}</td>
                        <td class="px-6 py-4 text-slate-300">{{ $brand->cars_count }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $brand->is_active ? 'bg-emerald-500/15 text-emerald-200' : 'bg-white/5 text-slate-300' }}">
                                {{ $brand->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10">Modifier</a>
                                <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl bg-red-500/15 px-4 py-2 text-xs font-semibold text-red-200 transition hover:bg-red-500/25">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <div class="mt-6">
        {{ $brands->links() }}
    </div>
@endsection
