# Revue du Sprint 0 — SyndicPro

## 1. Informations
- **Sprint :** Sprint 0 — Préparation, cadrage et socle Laravel.
- **Date :** 2026-12-20.
- **Participants :** Product Owner, Scrum Master, Équipe de développement.
- **But :** Valider les livrables du Sprint 0 et décider du passage au Sprint 1.

## 2. Présentation de la maquette
La maquette d'accueil est disponible dans [docs/conception/maquettes/index.html](../docs/conception/maquettes/index.html) selon le [User Flow](../docs/conception/user-flow.md) et l'[UI Kit](../docs/conception/ui-kit.md) :
- Affichage responsive (1 colonne sur mobile, 2 sur tablette, 3 sur desktop) avec menu mobile.
- Synthèse financière de l'immeuble (cotisations encaissées, dépenses justifiées, réclamations actives).
- Filtrage des dépenses par catégorie et recherche en direct par mot-clé avec état vide et réinitialisation.
- Modale d'aperçu de la facture (`receipt_image`) et section de suivi des réclamations (`Ouverte`, `En cours`, `Résolue`).

**Remarque pour le Sprint 1 :** séparer les espaces authentifiés (Syndic et Résident), créer les 6 migrations (`syndics`, `residents`, `appartements`, `cotisations`, `depenses`, `reclamations`) et sécuriser l'upload des photos de factures et réclamations.

## 3. Livrables présentés
- **Cadrage & Produit :** [note-cadrage.md](../docs/cadrage/note-cadrage.md), [stack-technique.md](../docs/cadrage/stack-technique.md), [vision-produit.md](../docs/produit/vision-produit.md) — acceptés.
- **Backlog :** [product-backlog.md](../scrum/product-backlog.md) (Epics E1 à E4, US-01 à US-12) — accepté.
- **Analyse & Conception :** [empathie.md](../docs/analyse/empathie.md), [personas.md](../docs/analyse/personas.md), [user-flow.md](../docs/conception/user-flow.md), [ui-kit.md](../docs/conception/ui-kit.md) — acceptés.
- **Socle Laravel (`src/`) :** Laravel v13.48.0 (PHP 8.5.12), `.env` et `.env.testing` préparés, route `/hello` (`HelloWorldController` + `hello.blade.php`).
- **Tests vérifiés :** `php artisan test` exécuté avec succès (**3 tests passés**), incluant `HelloWorldTest.php`.

## 4. Décision
- **Décision : GO** — Le Sprint 0 est validé ; l'équipe peut démarrer le Sprint 1.
