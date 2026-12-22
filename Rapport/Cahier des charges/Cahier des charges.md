L'application **Gestion Syndic** gère **un seul immeuble** avec **deux rôles** : le **Syndic** et le **Résident**.

### Fonctionnalités principales
- **Page d'accueil (`/`) :** informations générales de l'immeuble, sans données personnelles des résidents.
- **Connexion (`/login`) :** une seule page (email + mot de passe) avec redirection automatique selon le rôle (`syndic` ou `resident`).
- **Espace Syndic (`/syndic`) :**
  - Gérer les résidents et les appartements (`number`, `floor`, `monthly_fee`).
  - Générer les cotisations du mois (`YYYY-MM`) et valider les paiements en **MAD**.
  - Ajouter les dépenses avec la photo de la facture (`receipt_image`).
  - Traiter les réclamations (`open`, `in_progress`, `resolved`).
  - Publier des annonces pour les résidents.
- **Espace Résident (`/resident`) :**
  - Voir son appartement, ses cotisations et imprimer sa quittance.
  - Voir les dépenses de l'immeuble, les annonces et envoyer une réclamation.
