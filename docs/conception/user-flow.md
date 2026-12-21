# User Flow — Consultation des Dépenses & Gestion des Réclamations

## 1. Acteurs et objectifs
- **Salma (Résidente) :** consulter les dépenses de l'immeuble avec les photos des factures, vérifier ses cotisations et envoyer une réclamation.
- **Karim (Syndic) :** accéder à son espace de gestion pour suivre les cotisations, publier des dépenses et traiter les réclamations.

Ces parcours s'appuient sur les [personas du projet](../analyse/personas.md).

## 2. Diagramme du parcours

```mermaid
flowchart TD
    A[Arrivée sur l'accueil /] --> B{Page chargée ?}
    B -- Non --> X[Afficher erreur et proposer de réessayer]
    X --> A
    B -- Oui --> C[Afficher Navbar, Synthèse Immeuble et Dépenses]

    C --> D{Action depuis la navigation}
    D -- Espace Syndic / Résident --> L[Ouvrir /login]
    D -- Consulter les dépenses --> E[Afficher filtres, recherche et cartes de dépenses]

    E --> F{Choix de l'utilisateur}
    F -- Catégorie --> G[Filtrer par catégorie : Entretien, Électricité, Ascenseur...]
    F -- Recherche mot-clé --> I[Rechercher une dépense]

    G --> J{Des dépenses correspondent ?}
    I --> J

    J -- Non --> K[Afficher état vide + bouton Réinitialiser]
    K --> E
    J -- Oui --> M[Afficher les dépenses et justificatifs]

    M --> N{Action sur une dépense}
    N -- Voir la facture --> O[Ouvrir la modale avec la photo du reçu]
    C --> P[Accéder à la section Réclamations]
    P --> Q[Soumettre ou suivre une réclamation avec photo et statut]
```

## 3. Cas particuliers
- **Aucun résultat :** afficher un message explicite avec un bouton pour réinitialiser les filtres.
- **Mobile (375 px) :** menu repliable, filtres défilants horizontalement et cartes en 1 colonne.
- **Justificatif manquant ou erreur d'upload :** afficher un message de validation clair sans bloquer la consultation des autres dépenses.
