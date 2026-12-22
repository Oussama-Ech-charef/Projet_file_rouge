# Gestion Syndic — Gestion de Copropriété (Projet Fil Rouge)

## 1. Description du projet
Application web responsive pour la **gestion d'un immeuble (Gestion Syndic)**. Elle permet au syndic de gérer les **appartements**, les **résidents**, les **cotisations mensuelles**, les **dépenses** avec justificatifs photo et les **réclamations**, tout en offrant aux résidents une transparence totale sur les comptes de l'immeuble.

---

## 2. Contexte et objectifs
- **Établissement** : Solicode Tanger — Promotion 2026/2027.
- **Formateur référent** : ES-SARRAJ Fouad.
- **Méthodologie** : Scrum, Design Thinking, 2TUP et UML.

---

## 3. Outils et architecture
- **Backend** : PHP 8.5, Laravel 13 (architecture MVC + Contrôleurs & Services).
- **Base de données** : MySQL 8.0 (`users`, `appartements`, `cotisations`, `depenses`, `reclamations`, `annonces`).
- **Frontend** : Blade, Tailwind CSS v4, Preline UI, Alpine.js.
- **Sécurité & API** : Laravel Auth (rôles `syndic` / `resident`), Sanctum.
- **Tests** : PHPUnit (`php artisan test`).
- **Versioning** : Git & GitHub CLI (`gh`).

---

## 4. Dossiers du projet
- [docs/](./docs/) : cadrage, vision produit, analyse, architecture et conception.
- [scrum/](./scrum/) : Product Backlog.
- [sprints/](./sprints/) : fiches de sprint, revues et rétrospectives.
- [src/](./src/) : dossier réservé au code de l'application Laravel (vide en Sprint 0, initialisé en Sprint 1).

---

## 5. État actuel (Sprint 0)
Le Sprint 0 est consacré au cadrage, à l'analyse, à la conception et à la maquette. Le dossier `src/` reste vide jusqu'au démarrage du **Sprint 1**.
