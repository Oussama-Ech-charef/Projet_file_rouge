# Note de Cadrage — SyndicPro

**Projet :** SyndicPro — Gestion de Syndic & Copropriété  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Contexte et Enjeux
La gestion d'un immeuble sur papier, par cahier ou via des groupes de messagerie entraîne des oublis de cotisations, un manque de visibilité sur les dépenses communes et une lenteur dans le traitement des réclamations.

La plateforme **SyndicPro** centralise la gestion des appartements, le suivi des cotisations mensuelles, la publication des dépenses avec photos de factures et le traitement des réclamations des résidents dans un espace unique.

## 2. Objectif Stratégique SMART
Concevoir et livrer une application web responsive permettant au syndic de piloter la copropriété et aux résidents de suivre leurs cotisations, consulter les dépenses avec justificatifs et déclarer des incidents.

- **Spécifique (S) :** gestion des appartements, cotisations, dépenses avec reçus et réclamations.
- **Mesurable (M) :** validation via les critères d'acceptation du Product Backlog et tests PHPUnit.
- **Atteignable (A) :** développement itératif organisé en Sprints Scrum.
- **Réaliste (R) :** stack Laravel 13, MySQL 8.0, Blade, Tailwind CSS, Preline UI et Alpine.js.
- **Temporel (T) :** livraison d'un MVP fonctionnel à l'issue des sprints de réalisation.

## 3. Périmètre du Projet

### In-Scope — Fonctionnalités incluses
- Gérer les comptes syndics, résidents et les appartements (`number`, `floor`, `monthly_fee`).
- Suivre les cotisations mensuelles par appartement (`month`, `amount`, `status`, `paid_at`).
- Enregistrer et publier les dépenses de l'immeuble (`title`, `category`, `amount`, `date`, `receipt_image`).
- Permettre aux résidents de consulter les dépenses et les photos des factures.
- Envoyer et suivre les réclamations des habitants (`title`, `description`, `photo`, `status`).

### Out-of-Scope — Fonctionnalités exclues
- Paiement en ligne par carte bancaire (CMI / Stripe) dans le MVP.
- Comptabilité fiscale avancée et déclaration automatique des impôts.
- Application mobile native iOS/Android dans le MVP.
- Signature électronique notariale des procès-verbaux d'assemblée générale.
- Gestion multi-résidences complexe avec syndicats régionaux.

## 4. Parties Prenantes
- **Product Owner :** valide les priorités et les livrables de chaque Sprint.
- **Équipe de développement :** conçoit, développe et teste l'application.
- **Syndic :** gère les appartements, encaissements, dépenses et réclamations.
- **Résidents / Copropriétaires :** consultent les dépenses, leurs cotisations et soumettent des réclamations.

## 5. Contraintes et Facteurs Clés de Succès
- **Techniques :** PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS, Preline UI, Alpine.js.
- **Réglementaires :** protection des données personnelles des résidents (loi marocaine 09-08).
- **Accessibilité :** interface responsive, navigation clavier et contrastes conformes WCAG 2.2.
- **Facteurs clés de succès :** transparence financière (justificatifs photo), simplicité de suivi des paiements et réactivité sur les réclamations.

## 6. Risques et Solutions

| Risques | Solutions |
|---|---|
| Double saisie ou oubli de cotisation | Contrôle d'unicité `(appartement_id, month)` côté serveur et validation stricte. |
| Retard dans les Sprints | Découper les User Stories en petites tâches priorisées (MoSCoW). |
| Accès non autorisé aux données d'un autre résident | Authentification Laravel, séparation des rôles (`Syndic` / `Résident`) et Policies strictes. |
| Fichiers images trop lourds ou non valides | Validation MIME/taille des photos de factures et de réclamations lors de l'upload. |
