<x-layout>
    <x-slot:title>Accueil - Mini-CMS</x-slot:title>

    <section class="py-10">
        <h1 class="text-4xl font-bold mb-4">Bienvenue sur Mini-CMS</h1>
        <p class="text-gray-700">Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13).</p>
        <p class="mt-6">
            <a href="{{ route('posts.index') }}" class="inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Voir les articles</a>
        </p>
    </section>

    <h2 class="text-2xl font-bold mb-4">Derniers articles publiés</h2>

    <div class="grid gap-6 md:grid-cols-2">
        @forelse ($latestPosts as $post)
            <x-post-card :post="$post" />
        @empty
            <x-alert type="warning" title="Aucun article" class="md:col-span-2">
                Il n'y a pas encore d'article publié.
            </x-alert>
        @endforelse
    </div>
</x-layout>
