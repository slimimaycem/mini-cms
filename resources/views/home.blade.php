<x-layout>
    <x-slot:title>Accueil - Mini-CMS</x-slot:title>

    <section class="py-10">
        <h1 class="text-4xl font-bold mb-4">Bienvenue sur Mini-CMS</h1>
        <p class="text-gray-700">Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13).</p>
        <p class="mt-6">
            <a href="{{ route('posts.index') }}" class="inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Voir les articles</a>
        </p>

        <x-alert type="success" title="Sprint en cours" class="mt-8 max-w-2xl">
            Les composants Blade évitent de recopier le même code HTML dans chaque page.
        </x-alert>
    </section>
</x-layout>
