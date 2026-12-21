# Stack Technique — SyndicPro

Le projet repose sur une stack web moderne et éprouvée pour garantir sécurité, transparence et maintenabilité :

- **PHP 8.5 et Laravel 13 (Backend) :** gestion des routes, contrôleurs, services métier, validation des formulaires, upload des justificatifs et rendu des vues.
- **MySQL 8.0 (Base de données) :** stockage relationnel des 6 tables principales (`syndics`, `residents`, `appartements`, `cotisations`, `depenses`, `reclamations`).
- **Blade, Tailwind CSS v4 et Preline UI (Interface web) :** création d'une interface responsive, accessible et claire sur mobile comme sur ordinateur.
- **Alpine.js (Interactions web) :** filtrage des dépenses par catégorie, filtrage des réclamations par statut, ouverture de modales d'aperçu de facture et menus sans rechargement de page.
- **Laravel Auth & Sanctum (Sécurité) :** gestion de l'authentification, des sessions, des rôles (Syndic, Résident) et des tokens API pour le futur volet mobile.
- **PHPUnit (Tests automatiques) :** tests unitaires et fonctionnels pour valider chaque route, règle de cotisation, dépense et réclamation.
- **Git & GitHub CLI (Versioning) :** suivi des branches par sprint et intégration continue.
