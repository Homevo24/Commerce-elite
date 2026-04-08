# CommerceElite Data Layer Design

**Contexte :** base Laravel Breeze existante avec authentification Blade/Tailwind, tests SQLite en memoire et seul le modele `User` deja present.

**Objectif :** ajouter la couche de donnees initiale de CommerceElite pour la gestion des produits, ventes, epargne, reserves, recommandations IA et alertes de stock.

## Decisions

- Etendre `users` avec les parametres boutique et financiers demandes.
- Introduire 7 nouvelles tables metier reliees a `users`, `sales` et `products` via cles etrangeres explicites.
- Garder une modelisation simple et Laravel-native : scopes Eloquent, casts natifs, accessors metier et seeders deterministes.
- Valider le travail via TDD en trois blocs : migrations, modeles, seeders.

## Contraintes

- Conserver la compatibilite avec la base actuelle du projet.
- Respecter exactement les enums, valeurs par defaut et comportements de suppression demandes.
- Produire des seeders realistes pour un contexte de boutique beninoise en FCFA.
