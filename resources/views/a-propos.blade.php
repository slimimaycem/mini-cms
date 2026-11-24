<x-layout>
    <x-slot:title>À propos - Mini-CMS</x-slot:title>

    <h1 class="text-3xl font-bold">À propos de Mini-CMS</h1>

    <p class="mt-4 text-gray-700">Auteur : {{ $auteur }}</p>
    <p class="mt-2 text-gray-700">Groupe : {{ $groupe }}</p>

    <p class="mt-6">
        <a href="/heure" class="text-red-600 underline">Heure du serveur</a>
    </p>
</x-layout>
