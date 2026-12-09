<x-layout>
    <x-slot:title>Inscription - Mini-CMS</x-slot:title>
    <div class="max-w-lg">
        <h1 class="text-3xl font-bold mb-6">Créer un compte</h1>
        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <label class="block">Nom<input name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded border-gray-300"></label>
            @error('name')<p class="text-red-700">{{ $message }}</p>@enderror
            <label class="block">Adresse e-mail<input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded border-gray-300"></label>
            @error('email')<p class="text-red-700">{{ $message }}</p>@enderror
            <label class="block">Mot de passe<input type="password" name="password" required class="mt-1 w-full rounded border-gray-300"></label>
            @error('password')<p class="text-red-700">{{ $message }}</p>@enderror
            <label class="block">Confirmer le mot de passe<input type="password" name="password_confirmation" required class="mt-1 w-full rounded border-gray-300"></label>
            <button class="rounded bg-indigo-600 px-4 py-2 text-white">S'inscrire</button>
        </form>
    </div>
</x-layout>
