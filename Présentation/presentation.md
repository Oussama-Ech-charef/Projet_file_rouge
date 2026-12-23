---
marp: true
theme: default
size: 16:9
paginate: true
style: |
  section {
    font-family: "Instrument Sans", "Aptos", "Segoe UI", sans-serif;
    background: #f7f4ee;
    color: #1f1b16;
    padding: 48px 64px;
  }
  h1, h2 {
    color: #1f1b16;
  }
  h1 {
    font-size: 2.4em;
    color: #9a3412;
  }
  h2 {
    font-size: 1.8em;
    margin-bottom: 0.7em;
    border-bottom: 1px solid rgba(31, 27, 22, 0.09);
    padding-bottom: 0.25em;
  }
  ul {
    font-size: 1.2em;
    line-height: 1.65;
    color: #5e554a;
  }
  strong {
    color: #1f1b16;
  }
  code {
    font-family: "IBM Plex Mono", ui-monospace, monospace;
    background: #efe9df;
    color: #9a3412;
    padding: 2px 6px;
    border-radius: 6px;
    font-size: 0.9em;
  }
  section.title-slide {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: 12px;
    padding: 120px 64px 40px;
  }
  section.title-slide .brand-row {
    position: absolute;
    top: 32px;
    left: 48px;
    right: 48px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  section.title-slide .brand-row img {
    max-height: 76px;
    width: auto;
    object-fit: contain;
  }
  section.image-only {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 24px 36px;
  }
  section.image-only h2 {
    margin-bottom: 12px;
    width: 100%;
    text-align: left;
  }
  section.image-only img {
    display: block;
    max-width: 96%;
    max-height: 520px;
    width: auto;
    height: auto;
    object-fit: contain;
    margin: 0 auto;
  }
  section.diagram-slide img {
    display: block;
    max-width: 90%;
    max-height: 440px;
    width: auto;
    margin: 0 auto;
    object-fit: contain;
  }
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

---

## Remerciements

- **ES-SARRAJ Fouad** : notre formateur pour son aide et ses conseils.
- **Solicode Tanger** : toute l'équipe pédagogique pour cette formation.
- **Groupe 1** : mes collègues pour le travail en équipe.

---

## Introduction

- Beaucoup d'immeubles utilisent encore un cahier papier pour les comptes.
- Cela cause des oublis de paiement et un manque de transparence.
- **Gestion Syndic** est une application web (**Laravel 13**) pour gérer un immeuble.
- Plus tard, elle sera liée à une application mobile (**Kotlin**).

---

## Contexte du projet

- **Établissement :** Solicode Tanger — Promotion 2026/2027.
- **Objectif :** remplacer le papier par une plateforme claire et accessible.
- **Deux rôles :** **Syndic** (gestion) et **Résident** (consultation).
- **Périmètre :** gestion d'un seul immeuble avec **6 tables**.

---

## Méthode de travail

- **Scrum :** travail organisé en Sprints courts et réguliers.
- **Processus 2TUP :** séparation entre branche fonctionnelle et branche technique.
- **Design Thinking :** comprendre les besoins avant de coder.

---

<!-- _class: image-only -->

## Scrum

![Méthode Scrum](images/scrum.jpeg)

---

<!-- _class: image-only -->

## Processus 2TUP

![Processus 2TUP](images/Cycle_en_Y.jpeg)

---

<!-- _class: image-only -->

## Design Thinking

![Design Thinking](images/design_thinking.jpeg)

---

## Planification

- **Sprint 0 (Terminé) :** cadrage, analyse, maquette, architecture et rapport.
- **Sprint 1 (À venir) :** migrations des 6 tables, `/login` unifié, espaces `/syndic` et `/resident`.
- **Sprints suivants :** dépenses, réclamations, annonces et API **Sanctum** pour **Kotlin**.

---

## Branche fonctionnelle

- **Syndic (`/syndic`) :** gérer résidents, appartements, cotisations, dépenses, réclamations et annonces.
- **Résident (`/resident`) :** voir ses cotisations, les factures, les annonces et envoyer une réclamation.
- **Accueil (`/`) :** statistiques publiques générales sans données personnelles.

---

## Carte d'empathie

- **Karim (Syndic) :** veut suivre les paiements et justifier chaque dépense sans cahier papier.
- **Salma (Résidente) :** veut voir ses cotisations, les factures et signaler un problème avec photo.

---

## Définition du problème

- Les cotisations mensuelles sur papier sont parfois oubliées.
- Les résidents ne voient pas les factures des dépenses communes.
- Les réclamations par téléphone ou WhatsApp ne sont pas suivies.

---

## Idéation

- Page d'accueil (`/`) publique sans données personnelles.
- Page `/login` unique avec redirection automatique selon `users.role`.
- Cotisations par mois (`YYYY-MM`) avec quittance imprimable.
- Dépenses avec photo de facture (`receipt_image`) et suivi des réclamations.

---

## Cas d'utilisation

- **Syndic :** créer comptes résidents, gérer appartements, générer cotisations, publier dépenses et annonces, traiter réclamations.
- **Résident :** consulter ses cotisations, voir dépenses et annonces, envoyer une réclamation.

---

## Stack technologique

- **Backend :** PHP 8.5 · Laravel 13 (`MVC + Services`)
- **Base de données :** MySQL 8.0 (`6 tables`)
- **Frontend :** Blade · Tailwind CSS v4 · Alpine.js · Preline UI · Vite
- **Sécurité & API :** Laravel Auth (`users.role`) · Sanctum (futur client **Kotlin**)
- **Tests :** PHPUnit (`php artisan test`)

---

<!-- _class: diagram-slide -->

## Architecture

![diagram architecture](images/architecture.jpeg)

---

## Maquettes

- Maquette réalisée dans `docs/conception/maquettes/index.html` (**Tailwind CSS + Alpine.js**).
- Page d'accueil publique avec synthèse mensuelle de l'immeuble.
- Modale `/login` unifiée avec redirection automatique selon le rôle.

---

<!-- _class: diagram-slide -->

## Diagramme de classes (6 tables)

![Diagramme de classes](images/diagramme-classes.jpeg)

---

## Réalisation (Sprint 0)

- Dépôt Git structuré (`docs/`, `scrum/`, `sprints/`, `Rapport/`, `Présentation/`).
- Dossier `src/` vide en Sprint 0 (le développement **Laravel 13** débute en **Sprint 1**).
- Base documentaire et maquette validées pour démarrer le **Sprint 1**.

---

## Conclusion

- Le **Sprint 0** de **Gestion Syndic** est terminé et validé.
- L'architecture à **6 tables** (`users`, `appartements`, `cotisations`, `depenses`, `reclamations`, `annonces`) est prête.
- Prochaine étape : développement du **Sprint 1** avec **Laravel 13** et **PHPUnit**.
