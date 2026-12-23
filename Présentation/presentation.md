---
marp: true
theme: default
size: 16:9
paginate: true
---

<!-- _class: title-slide -->

<div class="brand-row">
  <img src="images/ofppt.png" alt="Logo OFPPT" />
  <img src="images/solicode.png" alt="Logo SOLICODE" />
</div>

# Gestion Syndic — Projet Fil Rouge

Oussama Ech-charef  
Encadrant : ES-Sarraj Fouad  
Solicode Tanger · Promotion 2026/2027

<!--
Bonjour à tous.
Je présente mon projet Gestion Syndic.
C'est une application web pour gérer un immeuble.
-->

---

## Table des matières

1. **Remerciements & Introduction**
2. **Contexte du projet**
3. **Méthode de travail** (Scrum, 2TUP, Design Thinking)
4. **Planification & Branche fonctionnelle**
5. **Carte d'empathie, Problème & Idéation**
6. **Cas d'utilisation & Stack technologique**
7. **Architecture, Maquettes & Diagramme de classes**
8. **Réalisation (Sprint 0) & Conclusion**

<!--
Voici le plan de ma présentation.
Je parle d'abord du besoin et de la méthode.
Puis je montre l'architecture, la maquette et le résultat du Sprint 0.
-->

---

## Remerciements

- **ES-SARRAJ Fouad** : notre formateur pour son aide et ses conseils.
- **Solicode Tanger** : toute l'équipe pédagogique pour cette formation.
- **Groupe 1** : mes collègues pour le travail en équipe.

<!--
Je remercie mon formateur ES-SARRAJ Fouad pour son aide.
Je remercie aussi l'équipe de Solicode Tanger.
Enfin, je remercie mes collègues du Groupe 1.
-->

---

## Introduction

- Beaucoup d'immeubles utilisent encore un cahier papier pour les comptes.
- Cela cause des oublis de paiement et un manque de transparence.
- **Gestion Syndic** est une application web (**Laravel 13**) pour gérer un immeuble.
- Plus tard, elle sera liée à une application mobile (**Kotlin**).

<!--
Beaucoup d'immeubles utilisent un cahier papier.
Cela crée des oublis et des problèmes entre voisins.
Gestion Syndic est une application web faite avec Laravel 13.
-->

---

## Contexte du projet

- **Établissement :** Solicode Tanger — Promotion 2026/2027.
- **Objectif :** remplacer le papier par une plateforme claire et accessible.
- **Deux rôles :** **Syndic** (gestion) et **Résident** (consultation).
- **Périmètre :** gestion d'un seul immeuble avec **6 tables**.

<!--
Nous faisons ce projet à Solicode Tanger.
Il y a deux rôles : le syndic et le résident.
L'application gère un seul immeuble avec 6 tables.
-->

---

## Méthode de travail

- **Scrum :** travail organisé en Sprints courts et réguliers.
- **Processus 2TUP :** séparation entre branche fonctionnelle et branche technique.
- **Design Thinking :** comprendre les besoins avant de coder.

<!--
Nous utilisons trois méthodes pour travailler.
Scrum aide à avancer en Sprints courts.
2TUP et Design Thinking aident à bien préparer le projet.
-->

---

<!-- _class: image-only -->

## Scrum

![Méthode Scrum](images/scrum.jpeg)

<!--
Voici le schéma de la méthode Scrum.
Le travail est divisé en étapes appelées Sprints.
À la fin de chaque Sprint, nous faisons un contrôle.
-->

---

<!-- _class: image-only -->

## Processus 2TUP

![Processus 2TUP](images/Cycle_en_Y.jpeg)

<!--
Voici le processus 2TUP en forme de Y.
À gauche, nous avons la branche fonctionnelle.
À droite, nous avons la branche technique.
-->

---

<!-- _class: image-only -->

## Design Thinking

![Design Thinking](images/design_thinking.jpeg)

<!--
Le Design Thinking a cinq étapes simples.
Nous commençons par comprendre les utilisateurs.
Ensuite, nous faisons une maquette et un test.
-->

---

## Planification

- **Sprint 0 (Terminé) :** cadrage, analyse, maquette, architecture et rapport.
- **Sprint 1 (À venir) :** migrations des 6 tables, `/login` unifié, espaces `/syndic` et `/resident`.
- **Sprints suivants :** dépenses, réclamations, annonces et API **Sanctum** pour **Kotlin**.

<!--
Le Sprint 0 est terminé maintenant.
Dans le Sprint 1, nous allons créer la base de données et le login.
Plus tard, nous ajouterons l'API Sanctum pour Kotlin.
-->

---

## Branche fonctionnelle

- **Syndic (`/syndic`) :** gérer résidents, appartements, cotisations, dépenses, réclamations et annonces.
- **Résident (`/resident`) :** voir ses cotisations, les factures, les annonces et envoyer une réclamation.
- **Accueil (`/`) :** statistiques publiques générales sans données personnelles.

