# Rétrospective du Sprint 0 — Gestion Syndic

## 1. Informations
- **Sprint :** Sprint 0 — Préparation du projet et socle technique.
- **Date :** 2026-12-20.
- **Participants :** Scrum Master, Lead Tech, Équipe de développement.

## 2. Bilan

### Ce qui a bien marché
- Le cadrage (Note de cadrage, Vision, Backlog) a clarifié le périmètre autour des 6 tables (`users`, `appartements`, `cotisations`, `depenses`, `reclamations`, `annonces`).
- La maquette interactive (Tailwind CSS + Alpine.js) a permis de valider le suivi des cotisations par appartement et la lecture des quittances sur mobile et desktop.
- Le dossier `src/` est resté vide comme prévu pour séparer la phase de conception de la phase de développement.

### Ce qui a été difficile
- La configuration locale de MySQL nécessite la création manuelle des bases de données et l'installation des dépendances (`composer install`) dans un nouvel environnement.

### Ce que nous avons appris
- Toujours vérifier les assertions Blade avec caractères spéciaux (`&` échappé en `&amp;`) dans les tests PHPUnit.
- Garder les documents Markdown concis (moins de 150 lignes) et vérifier tous les liens relatifs.

## 3. Actions pour le Sprint 1
- **Action 1 — Finaliser les bases MySQL :** créer les bases de développement et de test, configurer `.env` et `.env.testing`, puis lancer `php artisan migrate` pour les 6 tables.
- **Action 2 — Tester systématiquement les cas d'erreur :** inclure les cas 404 et doublons de cotisations `(appartement_id, month)` dans les tests Feature PHPUnit.
- **Action 3 — Vérifier avant chaque revue :** exécuter `php artisan test` avant de marquer une User Story comme terminée.
