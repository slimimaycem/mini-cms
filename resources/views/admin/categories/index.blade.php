<x-layout>
    <x-slot:title>Catégories - Mini-CMS</x-slot:title>

    <x-page-header title="Catégories" subtitle="Gérez les catégories des articles." />

    <p class="mb-6">
        <a href="{{ route('admin.categories.create') }}" class="inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Nouvelle catégorie</a>
    </p>

    @forelse ($categories as $category)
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
                @foreach ($categories as $category)
                    <tr class="border-b border-gray-200">
                        <td class="py-2 font-medium">{{ $category->name }}</td>
                        <td class="py-2 text-gray-600">{{ $category->slug }}</td>
                        <td class="py-2">{{ $category->posts_count }}</td>
                        <td class="py-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="font-medium text-indigo-600 hover:underline">Modifier</a>

                                <details>
                                    <summary class="cursor-pointer font-medium text-red-600 hover:underline">Supprimer</summary>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="mt-2 flex items-center gap-2">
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
        <x-alert type="info" class="max-w-2xl">Aucune catégorie pour l'instant.</x-alert>
    @endforelse
</x-layout>
