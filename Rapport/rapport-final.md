---
layout: default
title: Rapport
---

# Rapport

#### Table des matières

- [Remerciements](#remerciements)
- [Introduction](#introduction)
- [Contexte du projet](#contexte-du-projet)
- [Cahier des charges](#cahier-des-charges)
- [Méthodologie de travail](#méthodologie-de-travail)
  - [Méthodologie Scrum](#méthodologie-scrum)
  - [Processus 2TUP](#processus-2tup)
  - [Design Thinking](#design-thinking)
- [Planification](#planification)
- [Branche fonctionnelle](#branche-fonctionnelle)
  - [Carte d'empathie](#carte-dempathie)
  - [Définition du problème](#définition-du-problème)
  - [Idéation](#idéation)
  - [Diagramme de cas d'utilisation](#diagramme-de-cas-dutilisation)
- [Branche technique](#branche-technique)
  - [Stack technologique](#stack-technologique)
  - [Architecture logicielle](#architecture-logicielle)
  - [Prototype (fonctionnalités, classes)](#prototype-fonctionnalités-classes)
- [Conception](#conception)
  - [Diagramme de classes](#diagramme-de-classes)
  - [Maquettes](#maquettes)
- [Réalisation](#réalisation)
  - [Interfaces](#interfaces)
- [Conclusion](#conclusion)

## Remerciements

Je remercie mon formateur **ES-SARRAJ Fouad** pour son aide et ses conseils.

Je remercie aussi toute l'équipe de **Solicode Tanger** pour cette formation.

Enfin, je remercie mes collègues du **Groupe 1** pour leur travail en équipe.

## Introduction

Ce rapport présente le projet **Gestion Syndic** (Projet Fil Rouge).

Aujourd'hui, beaucoup d'immeubles utilisent un cahier papier pour gérer les comptes. Cela crée des oublis et des problèmes entre le syndic et les résidents.

**Gestion Syndic** est une application web avec **Laravel 13**. Plus tard, elle aura aussi une application mobile avec **Kotlin**.

Dans ce rapport, nous expliquons le besoin, la conception et l'architecture du projet.

## Contexte du projet

Le projet **Gestion Syndic** est réalisé à **Solicode Tanger** (Promotion 2026/2027).

Dans un immeuble, le syndic doit gérer les appartements, les cotisations mensuelles et les dépenses communes. Les résidents veulent voir les factures et envoyer leurs réclamations.

Sans outil numérique, il est difficile de suivre qui a payé et où va l'argent de la copropriété.

L'objectif est de créer une plateforme simple, claire et accessible sur ordinateur et téléphone.

## Cahier des charges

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

## Méthodologie de travail

Pour réaliser ce projet, nous utilisons trois méthodes complémentaires :

1. **Scrum :** pour organiser le travail en Sprints courts.
2. **Processus 2TUP :** pour séparer la partie fonctionnelle et la partie technique.
3. **Design Thinking :** pour comprendre les besoins des utilisateurs avant de coder.

### Méthodologie Scrum

**Scrum** est une méthode agile. Le travail est divisé en étapes appelées **Sprints**.

- **Product Backlog :** la liste de toutes les tâches (User Stories).
- **Sprint 0 :** cadrage, analyse, maquette et préparation de l'environnement.
- **Sprint 1 et suivants :** développement des fonctionnalités et tests avec **PHPUnit**.
- **Revue et Rétrospective :** vérification du travail à la fin de chaque Sprint.

### Processus 2TUP

Le processus **2TUP** (Two Track Unified Process) suit un cycle en Y avec deux branches :

- **Branche fonctionnelle :** analyse des besoins des utilisateurs (Syndic et Résidents).
- **Branche technique :** choix de la stack technologique et de l'architecture **MVC + Services**.

Les deux branches se rejoignent pour construire l'application finale.

### Design Thinking

Le **Design Thinking** aide à créer une application utile pour les utilisateurs :

1. **Empathie :** comprendre les problèmes du syndic et des résidents.
2. **Définition :** résumer le problème principal.
3. **Idéation :** trouver des solutions simples.
4. **Prototypage :** créer la maquette HTML avec **Tailwind CSS** et **Alpine.js**.
5. **Test :** vérifier la maquette avec le Product Owner.

## Planification

Le projet est planifié par Sprints :

- **Sprint 0 (Terminé) :**
  - Note de cadrage, vision produit et Product Backlog.
  - Carte d'empathie, personas et user flow.
  - Maquette d'accueil et architecture technique.
- **Sprint 1 (À venir) :**
  - Création des migrations et modèles Laravel pour les tables.
  - Mise en place du `/login` unifié et des espaces `/syndic` et `/resident`.
- **Sprints suivants :**
  - Gestion complète des dépenses, réclamations, annonces et API **Sanctum** pour **Kotlin**.

## Branche fonctionnelle

La **branche fonctionnelle** décrit ce que l'application doit faire pour les utilisateurs :

- Le **Syndic** gère l'immeuble, les résidents, les appartements, les cotisations, les dépenses et les annonces.
- Le **Résident** consulte ses cotisations, les dépenses avec factures, les annonces et envoie ses réclamations.

### Carte d'empathie

Nous avons étudié deux profils principaux :

###### 1. Karim (Syndic)
- **Ce qu'il dit :** « Je veux suivre les paiements et justifier chaque dépense sans cahier papier. »
- **Ce qu'il ressent :** Fatigué par les relances manuelles et les appels répétés.

###### 2. Salma (Résidente)
- **Ce qu'elle dit :** « Je veux voir mes cotisations, les factures et envoyer mes réclamations en 1 minute. »
- **Ce qu'elle ressent :** Rassurée quand les comptes sont clairs et transparents.

### Définition du problème

Dans un immeuble géré sur papier :
- Les cotisations mensuelles sont parfois oubliées.
- Les résidents ne voient pas les factures des dépenses.
- Les réclamations par téléphone ou WhatsApp ne sont pas suivies.

**Question :** Comment offrir au syndic et aux résidents un espace simple et transparent pour gérer l'immeuble ?

### Idéation

Pour résoudre le problème, nous proposons ces idées simples :

1. Une **page d'accueil (`/`)** publique avec des statistiques générales (sans données personnelles).
2. Une **page `/login` unifiée** (email + mot de passe) avec redirection automatique selon `users.role` (**Syndic** ou **Résident**).
3. Un **suivi mensuel (`YYYY-MM`)** des cotisations avec quittance imprimable.
4. Des **dépenses avec photo de facture** (`receipt_image`) visibles par tous les résidents.
5. Un **suivi des réclamations** par statut (`open`, `in_progress`, `resolved`) et des **annonces**.

### Diagramme de cas d'utilisation

Le diagramme ci-dessous montre les actions du **Syndic** et du **Résident** :

```mermaid
flowchart LR
    S[Syndic] --> S1[Gérer résidents et appartements]
    S --> S2[Générer et valider cotisations]
    S --> S3[Publier dépenses et annonces]
    S --> S4[Traiter réclamations]

    R[Résident] --> R1[Voir ses cotisations et quittance]
    R --> R2[Voir dépenses et annonces]
    R --> R3[Envoyer une réclamation]
```

## Branche technique

La **branche technique** présente les outils et l'architecture choisis pour construire **Gestion Syndic** avec sécurité et rapidité.

### Stack technologique

Le projet utilise une stack moderne :

- **Backend :** PHP 8.5, Laravel 13 (`MVC + Services`).
- **Base de données :** MySQL 8.0 (6 tables).
- **Frontend :** Blade, Tailwind CSS v4, Preline UI, Alpine.js.
- **Sécurité :** Laravel Auth (table `users` avec rôles `syndic` / `resident`) et Sanctum pour le futur client mobile **Kotlin**.
- **Tests :** PHPUnit (`php artisan test`).

### Architecture logicielle

L'application suit l'architecture **MVC + Services** :

```mermaid
flowchart LR
    U[Utilisateur] -->|Visite publique| H(Accueil /<br/>Stats agrégées)
    U -->|Soumet email + password| L(Login /login)
    L --> D{users.role ?}

    D -->|syndic| S[Espace /syndic/*<br/>Middleware syndic]
    D -->|resident| R[Espace /resident/*<br/>Middleware resident]

    S --> CTRL(Controllers &<br/>FormRequest)
    R --> CTRL

    CTRL -->|Appelle| SRV[Services métier<br/>Cotisations, Upload, Totaux]
    SRV -->|Utilise| MOD(Models Eloquent<br/>6 entités)
    MOD --> DB[(MySQL 8.0<br/>users · appartements · cotisations<br/>depenses · reclamations · annonces)]

    M[Client Mobile Kotlin] -.->|API REST + Sanctum| CTRL
```

### Prototype (fonctionnalités, classes)

En **Sprint 0**, nous avons préparé le socle documentaire et conceptuel du projet :
- Dossier `src/` laissé vide (installation de **Laravel 13** prévue au **Sprint 1**).
- Définition des **6 modèles** : `User`, `Appartement`, `Cotisation`, `Depense`, `Reclamation`, `Annonce`.
- Validation de la maquette d'accueil et du modèle de données avant le développement.

## Conception

La phase de **conception** définit la base de données (6 tables) et les interfaces de l'application avant le développement.

### Diagramme de classes

Voici les **6 modèles** et leurs relations :

```mermaid
---
title: Diagramme de classes — Gestion Syndic (6 modèles)
---
classDiagram
    note "Architecture Laravel 13 (Eloquent ORM) — 6 entités cœur"

    class User {
        +bigint id
        +string name
        +string email
        +string password
        +string phone
        +string role
        +appartements()
        +cotisations()
        +depenses()
        +reclamations()
        +annonces()
    }
    note for User "role: syndic ou resident"

    class Appartement {
        +bigint id
        +string number
        +int floor
        +decimal monthly_fee
        +bigint user_id
        +user()
        +cotisations()
        +reclamations()
    }

    class Cotisation {
        +bigint id
        +bigint appartement_id
        +bigint user_id
        +string month
        +decimal amount
        +string status
        +timestamp paid_at
        +appartement()
        +user()
    }
    note for Cotisation "month: YYYY-MM (unique avec appartement_id)<br>status: pending | paid"

    class Depense {
        +bigint id
        +bigint user_id
        +string title
        +string category
        +decimal amount
        +date date
        +string receipt_image
        +user()
    }

    class Reclamation {
        +bigint id
        +bigint appartement_id
        +bigint user_id
        +string title
        +text description
        +string photo
        +string status
        +appartement()
        +user()
    }
    note for Reclamation "status: open | in_progress | resolved"

    class Annonce {
        +bigint id
        +bigint user_id
        +string title
        +text content
        +string image
        +timestamp published_at
        +user()
    }

    User "0..1" o-- "0..*" Appartement : occupe
    User "1" --> "0..*" Cotisation : paie
    Appartement "1" --> "0..*" Cotisation : génère
    User "1" --> "0..*" Depense : enregistre
    User "1" --> "0..*" Reclamation : soumet
    Appartement "0..1" o-- "0..*" Reclamation : concerne
    User "1" --> "0..*" Annonce : publie
```

1. **`users`** : `id`, `name`, `email` *(unique)*, `password`, `phone`, `role` *(`syndic`/`resident`)*
2. **`appartements`** : `id`, `number` *(unique)*, `floor`, `monthly_fee`, `user_id` *(nullable)*
3. **`cotisations`** : `id`, `appartement_id`, `user_id`, `month` *(YYYY-MM)*, `amount` *(MAD)*, `status` *(`pending`/`paid`)*, `paid_at`
4. **`depenses`** : `id`, `user_id`, `title`, `category`, `amount` *(MAD)*, `date`, `receipt_image` *(nullable)*
5. **`reclamations`** : `id`, `appartement_id` *(nullable)*, `user_id`, `title`, `description`, `photo` *(nullable)*, `status` *(`open`/`in_progress`/`resolved`)*
6. **`annonces`** : `id`, `user_id`, `title`, `content`, `image` *(nullable)*, `published_at`

### Maquettes

La maquette d'accueil est réalisée avec **Tailwind CSS** et **Alpine.js** dans `docs/conception/maquettes/index.html`.

Elle respecte l'**UI Kit** du projet :
- Couleurs chaudes et lisibles (`#f7f4ee`, `#fdfbf7`, `#1f1b16`, `#9a3412`).
- Statistiques publiques globales de l'immeuble (sans données personnelles).
- Modale de connexion `/login` unifiée avec redirection automatique selon le rôle (**Syndic** ou **Résident**).

## Réalisation

En **Sprint 0**, la réalisation concerne la préparation du dépôt Git, la documentation complète et la maquette HTML. Le dossier `src/` reste vide.

Le développement de l'application **Laravel 13** et des fonctionnalités métier des 6 tables commence en **Sprint 1**.

### Interfaces

Les interfaces prévues pour l'application sont :
- **`/` (Accueil) :** page publique avec résumé de l'immeuble et bouton de connexion.
- **`/login` :** formulaire unique (email + mot de passe) avec redirection automatique par rôle.
- **`/syndic/*` :** tableau de bord, résidents, appartements, cotisations, dépenses, réclamations et annonces.
- **`/resident/*` :** tableau de bord, historique des cotisations, dépenses, réclamations et annonces.

## Conclusion

Le **Sprint 0** du projet **Gestion Syndic** est terminé avec succès.

Nous avons maintenant une vision claire, une architecture solide à **6 tables**, une maquette validée et un backlog prêt pour le **Sprint 1**.

Cette base permet de construire une application web utile avec **Laravel 13**, puis d'ajouter l'application mobile **Kotlin** avec **Sanctum**.
