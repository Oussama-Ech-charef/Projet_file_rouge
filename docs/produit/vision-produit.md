# Vision Produit — Gestion Syndic

**Projet :** Gestion Syndic — Gestion de Copropriété  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Point de Vue (POV)

| Profil | Besoin | Problème à résoudre |
|---|---|---|
| **Syndic** | Gérer les appartements, associer les résidents et suivre les cotisations mensuelles. | Le suivi sur cahier ou tableur génère des oublis, des doublons et des retards de paiement. |
| **Résidents** | Connaître clairement le statut de leurs cotisations et leur historique de paiement. | Le manque de suivi structuré crée des malentendus sur les mois payés ou en attente. |

## 2. Vision Produit (Product Goal)
Pour les syndics qui souhaitent structurer la gestion de leur immeuble et les résidents qui veulent suivre leurs paiements en toute clarté, **Gestion Syndic** est une plateforme web responsive (Laravel) appelée à s'étendre vers une application mobile (Kotlin), démarrant par le pilotage des appartements, des résidents et des cotisations mensuelles (`MVP 1`) avant d'intégrer dépenses, réclamations et annonces (`MVP 2`).

## 3. Piliers du projet (Phase 1)
- **Référentiel immeuble clair :** fiche complète par appartement (`number`, `floor`, `monthly_fee`) liée à son résident.
- **Suivi mensuel des cotisations :** état par mois et par appartement (`Payée` / `En attente`) avec date de paiement (`paid_at`).
- **Transparence pour les résidents :** accès direct à l'historique personnel des cotisations et aux justificatifs de paiement.
- **Sécurité et séparation des espaces :** accès dédié pour le syndic (gestion) et pour chaque résident (consultation).

## 4. Objectifs chiffrés (cible MVP)
- Enregistrer le paiement d'une cotisation en **moins de 30 secondes**.
- Couvrir les **4 entités initiales** (`syndics`, `residents`, `appartements`, `cotisations`).
- Charger les tableaux de suivi en **moins de 3 secondes**.
- Couvrir les parcours critiques par des **tests PHPUnit** automatisés.
