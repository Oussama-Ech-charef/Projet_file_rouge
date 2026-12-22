# Product Backlog initial — Gestion Syndic

**Projet :** Gestion Syndic — Gestion de Copropriété · Solicode Tanger  
**Product Owner :** Groupe 1  
**Statut :** MVP Phase 1 (4 tables : `syndics`, `residents`, `appartements`, `cotisations`)

## 1. Epics

| Epic | Objectif |
|---|---|
| **E1 — Authentification & Comptes (Syndics / Résidents)** | Gérer les accès sécurisés des syndics et des résidents. |
| **E2 — Gestion des Appartements** | Enregistrer les appartements (`number`, `floor`, `monthly_fee`) et les lier aux résidents. |
| **E3 — Gestion des Cotisations** | Générer, encaisser et suivre les cotisations mensuelles par appartement. |
| **E4 — Suivi Résident & API** | Permettre aux résidents de consulter leurs paiements et préparer l'API Sanctum. |

## 2. Backlog ordonné

| Ordre | ID | Epic | User Story | SP | MoSCoW |
|---:|---|---|---|---:|---|
| 1 | US-01 | E1 — Authentification & Comptes | En tant que **syndic** ou **résident**, je veux me connecter via une page `/login` unifiée en choisissant mon rôle (**Syndic** / **Résident**) afin d'accéder à mon espace. | 5 | Must Have |
| 2 | US-02 | E1 — Authentification & Comptes | En tant que **syndic**, je veux créer et gérer les comptes des résidents (`name`, `email`, `phone`) afin de tenir à jour la liste des habitants. | 3 | Must Have |
| 3 | US-03 | E2 — Gestion des Appartements | En tant que **syndic**, je veux ajouter, modifier et consulter les appartements (`number`, `floor`, `monthly_fee`) et y associer un résident (`resident_id`) afin de structurer l'immeuble. | 5 | Must Have |
| 4 | US-04 | E3 — Gestion des Cotisations | En tant que **syndic**, je veux enregistrer les cotisations mensuelles (`month`, `amount`, `status`, `paid_at`) par appartement afin de suivre les encaissements. | 5 | Must Have |
| 5 | US-05 | E3 — Gestion des Cotisations | En tant que **syndic**, je veux marquer une cotisation comme payée avec sa date de paiement afin de mettre à jour la situation financière de l'appartement. | 3 | Must Have |
| 6 | US-06 | E3 — Gestion des Cotisations | En tant que **syndic**, je veux filtrer les cotisations par mois et par statut (`Payée` / `En attente`) et rechercher un appartement sans recharger la page afin de repérer rapidement les retards. | 5 | Must Have |
| 7 | US-07 | E4 — Suivi Résident & API | En tant que **résident**, je veux consulter l'historique et le statut de mes cotisations afin de vérifier mes paiements. | 3 | Must Have |
| 8 | US-08 | E4 — Suivi Résident & API | En tant que **syndic**, je veux voir un résumé mensuel (total attendu, total encaissé, nombre d'appartements à jour) afin de piloter la trésorerie de l'immeuble. | 3 | Should Have |
| 9 | US-09 | E4 — Suivi Résident & API | En tant que **résident**, je veux afficher ou imprimer un reçu récapitulatif d'une cotisation payée afin de conserver une preuve de paiement. | 3 | Could Have |
| 10 | US-10 | E4 — Suivi Résident & API | En tant qu'**application cliente autorisée**, je veux accéder aux appartements et cotisations via une API protégée par Sanctum afin d'intégrer le futur volet mobile. | 5 | Could Have |

## 3. Modèle de données initial (4 tables)
1. **`syndics`** : `id`, `name`, `email`, `password`, `phone`
2. **`residents`** : `id`, `name`, `email`, `password`, `phone`
3. **`appartements`** : `id`, `number`, `floor`, `monthly_fee`, `resident_id`
4. **`cotisations`** : `id`, `appartement_id`, `resident_id`, `month`, `amount`, `status`, `paid_at`
