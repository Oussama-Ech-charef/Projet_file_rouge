# Product Backlog initial — Gestion Syndic

**Projet :** Gestion Syndic — Gestion de Copropriété · Solicode Tanger  
**Product Owner :** Groupe 1  
**Statut :** Backlog cible (7 tables : `syndics`, `residents`, `appartements`, `cotisations`, `depenses`, `reclamations`, `annonces`)

## 1. Epics

| Epic | Objectif |
|---|---|
| **E1 — Authentification, Résidents & Appartements** | Gérer les accès (`/login` unifié), les résidents et les appartements. |
| **E2 — Gestion des Cotisations** | Générer, encaisser et suivre les cotisations mensuelles par appartement et résident. |
| **E3 — Transparence des Dépenses** | Publier les dépenses de l'immeuble avec photos des factures et les consulter. |
| **E4 — Réclamations & API** | Déclarer, suivre et traiter les réclamations des résidents et exposer l'API Sanctum. |

## 2. Backlog ordonné

| Ordre | ID | Epic | User Story | SP | MoSCoW |
|---:|---|---|---|---:|---|
| 1 | US-01 | E1 — Authentification, Résidents & Appartements | En tant que **syndic** ou **résident**, je veux me connecter via `/login` en choisissant mon rôle (**Syndic** / **Résident**) afin d'accéder à mon espace. | 5 | Must Have |
| 2 | US-02 | E1 — Authentification, Résidents & Appartements | En tant que **syndic**, je veux gérer les résidents et les appartements (`number`, `floor`, `monthly_fee`, `resident_id`) afin de structurer l'immeuble. | 5 | Must Have |
| 3 | US-03 | E2 — Gestion des Cotisations | En tant que **syndic**, je veux générer les cotisations du mois (`YYYY-MM`) et marquer celles qui sont payées (`paid_at`) afin de suivre les encaissements. | 5 | Must Have |
| 4 | US-04 | E2 — Gestion des Cotisations | En tant que **résident**, je veux consulter l'historique de mes cotisations et imprimer ma quittance afin de vérifier mes paiements. | 3 | Must Have |
| 5 | US-05 | E3 — Transparence des Dépenses | En tant que **syndic**, je veux ajouter une dépense (`title`, `category`, `amount`, `date`) avec la photo de la facture (`receipt_image`) afin de justifier les charges. | 5 | Must Have |
| 6 | US-06 | E3 — Transparence des Dépenses | En tant que **résident**, je veux consulter les dépenses de l'immeuble, filtrer par catégorie et afficher la photo de chaque facture afin d'avoir une totale transparence. | 5 | Must Have |
| 7 | US-07 | E4 — Réclamations & API | En tant que **résident**, je veux envoyer une réclamation (`title`, `description`, `photo`) afin de signaler un problème dans l'immeuble. | 5 | Must Have |
| 8 | US-08 | E4 — Réclamations & API | En tant que **syndic**, je veux consulter toutes les réclamations et changer leur statut (`Ouverte → En cours → Résolue`) afin d'assurer le suivi des incidents. | 5 | Must Have |
| 9 | US-09 | E3 — Transparence des Dépenses | En tant que **syndic** ou **résident**, je veux voir le solde de l'immeuble (total cotisations payées − total dépenses) afin d'évaluer la situation financière. | 3 | Should Have |
| 10 | US-10 | E4 — Réclamations & API | En tant qu'**application mobile Kotlin**, je veux accéder aux données via une API protégée par Sanctum afin de connecter le client mobile. | 5 | Could Have |

## 3. Modèle de données (7 tables)
1. **`syndics`** : `id`, `name`, `email`, `password`, `phone`
2. **`residents`** : `id`, `name`, `email`, `password`, `phone`
3. **`appartements`** : `id`, `number`, `floor`, `monthly_fee`, `resident_id`
4. **`cotisations`** : `id`, `appartement_id`, `resident_id`, `month`, `amount`, `status`, `paid_at`
5. **`depenses`** : `id`, `syndic_id`, `title`, `category`, `amount`, `date`, `receipt_image`
6. **`reclamations`** : `id`, `appartement_id`, `resident_id`, `title`, `description`, `photo`, `status`
7. **`annonces`** : `id`, `syndic_id`, `title`, `content`, `image`, `published_at`
