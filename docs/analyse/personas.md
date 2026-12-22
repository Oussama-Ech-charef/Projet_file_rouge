# Personas — Gestion Syndic

## 1. Persona Primaire 1 — Karim (Syndic de l'immeuble)
- **Âge :** 42 ans · **Profil :** Syndic bénévole ou gestionnaire d'un immeuble de 24 appartements à Tanger.
- **Citation :** « Je veux gérer les appartements, les cotisations, les factures et les réclamations au même endroit. »
- **Objectifs :**
  - Gérer les résidents (`name`, `email`, `phone`) et les appartements (`number`, `floor`, `monthly_fee`).
  - Suivre les cotisations mensuelles (`month`, `amount`, `status`, `paid_at`) et repérer les retards.
  - Publier chaque dépense avec sa catégorie et la photo du reçu (`receipt_image`).
  - Mettre à jour le statut des réclamations envoyées par les habitants.
- **Frustrations :**
  - Cahiers papier et fichiers Excel difficiles à partager.
  - Appels répétés des résidents demandant des justificatifs de dépenses.
- **Scénario d'usage :** Karim se connecte sur `/login` (redirigé automatiquement vers `/syndic` selon son rôle), marque la cotisation de décembre de l'appartement 12 comme payée, ajoute une facture d'ascenseur avec photo et passe une réclamation en statut *En cours*.

## 2. Persona Primaire 2 — Salma (Résidente / Copropriétaire)
- **Âge :** 34 ans · **Profil :** Propriétaire occupante, utilise principalement son smartphone.
- **Citation :** « Je veux vérifier mes cotisations, voir les factures de l'immeuble et envoyer mes réclamations en 1 minute. »
- **Objectifs :**
  - Consulter le statut (`Payée` / `En attente`) et l'historique de ses cotisations.
  - Consulter la liste des dépenses de l'immeuble et afficher les reçus photo.
  - Envoyer une réclamation avec titre, description et photo du problème.
- **Frustrations :**
  - Absence de visibilité sur l'utilisation du budget de la copropriété.
  - Aucune trace écrite lorsqu'un problème est signalé par téléphone.
- **Scénario d'usage :** Salma se connecte sur `/login` (redirigée automatiquement vers `/resident` selon son rôle), vérifie sa cotisation de décembre, consulte la dernière facture d'électricité, puis soumet une réclamation avec photo pour une ampoule grillée au 3e étage.
