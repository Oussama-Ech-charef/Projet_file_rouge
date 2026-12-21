# Cabinet Médical & Téléconsultation — Projet Fil Rouge

## 1. Description du projet
Application web responsive pour un **Cabinet Médical avec Téléconsultation**. Elle permet aux patients de prendre rendez-vous en cabinet ou en vidéo, aux médecins de gérer leur agenda et leurs téléconsultations, et à l'équipe d'administrer le cabinet.

---

## 2. Contexte et objectifs
- **Établissement** : Solicode Tanger — Promotion 2026/2027.
- **Formateur référent** : ES-SARRAJ Fouad.
- **Méthodologie** : Scrum, Design Thinking, 2TUP et UML.

---

## 3. Outils et architecture
- **Backend** : PHP 8.5, Laravel 13 (architecture MVC + Contrôleurs & Services).
- **Base de données** : MySQL 8.0.
- **Frontend** : Blade, Tailwind CSS v4, Preline UI, Alpine.js.
- **Sécurité & API** : Laravel Auth, Sanctum.
- **Tests** : PHPUnit (`php artisan test`).
- **Versioning** : Git & GitHub CLI (`gh`).

---

## 4. Dossiers du projet
- [docs/](./docs/) : cadrage, vision produit, analyse et conception.
- [scrum/](./scrum/) : Product Backlog.
- [sprints/](./sprints/) : fiches de sprint, revues et rétrospectives.
- [src/](./src/) : code de l'application Laravel.

---

## 5. Démarrage rapide (Sprint 0)
```bash
cd src
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan test
```
