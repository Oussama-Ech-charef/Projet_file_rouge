# User Flow — Suivi des Appartements & Cotisations

## 1. Acteurs et objectifs
- **Karim (Syndic) :** gérer les résidents, les appartements et suivre les cotisations mensuelles (`Payée` / `En attente`).
- **Salma (Résidente) :** consulter le statut de ses cotisations et afficher le reçu d'un paiement.

Ces parcours s'appuient sur les [personas du projet](../analyse/personas.md).

## 2. Diagramme du parcours

```mermaid
flowchart TD
    A[Arrivée sur l'accueil /] --> B{Page chargée ?}
    B -- Non --> X[Afficher erreur et proposer de réessayer]
    X --> A
    B -- Oui --> C[Afficher Navbar, Synthèse Immeuble et Cotisations]

    C --> D{Action depuis la navigation}
    D -- Connexion --> L[Ouvrir /login et choisir Syndic ou Résident]
    D -- Consulter les cotisations --> E[Afficher filtres par statut et recherche appartement]

    E --> F{Choix de l'utilisateur}
    F -- Statut Payée / En attente --> G[Filtrer les cotisations par statut]
    F -- Recherche appartement ou résident --> I[Rechercher un appartement]

    G --> J{Des résultats correspondent ?}
    I --> J

    J -- Non --> K[Afficher état vide + bouton Réinitialiser]
    K --> E
    J -- Oui --> M[Afficher les cartes appartements et cotisations]

    M --> N{Action sur un appartement}
    N -- Voir le reçu / détail --> O[Ouvrir la modale avec le reçu de cotisation]
```

## 3. Cas particuliers
- **Aucun résultat :** afficher un message explicite avec un bouton pour réinitialiser les filtres.
- **Mobile (375 px) :** menu repliable, filtres accessibles et cartes en 1 colonne.
- **Cotisation déjà payée :** empêcher une double validation pour le même couple `(appartement_id, month)`.
