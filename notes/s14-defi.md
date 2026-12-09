# Session 14 - Défi

Connexion enregistre le jeton toute seule : oui, le script Post-response copie `token` dans la variable de collection après une réponse 201.
Créer un article répond 201 sans copier le jeton : oui en suivant Connexion, car la requête utilise Bearer `{{token}}`. Cette séquence n'a pas été rejouée dans l'interface Postman de cette session.
Le fichier exporté ne contient aucun jeton : oui, la valeur exportée de `token` est vide ; seul le placeholder `{{token}}` apparaît.

Le dépôt est public. Que risquez-vous si le fichier exporté contient un jeton, et comment l'annuler ?
N'importe qui peut agir en mon nom jusqu'à la révocation du jeton ; par défaut, il n'expire pas. Je peux appeler `/api/logout` avec ce jeton ou supprimer sa ligne de `personal_access_tokens`.

Pourquoi les écritures de l'API passent-elles par les Form Requests et PostPolicy plutôt que par des règles écrites dans Api\PostController ?
Les règles restent uniques et cohérentes entre le site et l'API. Une modification de la PostPolicy ou d'une Form Request s'applique aux deux entrées et évite que leurs autorisations divergent.