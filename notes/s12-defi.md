# Session 12 - Défi

1. Pourquoi `role` n'est-il pas dans `#[Fillable]`, et comment votre contrôleur le modifie-t-il quand même ?

`role` donne un niveau d'accès au compte. Je le garde hors de `#[Fillable]` pour empêcher qu'un formulaire ou un tableau de données rempli par l'utilisateur puisse choisir son propre rôle par affectation de masse. Dans la page d'administration, je vérifie d'abord la capacité `changeRole`, je valide que la valeur reçue est `author` ou `admin`, puis j'assigne cette valeur directement à l'utilisateur et j'appelle `save()`. Ainsi, seule l'action autorisée de l'administrateur modifie le rôle.

2. Pourquoi le callback de `Gate::before` doit-il renvoyer `null`, et non `false`, pour un auteur ?

Pour un auteur, `null` signifie que le callback général ne tranche pas : Laravel continue vers le Gate ou la méthode de Policy qui connaît la règle précise. Un `false` serait un refus final. L'auteur perdrait alors aussi les droits que sa Policy lui accorde, comme modifier son propre article. L'exception `changeRole` laisse également la Policy dédiée empêcher l'administrateur de changer son propre rôle.
