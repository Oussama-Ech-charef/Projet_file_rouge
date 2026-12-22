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
