# Stack Technique — Gestion Syndic

Le projet repose sur une stack web moderne et éprouvée pour garantir sécurité, transparence et maintenabilité :

- **PHP 8.5 et Laravel 13 (Backend) :** gestion des routes, contrôleurs, services métier, validation des formulaires, upload des justificatifs et rendu des vues.
- **MySQL 8.0 (Base de données) :** stockage relationnel des 6 tables principales (`users`, `appartements`, `cotisations`, `depenses`, `reclamations`, `annonces`).
- **Blade, Tailwind CSS v4 et Preline UI (Interface web) :** création d'une interface responsive, accessible et claire sur mobile comme sur ordinateur.
- **Alpine.js (Interactions web) :** filtrage des cotisations, dépenses et réclamations, modales de reçu/facture et menus sans rechargement de page.
- **Laravel Auth & Sanctum (Sécurité) :** gestion de l'authentification (table `users` avec rôles `syndic` et `resident`) et des tokens API pour le futur client mobile Kotlin.
- **PHPUnit (Tests automatiques) :** tests unitaires et fonctionnels pour valider chaque route, règle de cotisation, dépense et réclamation.
- **Git & GitHub CLI (Versioning) :** suivi des branches par sprint et intégration continue.
