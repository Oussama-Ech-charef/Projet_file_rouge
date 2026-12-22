# Vision Produit — Gestion Syndic

**Projet :** Gestion Syndic — Gestion de Copropriété  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Point de Vue (POV)

| Profil | Besoin | Problème à résoudre |
|---|---|---|
| **Syndic** | Suivre les cotisations, publier les dépenses avec justificatifs et traiter les réclamations. | La gestion sur papier ou tableur génère des erreurs, des retards et des tensions. |
| **Résidents** | Vérifier leurs paiements, voir les factures de l'immeuble et signaler un problème. | Le manque de transparence sur les charges crée de la méfiance et des relances répétées. |

## 2. Vision Produit (Product Goal)
Pour les syndics qui souhaitent structurer la gestion de leur immeuble et les résidents qui exigent de la transparence sur les charges communes, **Gestion Syndic** est une plateforme web responsive (Laravel) appelée à s'étendre vers une application mobile (Kotlin), permettant de gérer les appartements, les cotisations mensuelles, les dépenses avec photos de factures et les réclamations.

## 3. Piliers du projet
- **Référentiel immeuble clair :** fiche complète par appartement (`number`, `floor`, `monthly_fee`) liée à son résident.
- **Suivi mensuel des cotisations :** état par mois (`YYYY-MM`) et par appartement (`Payée` / `En attente`) avec historique conservé par résident.
- **Transparence financière :** chaque dépense publiée est accompagnée de sa catégorie, son montant, sa date et la photo du reçu (`receipt_image`).
- **Réactivité sur les incidents :** déclaration de réclamation avec photo et suivi du statut (`Ouverte → En cours → Résolue`).

## 4. Objectifs chiffrés (cible MVP)
- Enregistrer une cotisation, une dépense ou une réclamation en **moins de 1 minute**.
- Couvrir les **7 entités cœur** (`syndics`, `residents`, `appartements`, `cotisations`, `depenses`, `reclamations`, `annonces`).
- Charger les tableaux de suivi en **moins de 3 secondes**.
- Couvrir les parcours critiques par des **tests PHPUnit** automatisés.