<!--
Le syndic gère tout l'immeuble dans son espace.
Le résident voit ses paiements, les factures et les annonces.
La page d'accueil est publique sans données privées.
-->

---

## Carte d'empathie

- **Karim (Syndic) :** veut suivre les paiements et justifier chaque dépense sans cahier papier.
- **Salma (Résidente) :** veut voir ses cotisations, les factures et signaler un problème avec photo.

<!--
Nous avons étudié deux personnes : Karim et Salma.
Karim est le syndic et il veut gagner du temps.
Salma est résidente et elle veut voir les comptes clairs.
-->

---

## Définition du problème

- Les cotisations mensuelles sur papier sont parfois oubliées.
- Les résidents ne voient pas les factures des dépenses communes.
- Les réclamations par téléphone ou WhatsApp ne sont pas suivies.

<!--
Avec le papier, le syndic oublie parfois des paiements.
Les résidents ne voient pas les factures des dépenses.
Les réclamations sur WhatsApp sont souvent perdues.
-->

---

## Idéation

- Page d'accueil (`/`) publique sans données personnelles.
- Page `/login` unique avec redirection automatique selon `users.role`.
- Cotisations par mois (`YYYY-MM`) avec quittance imprimable.
- Dépenses avec photo de facture (`receipt_image`) et suivi des réclamations.

<!--
Nous proposons une page /login simple et unique.
Le rôle redirige automatiquement l'utilisateur vers son espace.
Chaque dépense a une photo de facture pour la transparence.
-->

---

## Cas d'utilisation

- **Syndic :** créer comptes résidents, gérer appartements, générer cotisations, publier dépenses et annonces, traiter réclamations.
- **Résident :** consulter ses cotisations, voir dépenses et annonces, envoyer une réclamation.

<!--
Le syndic peut ajouter, modifier et gérer toutes les données.
Il valide aussi les paiements et traite les réclamations.
Le résident peut consulter ses informations et envoyer un problème.
-->

---

## Stack technologique

- **Backend :** PHP 8.5 · Laravel 13 (`MVC + Services`)
- **Base de données :** MySQL 8.0 (`6 tables`)
- **Frontend :** Blade · Tailwind CSS v4 · Alpine.js · Preline UI · Vite
- **Sécurité & API :** Laravel Auth (`users.role`) · Sanctum (futur client **Kotlin**)
- **Tests :** PHPUnit (`php artisan test`)

<!--
Le backend utilise PHP 8.5 et Laravel 13.
Les données sont dans MySQL 8.0.
Le design utilise Blade, Tailwind CSS et Alpine.js.
-->

---

<!-- _class: diagram-slide -->

## Architecture

![diagram architecture](images/architecture.jpeg)

<!--
Voici l'architecture de notre application.
L'utilisateur passe par l'accueil ou par /login.
Ensuite Laravel utilise les Controllers, les Services et MySQL.
-->

---

## Maquettes

- Maquette réalisée dans `docs/conception/maquettes/index.html` (**Tailwind CSS + Alpine.js**).
- Page d'accueil publique avec synthèse mensuelle de l'immeuble.
- Modale `/login` unifiée avec redirection automatique selon le rôle.

<!--
La maquette est faite avec Tailwind CSS et Alpine.js.
Elle montre la page d'accueil avec des chiffres publics.
Il y a aussi une modale /login simple.
-->

---

<!-- _class: diagram-slide -->

## Diagramme de classes (6 tables)

![Diagramme de classes](images/diagramme-classes.jpeg)

<!--
Voici le diagramme de classes avec 6 tables.
User est lié aux appartements, cotisations, dépenses et annonces.
Appartement est lié aux cotisations et aux réclamations.
-->

---

## Réalisation (Sprint 0)

- Dépôt Git structuré (`docs/`, `scrum/`, `sprints/`, `Rapport/`, `Présentation/`).
- Dossier `src/` vide en Sprint 0 (le développement **Laravel 13** débute en **Sprint 1**).
- Base documentaire et maquette validées pour démarrer le **Sprint 1**.

<!--
En Sprint 0, nous avons organisé tout le projet.
Le dossier src est encore vide comme prévu.
La documentation et la maquette sont prêtes pour le Sprint 1.
-->

---

## Conclusion

- Le **Sprint 0** de **Gestion Syndic** est terminé et validé.
- L'architecture à **6 tables** (`users`, `appartements`, `cotisations`, `depenses`, `reclamations`, `annonces`) est prête.
- Prochaine étape : développement du **Sprint 1** avec **Laravel 13** et **PHPUnit**.

<!--
Le Sprint 0 est fini et validé.
Notre architecture et notre maquette sont claires.
Merci pour votre attention, avez-vous des questions ?
-->
