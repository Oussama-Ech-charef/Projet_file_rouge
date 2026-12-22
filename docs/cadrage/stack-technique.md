# Stack Technique — Gestion Syndic

Le projet repose sur une stack web moderne et éprouvée pour garantir sécurité, fiabilité et maintenabilité :

- **PHP 8.5 et Laravel 13 (Backend) :** gestion des routes, contrôleurs, services métier, validation des formulaires et rendu des vues.
- **MySQL 8.0 (Base de données) :** stockage relationnel des 4 tables initiales (`syndics`, `residents`, `appartements`, `cotisations`).
- **Blade, Tailwind CSS v4 et Preline UI (Interface web) :** création d'une interface responsive, accessible et claire sur mobile comme sur ordinateur.
- **Alpine.js (Interactions web) :** filtrage des appartements et cotisations par mois/statut, ouverture de modales de reçu et menus sans rechargement de page.
- **Laravel Auth & Sanctum (Sécurité) :** gestion de l'authentification, des sessions, des rôles (Syndic, Résident) et des tokens API.
- **PHPUnit (Tests automatiques) :** tests unitaires et fonctionnels pour valider chaque route et règle de cotisation.
- **Git & GitHub CLI (Versioning) :** suivi des branches par sprint et intégration continue.
