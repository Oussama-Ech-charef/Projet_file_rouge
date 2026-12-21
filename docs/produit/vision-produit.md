# Vision Produit — SyndicPro

**Projet :** SyndicPro — Gestion de Syndic & Copropriété  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Point de Vue (POV)

| Profil | Besoin | Problème à résoudre |
|---|---|---|
| **Syndic** | Suivre les cotisations, enregistrer les dépenses avec justificatifs et traiter les incidents. | La gestion manuelle sur papier ou tableur génère des erreurs, des retards et des tensions. |
| **Résidents** | Voir où va l'argent de la copropriété et signaler rapidement un problème. | Le manque de transparence sur les factures crée de la méfiance et des réclamations répétitives. |

## 2. Vision Produit (Product Goal)
Pour les syndics qui souhaitent professionnaliser la gestion de leur immeuble et les résidents qui exigent de la transparence sur les charges communes, **SyndicPro** est une plateforme web responsive permettant de suivre les cotisations, publier les dépenses avec photos de factures et gérer les réclamations en toute simplicité.

## 3. Piliers du projet
- **Transparence financière :** chaque dépense publiée est accompagnée de sa catégorie, son montant, sa date et la photo du reçu (`receipt_image`).
- **Suivi clair des cotisations :** état mensuel par appartement (`Payé` / `En attente`) et historique complet.
- **Réactivité sur les incidents :** déclaration de réclamation avec photo et suivi du cycle de traitement (`Ouverte → En cours → Résolue`).
- **Sécurité et séparation des espaces :** accès dédié pour le syndic (administration) et pour chaque résident (consultation et réclamations).

## 4. Objectifs chiffrés (cible MVP)
- Permettre la déclaration d'une réclamation ou la saisie d'une dépense en **moins de 1 minute**.
- Couvrir les **6 entités cœur** (`syndics`, `residents`, `appartements`, `cotisations`, `depenses`, `reclamations`).
- Charger les tableaux de bord principaux en **moins de 3 secondes**.
- Couvrir les parcours critiques par des **tests PHPUnit** automatisés.
