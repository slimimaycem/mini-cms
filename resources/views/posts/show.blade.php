<x-layout>
    <x-slot:title>{{ $post->title }} - Mini-CMS</x-slot:title>

    <article class="max-w-2xl">
        <p class="mb-6">
            <a href="{{ route('posts.index') }}" class="text-red-600 underline">Retour aux articles</a>
        </p>

        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>

        @if ($post->excerpt)
            <p class="text-lg text-gray-600 mb-6">{{ $post->excerpt }}</p>
        @endif

        <p class="mt-2 text-sm text-gray-500">
            @if ($post->published_at)
                Publié le {{ $post->published_at->format('d/m/Y') }}
            @else
                Brouillon
            @endif
        </p>

        <div class="mt-6 whitespace-pre-line text-gray-700">{{ $post->body }}</div>

        <div class="mt-8 flex flex-wrap items-start gap-4">
            <a href="{{ route('posts.edit', $post) }}" class="rounded-md border border-indigo-600 px-4 py-2 text-sm font-medium text-indigo-600 hover:bg-indigo-50">Modifier</a>
        </div>
    </article>
</x-layout>
