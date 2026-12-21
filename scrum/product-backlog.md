# Product Backlog initial — Cabinet Médical & Téléconsultation

**Projet :** Cabinet Médical & Téléconsultation · Solicode Tanger  
**Product Owner :** Groupe 1  
**Statut :** Proposition initiale pour le MVP

## 1. Epics

| Epic | Objectif |
|---|---|
| **E1 — Découverte & Prise de RDV** | Rechercher un médecin, filtrer par spécialité et réserver un créneau. |
| **E2 — Espace Patient** | Gérer son profil, ses rendez-vous et accéder aux téléconsultations. |
| **E3 — Espace Médecin & Téléconsultation** | Gérer ses disponibilités, valider les RDV et rédiger un compte-rendu. |
| **E4 — Administration & Sécurité** | Administrer les médecins, spécialités, rôles et API. |

## 2. Backlog ordonné

| Ordre | ID | Epic | User Story | SP | MoSCoW |
|---:|---|---|---|---:|---|
| 1 | US-01 | E1 — Découverte & Prise de RDV | En tant que **patient**, je veux consulter la liste des médecins et leurs spécialités afin de choisir le praticien adapté à mon besoin. | 3 | Must Have |
| 2 | US-02 | E1 — Découverte & Prise de RDV | En tant que **patient**, je veux filtrer les médecins par spécialité et type (cabinet / téléconsultation) afin de trouver rapidement un créneau. | 3 | Must Have |
| 3 | US-03 | E1 — Découverte & Prise de RDV | En tant que **patient**, je veux voir les créneaux disponibles d'un médecin et réserver un rendez-vous afin de confirmer ma consultation. | 5 | Must Have |
| 4 | US-04 | E2 — Espace Patient | En tant que **patient**, je veux créer un compte et me connecter afin de gérer mes rendez-vous et mes informations personnelles. | 5 | Must Have |
| 5 | US-05 | E2 — Espace Patient | En tant que **patient**, je veux consulter l'historique de mes rendez-vous et annuler un créneau à l'avance afin de gérer mes imprévus. | 3 | Must Have |
| 6 | US-06 | E3 — Espace Médecin & Téléconsultation | En tant que **médecin**, je veux définir mes plages horaires de disponibilité afin que les patients ne réservent que sur mes heures d'ouverture. | 5 | Must Have |
| 7 | US-07 | E3 — Espace Médecin & Téléconsultation | En tant que **médecin**, je veux consulter mon planning du jour et changer le statut d'un rendez-vous afin de suivre mes consultations. | 5 | Must Have |
| 8 | US-08 | E3 — Espace Médecin & Téléconsultation | En tant que **médecin**, je veux générer un lien de téléconsultation et ajouter un compte-rendu afin d'assurer la consultation à distance. | 8 | Must Have |
| 9 | US-09 | E1 — Découverte & Prise de RDV | En tant que **visiteur**, je veux rechercher un médecin par nom ou mot-clé sans recharger la page afin de gagner du temps. | 5 | Should Have |
| 10 | US-10 | E4 — Administration & Sécurité | En tant qu'**administrateur**, je veux gérer les comptes médecins, les spécialités et les permissions afin de garantir la sécurité du cabinet. | 8 | Must Have |
| 11 | US-11 | E2 — Espace Patient | En tant que **patient**, je veux recevoir un récapitulatif et télécharger le compte-rendu de ma téléconsultation afin de conserver mon suivi. | 3 | Could Have |
| 12 | US-12 | E4 — Administration & Sécurité | En tant qu'**application cliente autorisée**, je veux accéder aux créneaux disponibles via une API protégée par Sanctum afin d'intégrer d'autres services. | 5 | Could Have |

## 3. Règles de gestion principales
- Un créneau réservé ne peut pas être réservé simultanément par un autre patient.
- Cycle de vie d'un rendez-vous : **En attente → Confirmé → Terminé** (ou **Annulé**).
- Les données médicales et comptes-rendus ne sont accessibles qu'au patient concerné et à son médecin.
