<header class="bg-white border-b border-gray-200">
    <nav class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center gap-2" aria-label="Navigation principale">
        <a href="{{ route('home') }}" class="font-bold text-lg text-indigo-600 mr-4">Mini-CMS</a>

        <x-nav-link to="home">Accueil</x-nav-link>
        <x-nav-link to="posts.index" match="posts.*">Articles</x-nav-link>
        <x-nav-link to="time">Heure</x-nav-link>
        <x-nav-link to="about">À propos</x-nav-link>

        @auth
            <span class="ml-auto text-sm text-gray-600">{{ auth()->user()->name }}</span>
            <x-nav-link to="my-posts">Mes articles</x-nav-link>
            @can('manage-categories')
                <x-nav-link to="admin.categories.index" match="admin.categories.*">Catégories</x-nav-link>
            @endcan
            @can('manage-tags')
                <x-nav-link to="admin.tags.index" match="admin.tags.*">Tags</x-nav-link>
            @endcan
            @can('manage-tags')
                <x-nav-link to="admin.users.index" match="admin.users.*">Utilisateurs</x-nav-link>
            @endcan
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-indigo-600 hover:underline">Déconnexion</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:underline">Connexion</a>
            <a href="{{ route('register') }}" class="text-sm text-indigo-600 hover:underline">Inscription</a>
        @endauth
    </nav>
</header>
