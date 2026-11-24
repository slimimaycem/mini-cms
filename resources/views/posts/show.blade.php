<x-layout>
    <x-slot:title>{{ $post['title'] }} - Mini-CMS</x-slot:title>

    <article class="max-w-2xl">
        <h1 class="text-3xl font-bold">{{ $post['title'] }}</h1>
        <p class="mt-2 text-sm text-gray-500">Publié en {{ $post['year'] }}</p>
        <p class="mt-6 text-gray-700">{{ $post['body'] }}</p>

        <p class="mt-8">
            <a href="{{ route('posts.index') }}" class="text-red-600 underline">Retour aux articles</a>
        </p>
    </article>
</x-layout>
