# Architecture Technique — Gestion Syndic

Ce document présente l'architecture logicielle du projet **Gestion Syndic** (application web Laravel 13 appelée à s'étendre vers une application mobile Kotlin).

---

## 1. Architecture applicative (MVC + Services)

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

- **Routes (`routes/web.php`) :**
  - `/` : page d'accueil publique (`Home`) avec statistiques agrégées (sans données personnelles).
  - `/login` : page de connexion unifiée (email + mot de passe) avec redirection automatique selon `users.role` (`syndic` ou `resident`).
  - `/syndic/*` : espace d'administration protégé par le middleware de rôle `syndic`.
  - `/resident/*` : espace de consultation protégé par le middleware de rôle `resident`.
- **Contrôleurs (`app/Http/Controllers/`) :** gèrent les requêtes HTTP, la validation (`FormRequest`) et le retour des vues Blade.
- **Services (`app/Services/`) :** isolent la logique métier (génération mensuelle des cotisations, calcul des totaux, règles d'unicité, upload des justificatifs).
- **Modèles (`app/Models/`) :** Eloquent ORM sur les 6 tables (`User`, `Appartement`, `Cotisation`, `Depense`, `Reclamation`, `Annonce`).

---

## 2. Modèle de données (6 tables)

```mermaid
erDiagram
    USERS |o--o{ APPARTEMENTS : "occupe (1..n / 0..1)"
    USERS ||--o{ COTISATIONS : "paie (0..n)"
    APPARTEMENTS ||--o{ COTISATIONS : "génère (0..n)"
    USERS ||--o{ DEPENSES : "enregistre (0..n)"
    USERS ||--o{ ANNONCES : "publie (0..n)"
    APPARTEMENTS |o--o{ RECLAMATIONS : "concerne (0..1 / 0..n)"
    USERS ||--o{ RECLAMATIONS : "soumet (0..n)"

    USERS {
        bigint id PK
        string name
        string email
        string password
        string phone
        string role
    }
    APPARTEMENTS {
        bigint id PK
        string number
        int floor
        decimal monthly_fee
        bigint user_id FK
    }
    COTISATIONS {
        bigint id PK
        bigint appartement_id FK
        bigint user_id FK
        string month
        decimal amount
        string status
        timestamp paid_at
    }
    DEPENSES {
        bigint id PK
        bigint user_id FK
        string title
        string category
        decimal amount
        date date
        string receipt_image
    }
    RECLAMATIONS {
        bigint id PK
        bigint appartement_id FK
        bigint user_id FK
        string title
        text description
        string photo
        string status
    }
    ANNONCES {
        bigint id PK
        bigint user_id FK
        string title
        text content
        string image
        timestamp published_at
    }
```

1. **`users`** : `id`, `name`, `email` *(unique)*, `password`, `phone`, `role` *(`syndic` / `resident`)*
2. **`appartements`** : `id`, `number` *(unique)*, `floor`, `monthly_fee`, `user_id` *(nullable)*
3. **`cotisations`** : `id`, `appartement_id`, `user_id`, `month` *(YYYY-MM, unique avec `appartement_id`)*, `amount` *(MAD)*, `status` *(`pending` / `paid`)*, `paid_at`
4. **`depenses`** : `id`, `user_id`, `title`, `category`, `amount` *(MAD)*, `date`, `receipt_image` *(nullable)*
5. **`reclamations`** : `id`, `appartement_id` *(nullable)*, `user_id`, `title`, `description`, `photo` *(nullable)*, `status` *(`open` / `in_progress` / `resolved`)*
6. **`annonces`** : `id`, `user_id`, `title`, `content`, `image` *(nullable)*, `published_at`

---

## 3. Sécurité & Évolution
- **Authentification :** Laravel Auth standard sur la table `users` avec redirection automatique par rôle (`syndic` / `resident`).
- **Évolution Mobile :** exposition d'une API REST sécurisée par **Laravel Sanctum** pour le client mobile **Kotlin**.
