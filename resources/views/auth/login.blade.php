<x-layout>
    <x-slot:title>Connexion - Mini-CMS</x-slot:title>

    <x-page-header title="Connexion" subtitle="Connectez-vous pour écrire et modifier des articles." />

    @if ($errors->any())
        <x-alert type="error" title="La connexion a échoué" class="mb-6 max-w-2xl">
            Corrigez les champs signalés, puis réessayez.
        </x-alert>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="max-w-2xl space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2">
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
            <input type="password" id="password" name="password" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2">
            @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Se connecter</button>
    </form>

    <p class="mt-6 text-sm text-gray-600">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:underline">Inscrivez-vous</a>
    </p>
</x-layout>
