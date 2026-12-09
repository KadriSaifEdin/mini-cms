# Session 11 - Défi

/mes-articles ne montre que mes articles, brouillons compris : oui
Un visiteur qui ouvre /mes-articles arrive sur /connexion : oui
Le cookie remember_web_ apparaît quand la case est cochée : oui, le test de connexion avec l'option remember vérifie le cookie et le remember_token.
Les deux nouveaux tests passent et php artisan test est vert : oui

Pourquoi partir de $request->user()->posts() plutôt que de Post::where('user_id', $request->user()->id) ?
La relation part de l'utilisateur authentifié et limite automatiquement les résultats à ses articles. L'identifiant de l'auteur ne vient donc ni du formulaire ni de l'URL.

Pourquoi la case remember ne doit-elle pas être dans le tableau passé à Auth::attempt() ?
Auth::attempt() traite les clés du tableau, sauf password, comme des colonnes de la table users. La table n'a pas de colonne remember; l'option doit être passée comme second argument booléen.
