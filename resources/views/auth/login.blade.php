<x-layout>
    <x-slot:title>Connexion - Mini-CMS</x-slot:title>
    <div class="max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Connexion</h1>
        @if ($errors->any())
            <x-alert type="error" class="mb-4">Identifiants incorrects.</x-alert>
        @endif
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <label class="block">Adresse e-mail<input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded border-gray-300"></label>
            <label class="block">Mot de passe<input type="password" name="password" required class="mt-1 w-full rounded border-gray-300"></label>
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1" class="rounded border-gray-300"> Se souvenir de moi</label>
            <button class="rounded bg-indigo-600 px-4 py-2 text-white">Se connecter</button>
        </form>
    </div>
</x-layout>
