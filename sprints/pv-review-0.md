# Revue du Sprint 0 — Gestion Syndic

## 1. Informations
- **Sprint :** Sprint 0 — Préparation, cadrage et socle Laravel.
- **Date :** 2026-12-20.
- **Participants :** Product Owner, Scrum Master, Équipe de développement.
- **But :** Valider les livrables du Sprint 0 et décider du passage au Sprint 1.

## 2. Présentation de la maquette
La maquette d'accueil est disponible dans [docs/conception/maquettes/index.html](../docs/conception/maquettes/index.html) selon le [User Flow](../docs/conception/user-flow.md) et l'[UI Kit](../docs/conception/ui-kit.md) :
- Affichage responsive (Hero asymétrique, cartes appartements/cotisations en 2 colonnes sur desktop et 1 sur mobile).
- Synthèse mensuelle de l'immeuble (cotisations encaissées, appartements à jour, reste à percevoir).
- Filtrage des cotisations par statut (`Payée` / `En attente`) et recherche par appartement ou résident avec état vide et réinitialisation.
- Modale de quittance de paiement avec détails du résident, étage, date de paiement et montant mensuel.

**Remarque pour le Sprint 1 :** séparer les espaces authentifiés (`/syndic` et `/resident`) via `/login` unifié avec choix du rôle, et créer les 7 migrations (`syndics`, `residents`, `appartements`, `cotisations` incluant `resident_id`, `depenses`, `reclamations`, `annonces`).

## 3. Livrables présentés
- **Cadrage & Produit :** [note-cadrage.md](../docs/cadrage/note-cadrage.md), [stack-technique.md](../docs/cadrage/stack-technique.md), [vision-produit.md](../docs/produit/vision-produit.md) — acceptés.
- **Backlog :** [product-backlog.md](../scrum/product-backlog.md) (Epics E1 à E4, US-01 à US-10) — accepté.
- **Analyse & Conception :** [empathie.md](../docs/analyse/empathie.md), [personas.md](../docs/analyse/personas.md), [user-flow.md](../docs/conception/user-flow.md), [ui-kit.md](../docs/conception/ui-kit.md) — acceptés.
- **Socle Laravel (`src/`) :** Laravel v13.48.0 (PHP 8.5.12), route `/hello` (`HelloWorldController` + `hello.blade.php`).

## 4. Décision
- **Décision : GO** — Le Sprint 0 est validé ; l'équipe peut démarrer le Sprint 1.
