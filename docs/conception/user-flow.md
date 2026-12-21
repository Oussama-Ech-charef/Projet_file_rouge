# User Flow — Page d'Accueil & Prise de Rendez-vous

## 1. Acteurs et objectifs
- **Yassine (Patient) :** rechercher un médecin par spécialité/mode et réserver un créneau.
- **Dr. Salma (Médecin) :** accéder à son espace praticien pour gérer son planning.

Ces parcours s'appuient sur les [personas du projet](../analyse/personas.md).

## 2. Diagramme du parcours

```mermaid
flowchart TD
    A[Arrivée sur l'accueil /] --> B{Page chargée ?}
    B -- Non --> X[Afficher erreur et proposer de réessayer]
    X --> A
    B -- Oui --> C[Afficher Navbar, Hero et Recherche]

    C --> D{Action depuis la navigation}
    D -- Espace Patient / Médecin --> L[Ouvrir /login]
    D -- Trouver un médecin --> E[Afficher filtres, recherche et praticiens]

    E --> F{Choix de l'utilisateur}
    F -- Spécialité --> G[Filtrer par spécialité]
    F -- Mode Cabinet / Vidéo --> H[Filtrer par type de consultation]
    F -- Recherche nom/mot-clé --> I[Rechercher un praticien]

    G --> J{Des médecins correspondent ?}
    H --> J
    I --> J

    J -- Non --> K[Afficher état vide + bouton Réinitialiser]
    K --> E
    J -- Oui --> M[Afficher les cartes des médecins et prochains créneaux]

    M --> N{Action sur une carte}
    N -- Voir disponibilités / Réserver --> O[Ouvrir la modale ou fiche praticien]
    O --> P[Choisir un créneau et confirmer]
```

## 3. Cas particuliers
- **Aucun résultat :** afficher un message explicite avec un bouton pour réinitialiser les filtres.
- **Mobile (375 px) :** menu repliable, filtres défilants horizontalement et cartes en 1 colonne.
- **Créneau indisponible :** empêcher la réservation et inviter à choisir un autre horaire.
