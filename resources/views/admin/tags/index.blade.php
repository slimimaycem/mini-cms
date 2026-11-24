<x-layout>
    <x-slot:title>Tags - Mini-CMS</x-slot:title>

    <x-page-header title="Tags" subtitle="Gérez les tags des articles." />

    <p class="mb-6">
        <a href="{{ route('admin.tags.create') }}" class="inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Nouveau tag</a>
    </p>

    @forelse ($tags as $tag)
        <table class="w-full max-w-3xl text-left text-sm">
            <thead class="border-b border-gray-300 text-gray-600">
                <tr>
                    <th class="py-2">Nom</th>
                    <th class="py-2">Slug</th>
                    <th class="py-2">Articles</th>
                    <th class="py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tags as $tag)
                    <tr class="border-b border-gray-200">
                        <td class="py-2 font-medium">{{ $tag->name }}</td>
                        <td class="py-2 text-gray-600">{{ $tag->slug }}</td>
                        <td class="py-2">{{ $tag->posts_count }}</td>
                        <td class="py-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('admin.tags.edit', $tag) }}" class="font-medium text-indigo-600 hover:underline">Modifier</a>

                                <details>
                                    <summary class="cursor-pointer font-medium text-red-600 hover:underline">Supprimer ce tag ? Il sera retiré de ses articles.</summary>
                                    <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" class="mt-2 flex items-center gap-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-sm font-medium text-white hover:bg-red-700">Confirmer</button>
                                    </form>
                                </details>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @empty
        <x-alert type="info" class="max-w-2xl">Aucun tag pour l'instant.</x-alert>
    @endforelse
</x-layout>
