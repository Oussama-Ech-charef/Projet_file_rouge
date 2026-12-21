# Revue du Sprint 0 — Cabinet Médical & Téléconsultation

## 1. Informations
- **Sprint :** Sprint 0 — Préparation, cadrage et socle Laravel.
- **Date :** 2026-12-20.
- **Participants :** Product Owner, Scrum Master, Équipe de développement.
- **But :** Valider les livrables du Sprint 0 et décider du passage au Sprint 1.

## 2. Présentation de la maquette
La maquette d'accueil est disponible dans [docs/conception/maquettes/index.html](../docs/conception/maquettes/index.html) selon le [User Flow](../docs/conception/user-flow.md) et l'[UI Kit](../docs/conception/ui-kit.md) :
- Affichage responsive (1 colonne sur mobile, 2 sur tablette, 3 sur desktop) avec menu mobile.
- Filtrage par spécialité médicale et option « Téléconsultation uniquement ».
- Recherche en direct par nom de médecin ou spécialité et état vide avec réinitialisation.
- Modale de prise de rendez-vous (choix Cabinet / Téléconsultation et créneau horaire).

**Remarque pour le Sprint 1 :** séparer l'espace public (recherche et prise de RDV) des espaces authentifiés (Patient, Médecin, Admin) et implémenter la consultation détaillée d'un praticien avec gestion d'erreur 404.

## 3. Livrables présentés
- **Cadrage & Produit :** [note-cadrage.md](../docs/cadrage/note-cadrage.md), [stack-technique.md](../docs/cadrage/stack-technique.md), [vision-produit.md](../docs/produit/vision-produit.md) — acceptés.
- **Backlog :** [product-backlog.md](../scrum/product-backlog.md) (Epics E1 à E4, US-01 à US-12) — accepté.
- **Analyse & Conception :** [empathie.md](../docs/analyse/empathie.md), [personas.md](../docs/analyse/personas.md), [user-flow.md](../docs/conception/user-flow.md), [ui-kit.md](../docs/conception/ui-kit.md) — acceptés.
- **Socle Laravel (`src/`) :** Laravel v13.48.0 (PHP 8.5.12), `.env` et `.env.testing` préparés pour MySQL (`cabinet_medical` et `cabinet_medical_test`), route `/hello` (`HelloWorldController` + `hello.blade.php`).
- **Tests vérifiés :** `php artisan test` exécuté avec succès (**3 tests passés, 5 assertions**), incluant `HelloWorldTest.php`.

## 4. Décision
- **Décision : GO** — Le Sprint 0 est validé ; l'équipe peut démarrer le Sprint 1.
