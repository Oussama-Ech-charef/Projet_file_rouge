# Note de Cadrage — Gestion Syndic

**Projet :** Gestion Syndic — Gestion de Copropriété  
**Établissement :** Solicode Tanger  
**Référent pédagogique :** ESSARRAJ Fouad  
**Product Owner :** Groupe 1

## 1. Contexte et Enjeux
La gestion d'un immeuble sur papier ou via des groupes de messagerie entraîne des oublis de cotisations, un manque de visibilité sur les dépenses communes et une lenteur dans le traitement des réclamations.

La plateforme **Gestion Syndic** centralise la gestion des appartements, le suivi des cotisations mensuelles, la publication des dépenses avec photos de factures et le traitement des réclamations des résidents dans un espace unique.

## 2. Objectif Stratégique SMART
Concevoir et livrer une application web responsive permettant au syndic de piloter la copropriété et aux résidents de suivre leurs cotisations, consulter les dépenses avec justificatifs et déclarer des incidents.

- **Spécifique (S) :** gestion des syndics, résidents, appartements, cotisations, dépenses avec reçus et réclamations.
- **Mesurable (M) :** validation via les critères d'acceptation du Product Backlog et tests PHPUnit.
- **Atteignable (A) :** développement itératif organisé en Sprints Scrum.
- **Réaliste (R) :** stack Laravel 13, MySQL 8.0, Blade, Tailwind CSS, Preline UI et Alpine.js.
- **Temporel (T) :** livraison d'un MVP fonctionnel centré sur les 6 entités cœur.

## 3. Périmètre du Projet

### In-Scope — Fonctionnalités incluses (6 tables)
- Gérer les comptes **utilisateurs** (`users` : `name`, `email`, `password`, `phone`, `role` `syndic` / `resident`).
- Gérer les **appartements** (`number`, `floor`, `monthly_fee`, `user_id` nullable).
- Suivre les **cotisations** mensuelles (`appartement_id`, `user_id`, `month` `YYYY-MM`, `amount` MAD, `status`, `paid_at`) avec conservation de l'historique par résident.
- Enregistrer et publier les **dépenses** de l'immeuble (`user_id`, `title`, `category`, `amount`, `date`, `receipt_image`).
- Envoyer et suivre les **réclamations** des résidents (`appartement_id`, `user_id`, `title`, `description`, `photo`, `status`).
- Publier des **annonces** (`user_id`, `title`, `content`, `image`, `published_at`) visibles par les résidents.
- Proposer une page d'accueil publique (`/`) sans données personnelles et une page de connexion unifiée (`/login`) avec redirection automatique selon le rôle.

### Évolutions planifiées (Hors périmètre initial)
- Application mobile **Kotlin** via `Sanctum API` et hébergement public.
- Paiement en ligne par carte bancaire (CMI / Stripe) et export `PDF` avancé.
- Gestion multi-résidences (`buildings`) et annonces (`annonces`).

## 4. Parties Prenantes
- **Product Owner :** valide les priorités et les livrables de chaque Sprint.
- **Équipe de développement :** conçoit, développe et teste l'application.
- **Syndic :** gère les appartements, les résidents, les cotisations, les dépenses et les réclamations.
- **Résidents / Copropriétaires :** consultent leurs cotisations, les dépenses avec factures et soumettent des réclamations.

## 5. Contraintes et Facteurs Clés de Succès
- **Techniques :** PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS, Preline UI, Alpine.js.
- **Réglementaires :** protection des données personnelles des résidents (loi marocaine 09-08).
- **Accessibilité :** interface responsive, navigation clavier et contrastes conformes WCAG 2.2.
- **Facteurs clés de succès :** transparence financière (justificatifs photo), fiabilité des cotisations et réactivité sur les réclamations.

## 6. Risques et Solutions

| Risques | Solutions |
|---|---|
| Double saisie ou oubli de cotisation | Contrôle d'unicité `(appartement_id, month)` côté serveur et validation stricte. |
| Retard dans les Sprints | Découper les User Stories en tâches priorisées (MoSCoW) sur les 6 tables. |
| Accès non autorisé aux données d'un autre résident | Authentification Laravel (rôles `syndic` / `resident`) et Policies strictes. |
| Fichiers images trop lourds ou non valides | Validation MIME/taille des photos de factures et de réclamations lors de l'upload. |
