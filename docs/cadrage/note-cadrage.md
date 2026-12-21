# Note de Cadrage — Cabinet Médical & Téléconsultation

**Projet :** Cabinet Médical & Téléconsultation  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Contexte et Enjeux
La gestion des rendez-vous par téléphone ou sur papier entraîne des oublis, des attentes longues et une difficulté à suivre les patients à distance.

La plateforme centralise la prise de rendez-vous (présentiel et téléconsultation), l'accès aux disponibilités des médecins et le suivi des consultations dans un espace unique.

## 2. Objectif Stratégique SMART
Concevoir et livrer une application web responsive permettant aux patients de réserver un rendez-vous ou une téléconsultation, aux médecins de gérer leur planning et aux administrateurs de superviser le cabinet.

- **Spécifique (S) :** prise de rendez-vous en ligne, gestion des créneaux médicaux et téléconsultation.
- **Mesurable (M) :** validation via les critères d'acceptation du Product Backlog et tests PHPUnit.
- **Atteignable (A) :** développement itératif organisé en Sprints Scrum.
- **Réaliste (R) :** stack Laravel 13, MySQL 8.0, Blade, Tailwind CSS, Preline UI et Alpine.js.
- **Temporel (T) :** livraison d'un MVP fonctionnel à l'issue des sprints de réalisation.

## 3. Périmètre du Projet

### In-Scope — Fonctionnalités incluses
- Consulter les médecins, spécialités et créneaux disponibles.
- Réserver, modifier ou annuler un rendez-vous (cabinet ou téléconsultation).
- Gérer le profil patient et l'historique des rendez-vous.
- Gérer l'agenda médecin, les créneaux et le statut des consultations.
- Accéder à la salle de téléconsultation (lien vidéo sécurisé et compte-rendu).
- Administrer les utilisateurs, spécialités et rôles.

### Out-of-Scope — Fonctionnalités exclues
- Paiement en ligne et facturation mutuelle automatisée.
- Dossier médical complet certifié HDS / imagerie DICOM.
- Application mobile native iOS/Android dans le MVP.
- Livraison de médicaments à domicile.
- Diagnostic automatisé par intelligence artificielle.

## 4. Parties Prenantes
- **Product Owner :** valide les priorités et les livrables de chaque Sprint.
- **Équipe de développement :** conçoit, développe et teste l'application.
- **Patients :** prennent rendez-vous et participent aux téléconsultations.
- **Médecins :** gèrent leurs créneaux et assurent les consultations.
- **Secrétariat / Admin :** supervise les plannings et les comptes.

## 5. Contraintes et Facteurs Clés de Succès
- **Techniques :** PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS, Preline UI, Alpine.js.
- **Réglementaires :** protection des données personnelles et de santé (loi marocaine 09-08).
- **Accessibilité :** interface responsive, navigation clavier et contrastes conformes WCAG 2.2.
- **Facteurs clés de succès :** simplicité de réservation, fiabilité des créneaux, sécurité des accès.

## 6. Risques et Solutions

| Risques | Solutions |
|---|---|
| Conflits de créneaux horaires | Vérification côté serveur avant confirmation du rendez-vous. |
| Retard dans les Sprints | Découper les User Stories en petites tâches priorisées (MoSCoW). |
| Fuite ou accès non autorisé aux données | Authentification Laravel, rôles/permissions et contrôle d'accès strict. |
| Dérive du périmètre | Validation formelle de tout changement par le Product Owner. |
