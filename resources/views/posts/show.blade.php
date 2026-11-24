<x-layout>
    <x-slot:title>{{ $post['title'] }} - Mini-CMS</x-slot:title>

    <article class="max-w-2xl">
        <p class="mb-6">
            <a href="{{ route('posts.index') }}" class="text-red-600 underline">Retour aux articles</a>
        </p>

        <h1 class="text-3xl font-bold">{{ $post['title'] }}</h1>
        <p class="mt-2 text-sm text-gray-500">{{ $post['author'] }} - {{ $post['date'] }}</p>

        <div class="mt-6 space-y-4 text-gray-700">
            @foreach ($post['body'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </article>
</x-layout>
