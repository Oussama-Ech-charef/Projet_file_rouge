# Architecture Technique — Gestion Syndic

Ce document présente l'architecture logicielle du projet **Gestion Syndic** (application web Laravel 13 appelée à s'étendre vers une application mobile Kotlin).

---

## 1. Architecture applicative (MVC + Services)

```mermaid
flowchart TD
    U[Utilisateur] --> H["/ (Home publique)"]
    U --> L["/login (Choix : Syndic / Résident)"]
    L -->|Guard syndic| GS["/syndic/*"]
    L -->|Guard resident| GR["/resident/*"]
    GS --> C[Controllers & FormRequest]
    GR --> C
    C --> S[Services métier]
    S --> M[Models Eloquent]
    M --> DB[(MySQL 8.0 : 7 tables)]
```

- **Routes (`routes/web.php`) :**
  - `/` : page d'accueil publique (`Home`) avec statistiques agrégées (sans données personnelles).
  - `/login` : page de connexion unifiée avec choix du rôle (**Syndic** ou **Résident**).
  - `/syndic/*` : espace d'administration protégé par le guard `syndic`.
  - `/resident/*` : espace de consultation protégé par le guard `resident`.
- **Contrôleurs (`app/Http/Controllers/`) :** gèrent les requêtes HTTP, la validation (`FormRequest`) et le retour des vues Blade.
- **Services (`app/Services/`) :** isolent la logique métier (génération mensuelle des cotisations, calcul des totaux, règles d'unicité, upload des justificatifs).
- **Modèles (`app/Models/`) :** Eloquent ORM sur les 7 tables (`Syndic`, `Resident`, `Appartement`, `Cotisation`, `Depense`, `Reclamation`, `Annonce`).

---

## 2. Modèle de données (7 tables)

```mermaid
erDiagram
    RESIDENTS |o--o{ APPARTEMENTS : "occupe (1..n / 0..1)"
    RESIDENTS ||--o{ COTISATIONS : "paie (0..n)"
    APPARTEMENTS ||--o{ COTISATIONS : "génère (0..n)"
    SYNDICS ||--o{ DEPENSES : "enregistre (0..n)"
    SYNDICS ||--o{ ANNONCES : "publie (0..n)"
    APPARTEMENTS |o--o{ RECLAMATIONS : "concerne (0..1 / 0..n)"
    RESIDENTS ||--o{ RECLAMATIONS : "soumet (0..n)"

    SYNDICS {
        bigint id PK
        string name
        string email
        string password
        string phone
    }
    RESIDENTS {
        bigint id PK
        string name
        string email
        string password
        string phone
    }
    APPARTEMENTS {
        bigint id PK
        string number
        int floor
        decimal monthly_fee
        bigint resident_id FK
    }
    COTISATIONS {
        bigint id PK
        bigint appartement_id FK
        bigint resident_id FK
        string month
        decimal amount
        string status
        timestamp paid_at
    }
    DEPENSES {
        bigint id PK
        bigint syndic_id FK
        string title
        string category
        decimal amount
        date date
        string receipt_image
    }
    RECLAMATIONS {
        bigint id PK
        bigint appartement_id FK
        bigint resident_id FK
        string title
        text description
        string photo
        string status
    }
    ANNONCES {
        bigint id PK
        bigint syndic_id FK
        string title
        text content
        string image
        timestamp published_at
    }
```

1. **`syndics`** : `id`, `name`, `email` *(unique)*, `password`, `phone`
2. **`residents`** : `id`, `name`, `email` *(unique)*, `password`, `phone`
3. **`appartements`** : `id`, `number` *(unique)*, `floor`, `monthly_fee`, `resident_id` *(nullable)*
4. **`cotisations`** : `id`, `appartement_id`, `resident_id`, `month` *(YYYY-MM, unique avec `appartement_id`)*, `amount` *(MAD)*, `status` *(`pending` / `paid`)*, `paid_at`
5. **`depenses`** : `id`, `syndic_id`, `title`, `category`, `amount` *(MAD)*, `date`, `receipt_image` *(nullable)*
6. **`reclamations`** : `id`, `appartement_id` *(nullable)*, `resident_id`, `title`, `description`, `photo` *(nullable)*, `status` *(`open` / `in_progress` / `resolved`)*
7. **`annonces`** : `id`, `syndic_id`, `title`, `content`, `image` *(nullable)*, `published_at`

---

## 3. Sécurité & Évolution
- **Authentification :** Multi-Auth Laravel avec deux guards (`syndic` et `resident`) et séparation stricte des accès.
- **Évolution Mobile :** exposition d'une API REST sécurisée par **Laravel Sanctum** pour le client mobile **Kotlin**.
