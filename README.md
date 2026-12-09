# Mini-CMS

## Description

Mini-CMS est une plateforme Laravel de publication d'articles réalisée pour l'Atelier Framework Côté Serveur à l'ISET Sidi Bouzid. Elle fournit un site public, un espace de gestion avec rôles, et une API JSON consommable par Postman, une application ou un script.

Auteur : Kadri Saif Edin, groupe MDW3.2.

## Fonctionnalités

- Consultation et recherche des articles publiés, par catégorie, tag et archive.
- Comptes auteur et administrateur, avec gestion des articles et modération dans le back-office.
- API de lecture des articles, catégories et tags, incluant pagination et filtres `category` et `tag`.
- API d'écriture des articles protégée par des jetons Sanctum, les Form Requests et `PostPolicy`.
- Tests automatisés Pest pour les pages, rôles, articles et API.

## Installation

Prérequis : PHP 8.3 ou plus avec les extensions `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3` et `zip`, Composer 2, Node.js LTS avec npm, et Git.

### Bash

```bash
git clone https://github.com/KadriSaifEdin/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

### PowerShell

```powershell
git clone https://github.com/KadriSaifEdin/mini-cms.git
Set-Location mini-cms
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

La base de données utilise SQLite, configurée dans `.env.example`. `migrate:fresh --seed` recrée la base et les données de démonstration. Le serveur de développement ouvre l'application sur [http://localhost:8000](http://localhost:8000).

## Comptes de test

Après `php artisan migrate:fresh --seed` :

| Rôle | Adresse e-mail | Mot de passe |
|---|---|---|
| Administrateur | `test@example.com` | `password` |
| Auteur | créé aléatoirement par le seeder | `password` |

## API

Toutes les réponses sont en JSON. Les listes de posts sont paginées (5 éléments par défaut, maximum 50). Les filtres `category` et `tag` acceptent les slugs existants.

### Endpoints

| Méthode | URL | Accès | Description |
|---|---|---|---|
| GET | `/api/posts` | Public | Articles publiés, pagination et filtres `category`, `tag`, `per_page` |
| GET | `/api/posts/{post}` | Public | Détail d'un article consultable |
| GET | `/api/categories` | Public | Catégories et nombre d'articles publiés |
| GET | `/api/categories/{category}` | Public | Détail d'une catégorie |
| GET | `/api/tags` | Public | Tags et nombre d'articles publiés |
| GET | `/api/tags/{tag}` | Public | Détail d'un tag |
| POST | `/api/login` | Public | Connexion et création d'un jeton |
| POST | `/api/logout` | Jeton requis | Révocation du jeton courant |
| POST | `/api/posts` | Jeton requis | Création d'un article |
| PUT/PATCH | `/api/posts/{post}` | Jeton requis | Modification autorisée par `PostPolicy` |
| DELETE | `/api/posts/{post}` | Jeton requis | Suppression autorisée par `PostPolicy` |

### Authentification par jeton

Envoyez `POST /api/login` avec `Accept: application/json` et un corps JSON contenant `email` et `password`. La réponse contient un jeton Sanctum. Pour les écritures protégées, transmettez-le dans chaque requête avec `Authorization: Bearer <jeton>`. `POST /api/logout` révoque le jeton présenté. N'enregistrez jamais un vrai jeton dans le dépôt ou dans une capture.

### Codes d'erreur

| Code | Signification |
|---|---|
| 401 | Jeton absent, invalide ou révoqué |
| 403 | L'utilisateur connecté n'est pas autorisé par la Policy |
| 404 | Article, catégorie ou tag inconnu/non consultable |
| 422 | Données invalides, filtre inconnu ou pagination hors limites |
| 204 | Déconnexion réussie, sans corps de réponse |

### Exemple curl.exe

Remplacez `VOTRE_JETON` par un jeton obtenu via `POST /api/login` :

```powershell
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

La déconnexion répond `204 No Content`.

## Captures d'écran

### Session 01

![Accueil initial](screenshots/s01-accueil.png)
![Première liste de routes](screenshots/s01-route-list.png)

### Sessions 02 à 10

![Page À propos](screenshots/s02-a-propos.png)
![Accueil avec layout](screenshots/s03-accueil.png)
![Liste des articles](screenshots/s03-articles.png)
![Détail d'un article](screenshots/s03-article.png)
![Articles session 04](screenshots/s04-articles.png)
![Pagination session 05](screenshots/s05-articles.png)
![Erreurs de validation](screenshots/s05-formulaire.png)
![Modification session 06](screenshots/s06-modification.png)
![Suppression session 06](screenshots/s06-suppression.png)
![Relations session 07](screenshots/s07-liste-relations.png)
![Détail et tags session 07](screenshots/s07-detail-tags.png)
![Formulaire avec relations](screenshots/s08-formulaire-relations.png)
![Filtre catégorie](screenshots/s08-page-categorie.png)
![Flash de création](screenshots/s09-message-flash.png)
![Article introuvable](screenshots/s09-article-introuvable.png)
![Validation administrateur](screenshots/s10-validation.png)
![Page 404](screenshots/s10-404.png)

### Sessions 11 et 12

![Compte connecté](screenshots/s11-connexion.png)
![Accès refusé à la modification d'un autre auteur](screenshots/s11-interdit.png)
![Accès administrateur refusé à un auteur](screenshots/s12-admin-interdit.png)
![Menu d'un auteur](screenshots/s12-menu-auteur.png)

### Sessions 13 à 15

![Liste paginée de l'API dans Postman](screenshots/s13-postman-liste.png)
![Validation per_page dans Postman](screenshots/s13-postman-422.png)
![Création API 201 dans Postman](screenshots/s14-postman-201.png)
![Modification non autorisée 403 dans Postman](screenshots/s14-postman-403.png)

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

Le site et l'API doivent appliquer les mêmes droits. `PostPolicy` garde la règle de propriété au même endroit : un auteur ne peut modifier ou supprimer que ses propres articles, quelle que soit la porte d'entrée. Ça évite qu'une route API devienne un moyen de contourner l'autorisation du site.

### Pourquoi preventLazyLoading est activé

Une liste d'articles affiche leur auteur, catégorie et tags. Sans chargement anticipé, l'application risque de lancer une requête séparée pour chaque relation et chaque article (problème N+1). Les contrôleurs chargent explicitement ces relations avec `with()`. En développement, `preventLazyLoading` révèle les oublis immédiatement ; en production il ne bloque pas les pages destinées aux visiteurs.

### Pourquoi l'API utilise des jetons et non la session

L'API sert aussi à des clients qui ne gardent pas une session de navigateur, comme Postman ou un script. Un jeton Bearer identifie chaque requête et peut être révoqué individuellement à la déconnexion, sans invalider les sessions web de l'utilisateur.
