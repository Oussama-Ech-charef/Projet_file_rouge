# Vision Produit — Cabinet Médical & Téléconsultation

**Projet :** Cabinet Médical & Téléconsultation  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Point de Vue (POV)

| Profil | Besoin | Problème à résoudre |
|---|---|---|
| **Patients** | Trouver un médecin disponible et réserver rapidement en cabinet ou en téléconsultation. | La prise de rendez-vous par téléphone est lente et les créneaux sont peu visibles. |
| **Médecins** | Gérer leurs disponibilités et assurer le suivi des consultations à distance. | Les annulations et les rendez-vous dispersés font perdre du temps au cabinet. |
| **Secrétariat / Admin** | Superviser le planning du cabinet et les comptes utilisateurs. | Le suivi manuel augmente les risques d'erreurs et de doubles réservations. |

## 2. Vision Produit (Product Goal)
Pour les patients qui cherchent un accès rapide aux soins, les médecins qui souhaitent optimiser leur agenda et l'administration du cabinet qui veut centraliser la gestion, **Cabinet Médical & Téléconsultation** est une plateforme web responsive permettant de réserver, gérer et réaliser des consultations en présentiel ou à distance en toute simplicité.

## 3. Piliers du projet
- **Prise de rendez-vous fluide :** recherche par spécialité, affichage des créneaux libres et réservation en quelques clics.
- **Téléconsultation intégrée :** distinction claire entre rendez-vous au cabinet et consultation vidéo avec lien dédié.
- **Maîtrise du planning :** cycle de vie clair des rendez-vous (`En attente → Confirmé → Terminé / Annulé`).
- **Sécurité et confidentialité :** séparation stricte des espaces (Patient, Médecin, Admin) et protection des données.

## 4. Objectifs chiffrés (cible MVP)
- Permettre la réservation en **moins de 2 minutes** depuis mobile ou ordinateur.
- Proposer au moins **5 spécialités médicales** et **10 créneaux types** en démonstration.
- Charger les pages principales en **moins de 3 secondes**.
- Couvrir les parcours critiques par des **tests PHPUnit** automatisés.
