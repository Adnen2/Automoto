@extends('layouts.app')

@section('title', 'AutoMoto | Forum')

@section('content')
    <section class="mt-6 grid gap-8 xl:grid-cols-[0.9fr_1.1fr]">
        <div class="space-y-6">
            <div class="rounded-[2rem] bg-white p-6 shadow-lg shadow-slate-200/60">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-blue-600">Communaute</p>
                <h1 class="mt-2 text-4xl font-extrabold">Forum AutoMoto</h1>
                <p class="mt-3 text-slate-500">Creation de sujets et commentaires relies aux utilisateurs connectes.</p>

                <form action="{{ route('forum.topics.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Titre</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-blue-500" placeholder="Ex: Quelle compacte hybride choisir ?">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Categorie</label>
                        <select name="category" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-blue-500">
                            @foreach (['Questions', 'Avis', 'Conseils', 'Actualites'] as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Contenu</label>
                        <textarea name="content" rows="5" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-blue-500" placeholder="Detaillez votre sujet...">{{ old('content') }}</textarea>
                    </div>
                    <button type="submit" class="rounded-full bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">Publier le sujet</button>
                </form>
            </div>

            <div class="space-y-4">
                @foreach ($topics as $topic)
                    <a href="{{ route('forum.show', $topic) }}" class="block rounded-[1.75rem] bg-white p-5 shadow-lg shadow-slate-200/60 transition hover:-translate-y-1 {{ $selectedTopic && $selectedTopic->id === $topic->id ? 'ring-2 ring-blue-500' : '' }}">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">{{ $topic->category }}</div>
                                <h2 class="mt-2 text-xl font-extrabold">{{ $topic->title }}</h2>
                                <p class="mt-3 text-sm text-slate-500">{{ $topic->user?->full_name ?? 'Membre AutoMoto' }} · {{ $topic->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="rounded-full bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600">{{ $topic->comments_count }} rep.</div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div>
                {{ $topics->links() }}
            </div>
        </div>

        <div>
            @if ($selectedTopic)
                <article class="rounded-[2rem] bg-white p-6 shadow-lg shadow-slate-200/60">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-blue-700">{{ $selectedTopic->category }}</span>
                        <span class="text-sm text-slate-500">{{ $selectedTopic->user?->full_name ?? 'Membre AutoMoto' }}</span>
                        <span class="text-sm text-slate-400">{{ $selectedTopic->created_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="mt-4 text-4xl font-extrabold">{{ $selectedTopic->title }}</h2>
                    <p class="mt-5 text-base leading-8 text-slate-600">{{ $selectedTopic->content }}</p>
                </article>

                <section class="mt-6 rounded-[2rem] bg-slate-900 p-6 text-white shadow-xl shadow-slate-900/20">
                    <div class="flex items-center justify-between">
                        <h3 class="text-2xl font-extrabold">Commentaires</h3>
                        <div class="text-sm text-slate-300">{{ $selectedTopic->comments->count() }} message(s)</div>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($selectedTopic->comments as $comment)
                            <div class="rounded-[1.5rem] bg-white/5 px-5 py-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="font-bold">{{ $comment->user?->full_name ?? 'Membre AutoMoto' }}</div>
                                    <div class="text-xs text-slate-300">{{ $comment->created_at->diffForHumans() }}</div>
                                </div>
                                <p class="mt-3 text-sm leading-7 text-slate-200">{{ $comment->content }}</p>
                            </div>
                        @empty
                            <div class="rounded-[1.5rem] bg-white/5 px-5 py-4 text-sm text-slate-300">Aucun commentaire pour le moment.</div>
                        @endforelse
                    </div>

                    <form action="{{ route('forum.comments.store', $selectedTopic) }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-200">Repondre</label>
                            <textarea name="content" rows="4" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition placeholder:text-slate-400 focus:border-blue-400" placeholder="Votre commentaire..."></textarea>
                        </div>
                        <button type="submit" class="rounded-full bg-amber-400 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-300">Publier le commentaire</button>
                    </form>
                </section>
            @else
                <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white px-6 py-16 text-center text-slate-500 shadow-lg shadow-slate-200/60">
                    Aucun sujet disponible.
                </div>
            @endif
        </div>
    </section>
@endsection
