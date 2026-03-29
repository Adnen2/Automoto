@extends('layouts.admin')

@section('title', 'AutoAdmin | Clients')

@section('content')
    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">CRUD</p>
                <h1 class="mt-2 font-[Syne] text-4xl font-extrabold">Gestion des clients</h1>
                <p class="mt-3 text-sm leading-7 text-slate-300">Administration des comptes utilisateur avec role client uniquement.</p>
            </div>
            <a href="{{ route('admin.clients.create') }}" class="inline-flex rounded-2xl bg-blue-500 px-5 py-3 text-sm font-semibold text-slate-950">Ajouter un client</a>
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-900/70 text-left text-slate-400">
                <tr>
                    <th class="px-6 py-4">Client</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Annonces</th>
                    <th class="px-6 py-4">Sujets</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach ($clients as $client)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-white">{{ $client->full_name }}</div>
                            <div class="text-xs text-slate-400">ID #{{ $client->id }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-300">{{ $client->email }}</td>
                        <td class="px-6 py-4 text-slate-300">{{ $client->listings_count }}</td>
                        <td class="px-6 py-4 text-slate-300">{{ $client->forum_topics_count }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $client->is_active ? 'bg-emerald-500/15 text-emerald-200' : 'bg-white/5 text-slate-300' }}">
                                {{ $client->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.clients.edit', $client) }}" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10">Modifier</a>
                                <form action="{{ route('admin.clients.destroy', $client) }}" method="POST">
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
        {{ $clients->links() }}
    </div>
@endsection
