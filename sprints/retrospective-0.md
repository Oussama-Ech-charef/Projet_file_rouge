# Rétrospective du Sprint 0 — SyndicPro

## 1. Informations
- **Sprint :** Sprint 0 — Préparation du projet et socle technique.
- **Date :** 2026-12-20.
- **Participants :** Scrum Master, Lead Tech, Équipe de développement.

## 2. Bilan

### Ce qui a bien marché
- Le cadrage (Note de cadrage, Vision, Backlog) a clarifié le périmètre autour des 6 tables (`syndics`, `residents`, `appartements`, `cotisations`, `depenses`, `reclamations`).
- La maquette interactive (Tailwind CSS + Alpine.js) a permis de valider la consultation des dépenses avec justificatifs et le suivi des réclamations sur mobile et desktop.
- Le socle Laravel 13 et le premier test `HelloWorldTest.php` passent avec succès.

### Ce qui a été difficile
- La configuration locale de MySQL nécessite la création manuelle des bases de données et la saisie du mot de passe dans `.env` et `.env.testing`.

### Ce que nous avons appris
- Toujours vérifier les assertions Blade avec caractères spéciaux (`&` échappé en `&amp;`) dans les tests PHPUnit.
- Garder les documents Markdown concis (moins de 150 lignes) et vérifier tous les liens relatifs.

## 3. Actions pour le Sprint 1
- **Action 1 — Finaliser les bases MySQL :** créer les bases de développement et de test, vérifier `.env` et `.env.testing`, puis lancer `php artisan migrate`.
- **Action 2 — Tester systématiquement les cas d'erreur :** inclure les cas 404, doublons de cotisations et validation des fichiers images dans les tests Feature PHPUnit.
- **Action 3 — Vérifier avant chaque revue :** exécuter `php artisan test` avant de marquer une User Story comme terminée.
