# Product Backlog initial — SyndicPro

**Projet :** SyndicPro — Gestion de Syndic & Copropriété · Solicode Tanger  
**Product Owner :** Groupe 1  
**Statut :** Proposition initiale pour le MVP

## 1. Epics

| Epic | Objectif |
|---|---|
| **E1 — Immeuble, Appartements & Comptes** | Gérer les syndics, les résidents, les appartements et l'authentification. |
| **E2 — Gestion des Cotisations** | Suivre les paiements mensuels par appartement et consulter son historique. |
| **E3 — Transparence des Dépenses** | Publier les dépenses de l'immeuble avec photos des factures et les consulter. |
| **E4 — Réclamations & API** | Déclarer, suivre et traiter les réclamations des résidents et exposer l'API Sanctum. |

## 2. Backlog ordonné

| Ordre | ID | Epic | User Story | SP | MoSCoW |
|---:|---|---|---|---:|---|
| 1 | US-01 | E1 — Immeuble, Appartements & Comptes | En tant que **syndic**, je veux gérer la liste des appartements (`number`, `floor`, `monthly_fee`) et y associer des résidents afin de structurer l'immeuble. | 5 | Must Have |
| 2 | US-02 | E1 — Immeuble, Appartements & Comptes | En tant que **syndic** ou **résident**, je veux me connecter à mon espace sécurisé afin d'accéder aux fonctionnalités correspondant à mon rôle. | 5 | Must Have |
| 3 | US-03 | E2 — Gestion des Cotisations | En tant que **syndic**, je veux enregistrer et mettre à jour le statut des cotisations mensuelles (`month`, `amount`, `status`, `paid_at`) par appartement afin de suivre les encaissements. | 5 | Must Have |
| 4 | US-04 | E2 — Gestion des Cotisations | En tant que **résident**, je veux consulter l'historique et le statut de mes cotisations afin de vérifier mes paiements. | 3 | Must Have |
| 5 | US-05 | E3 — Transparence des Dépenses | En tant que **syndic**, je veux ajouter une dépense (`title`, `category`, `amount`, `date`) avec la photo de la facture (`receipt_image`) afin de justifier les charges. | 5 | Must Have |
| 6 | US-06 | E3 — Transparence des Dépenses | En tant que **résident**, je veux consulter les dépenses de l'immeuble, filtrer par catégorie et afficher la photo de chaque facture afin d'avoir une totale transparence. | 5 | Must Have |
| 7 | US-07 | E4 — Réclamations & API | En tant que **résident**, je veux envoyer une réclamation (`title`, `description`, `photo`) afin de signaler un problème dans l'immeuble. | 5 | Must Have |
| 8 | US-08 | E4 — Réclamations & API | En tant que **syndic**, je veux consulter toutes les réclamations et changer leur statut (`Ouverte → En cours → Résolue`) afin d'assurer le suivi des incidents. | 5 | Must Have |
| 9 | US-09 | E3 — Transparence des Dépenses | En tant que **visiteur ou résident**, je veux voir un résumé financier (total cotisations, total dépenses, solde) afin d'évaluer la santé financière de l'immeuble. | 3 | Should Have |
| 10 | US-10 | E1 — Immeuble, Appartements & Comptes | En tant que **syndic**, je veux rechercher et filtrer les appartements ou cotisations par mois/statut sans recharger la page afin de gagner du temps. | 3 | Should Have |
| 11 | US-11 | E2 — Gestion des Cotisations | En tant que **résident**, je veux télécharger ou imprimer un reçu récapitulatif de ma cotisation payée afin de conserver une preuve de paiement. | 3 | Could Have |
| 12 | US-12 | E4 — Réclamations & API | En tant qu'**application mobile cliente**, je veux accéder aux dépenses, cotisations et réclamations via une API protégée par Sanctum afin de connecter le futur client mobile. | 5 | Could Have |

## 3. Modèle de données cible (6 tables)
1. **`syndics`** : `id`, `name`, `email`, `password`, `phone`
2. **`residents`** : `id`, `name`, `email`, `password`, `phone`
3. **`appartements`** : `id`, `number`, `floor`, `monthly_fee`, `resident_id`
4. **`cotisations`** : `id`, `appartement_id`, `month`, `amount`, `status`, `paid_at`
5. **`depenses`** : `id`, `syndic_id`, `title`, `category`, `amount`, `date`, `receipt_image`
6. **`reclamations`** : `id`, `appartement_id`, `resident_id`, `title`, `description`, `photo`, `status`
