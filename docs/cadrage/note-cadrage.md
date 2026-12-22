# Note de Cadrage — Gestion Syndic

**Projet :** Gestion Syndic — Gestion de Copropriété  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Contexte et Enjeux
La gestion d'un immeuble sur papier ou par cahier entraîne des oublis de cotisations, des erreurs de suivi par appartement et un manque de visibilité pour les résidents.

La plateforme **Gestion Syndic** centralise dans un premier temps la gestion des appartements, des résidents, des comptes syndics et le suivi des cotisations mensuelles dans un espace unique.

## 2. Objectif Stratégique SMART
Concevoir et livrer une application web responsive permettant au syndic de gérer les appartements et les encaissements mensuels, et aux résidents de consulter le statut de leurs cotisations.

- **Spécifique (S) :** gestion des syndics, résidents, appartements et cotisations mensuelles.
- **Mesurable (M) :** validation via les critères d'acceptation du Product Backlog et tests PHPUnit.
- **Atteignable (A) :** développement itératif organisé en Sprints Scrum.
- **Réaliste (R) :** stack Laravel 13, MySQL 8.0, Blade, Tailwind CSS, Preline UI et Alpine.js.
- **Temporel (T) :** livraison d'un MVP fonctionnel centré sur les 4 entités de base.

## 3. Périmètre du Projet

### In-Scope — Fonctionnalités incluses (MVP 4 tables)
- Gérer les comptes **syndics** et **résidents** (`name`, `email`, `password`, `phone`).
- Gérer les **appartements** (`number`, `floor`, `monthly_fee`, `resident_id`).
- Suivre et mettre à jour les **cotisations** mensuelles par appartement (`month`, `amount`, `status`, `paid_at`).
- Permettre aux résidents de consulter l'historique et le statut de leurs cotisations.

### Out-of-Scope — Fonctionnalités exclues du MVP initial
- Gestion des dépenses avec factures photo et module de réclamations (reportés à une phase ultérieure).
- Paiement en ligne par carte bancaire (CMI / Stripe).
- Comptabilité fiscale avancée et application mobile native iOS/Android.
- Gestion multi-résidences complexe.

## 4. Parties Prenantes
- **Product Owner :** valide les priorités et les livrables de chaque Sprint.
- **Équipe de développement :** conçoit, développe et teste l'application.
- **Syndic :** gère les appartements, les résidents et les cotisations.
- **Résidents / Copropriétaires :** consultent l'état de leurs cotisations mensuelles.

## 5. Contraintes et Facteurs Clés de Succès
- **Techniques :** PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS, Preline UI, Alpine.js.
- **Réglementaires :** protection des données personnelles des résidents (loi marocaine 09-08).
- **Accessibilité :** interface responsive, navigation clavier et contrastes conformes WCAG 2.2.
- **Facteurs clés de succès :** simplicité de suivi des paiements, fiabilité des données par appartement et séparation claire des rôles.

## 6. Risques et Solutions

| Risques | Solutions |
|---|---|
| Double saisie ou oubli de cotisation | Contrôle d'unicité `(appartement_id, month)` côté serveur et validation stricte. |
| Retard dans les Sprints | Limiter le MVP aux 4 tables cœur et découper les User Stories (MoSCoW). |
| Accès non autorisé aux données d'un autre résident | Authentification Laravel, séparation des rôles (`Syndic` / `Résident`) et Policies strictes. |
| Association erronée résident–appartement | Validation des clés étrangères et contraintes d'intégrité en base de données. |
