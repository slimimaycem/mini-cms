<x-layout>
    <x-slot:title>À propos - Mini-CMS</x-slot:title>

    <h1 class="text-3xl font-bold mb-6">À propos</h1>

    <div class="space-y-4 max-w-2xl">
        <p>Auteur : {{ $auteur }}</p>
        <p>Groupe : {{ $groupe }}</p>

        <x-alert type="info" title="Projet pédagogique">
            Mini-CMS accompagne toutes les séances de l'Atelier Framework Côté Serveur.
        </x-alert>

        <x-alert type="warning" title="Données provisoires">
            Les articles sont encore stockés dans un tableau PHP avant le passage à la base de données.
        </x-alert>
    </div>
</x-layout>
