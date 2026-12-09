# Session 13 - Défi

/api/posts/3 affiche tags avec des noms : oui, les noms sont fournis par `pluck('name')` lorsque la relation est chargée.
/api/posts ne contient aucun body, /api/posts/3 en contient un : oui, `body` n'est ajouté que sur la route nommée `api.posts.show`.
Aucune LazyLoadingViolationException : oui, les relations `user`, `category` et `tags` sont chargées dans le contrôleur avant la Resource.

Pourquoi ne pas envoyer body dans la liste, et qui en profite ?
La liste reste légère et demande moins de données à transférer. Les personnes qui parcourent la liste, en particulier sur un téléphone ou une connexion lente, en profitent ; le contenu complet n'est envoyé qu'à l'ouverture de l'article.

Un brouillon renvoie 403. Quel avantage aurait un 404 pour un brouillon ?
Un 404 ne révélerait pas qu'un brouillon existe avec cet identifiant, alors qu'un 403 confirme qu'il existe mais que l'accès est refusé.