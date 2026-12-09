# Progression du projet Mini-CMS

## État général

Session 11 terminée et publiée. Session 12 tâches 1 à 5 et défi implémentés/testés; arrêt au début du livrable, avant captures, README final, tag et push.

## Session 11

| ID | Exigence | État | Notes |
|---|---|---|---|
| S11-T01 | Ajouter la colonne `role` et le compte administrateur de démonstration | TESTED | Migration appliquée; données existantes non réinitialisées. |
| S11-T02 | Inscription, connexion, déconnexion et protection `auth`/`guest` | TESTED | Routes et contrôleurs ajoutés; mot de passe haché et session régénérée. |
| S11-T03 | Attacher chaque nouvel article à l’utilisateur connecté | TESTED | Création via `$request->user()->posts()`. |
| S11-T04 | Réserver la gestion des catégories aux administrateurs | TESTED | Gate `manage-categories`, contrôleur, Form Requests et menu. |
| S11-T05 | Appliquer la PostPolicy et tester les autorisations | TESTED | Tests `AuthTest` et `AuthorizationTest`; suite complète verte. |
| S11-T06 | Défi : Mes articles, se souvenir de moi, tests et note | TESTED | `my-posts`, cookie remember, 2 tests Authorization ajoutés, note rédigée. |
| S11-T07 | Mettre à jour le README et capturer les deux états demandés | TESTED | README modifié; les deux captures sont présentes. |
| S11-T08 | Commit README, tag `lab-06` et vérification GitHub | IN PROGRESS | README final prêt; commit/tag/push à vérifier. |

### Fichiers modifiés ou ajoutés

- Routes, contrôleurs d’authentification, Gate, PostPolicy, Form Requests et vues d’authentification.
- Modèle utilisateur, migration de rôle, factory, seeder, navigation et affichage des articles.
- Tests Feature ajustés et ajout de `AuthTest` et `AuthorizationTest`.
- README mis à jour; migration du rôle ajoutée à la base locale.

### Vérifications

- Migration `2026_12_09_120000_add_role_to_users_table`: Ran.
- `route:list --middleware=auth`: 20 routes avec `my-posts` (19 sans le défi).
- `route:list --middleware=guest`: 4 routes.
- Tests Pest: 68 passés, 187 assertions.
- Syntaxe PHP: tous les fichiers PHP modifiés ou ajoutés passent `php -l`.
- `git diff --check`: aucune erreur de whitespace (avertissements de conversion CRLF sur deux vues).

### Captures et note terminées

- `screenshots/s11-connexion.png`: reçue et enregistrée; le nom et « Vous êtes connecté. » sont visibles.
- `screenshots/s11-interdit.png`: reçue et enregistrée; l’écran montre bien 403 « This action is unauthorized. »
- `notes/s11-defi.md`: rédigée avec les réponses et explications du défi.

### Décisions et problèmes

- Le test standard `php artisan test` n’a pas pu lire le bootstrap à cause de `is_readable()` qui retourne faux sur les fichiers du dépôt sous cet environnement. La suite a été lancée avec un fichier PHPUnit temporaire sans ce bootstrap redondant; les 68 tests ont passé. Le fichier temporaire a été supprimé.
- Commits S11 avant livrable: `a0493a1` (auth/écritures), `a6f150d` (Gate), `3f3a917` (Policy), `a7f97b6` (Défi).
- `lab-06` et le push restent à faire dans le livrable.

## Session 12

| ID | Exigence | État | Notes |
|---|---|---|---|
| S12-T01 | Middleware `admin` sur `/admin` | VALIDATED | 12 routes admin et auteur refusé; commit `f967981`. |
| S12-T02 | Gate `manage-tags` dans contrôleur, requests et menu | VALIDATED | Commit `a844db7`. |
| S12-T03 | Policy `view/create/update/delete` et scope `visibleTo` | VALIDATED | Brouillons visibles par auteur/admin seulement; commit `c0eefc6`. |
| S12-T04 | Tests d'accès admin et visibilité | VALIDATED | AdminAccessTest 7, PostVisibilityTest 5; commit `0361b75`. |
| S12-T05 | Comparaison Livewire dans README | VALIDATED | 10 critères et comparaison rédigée; commit `b4f944d`. |
| S12-T06 | Défi gestion rôles, Gate::before, note | VALIDATED | 14 routes admin, UserRoleTest 2; commits `ee2b1bb`, `75acc44`, `3c45436`. |
| S12-T07 | Captures, README final, commit/tag/push | IN PROGRESS | Deux captures reçues et README actualisé; commit/tag/push à terminer. |

Tests Session 12: Pest 85 passés, 229 assertions. Le runner standard n'a pas pu lire son bootstrap; exécution réussie via configuration temporaire supprimée ensuite.
