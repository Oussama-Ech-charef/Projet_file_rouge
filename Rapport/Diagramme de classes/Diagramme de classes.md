Voici les **7 tables** et leurs relations :

```mermaid
erDiagram
    RESIDENTS |o--o{ APPARTEMENTS : "occupe (1..n / 0..1)"
    RESIDENTS ||--o{ COTISATIONS : "paie (0..n)"
    APPARTEMENTS ||--o{ COTISATIONS : "génère (0..n)"
    SYNDICS ||--o{ DEPENSES : "enregistre (0..n)"
    SYNDICS ||--o{ ANNONCES : "publie (0..n)"
    APPARTEMENTS |o--o{ RECLAMATIONS : "concerne (0..1 / 0..n)"
    RESIDENTS ||--o{ RECLAMATIONS : "soumet (0..n)"
```

1. **`syndics`** : `id`, `name`, `email` *(unique)*, `password`, `phone`
2. **`residents`** : `id`, `name`, `email` *(unique)*, `password`, `phone`
3. **`appartements`** : `id`, `number` *(unique)*, `floor`, `monthly_fee`, `resident_id` *(nullable)*
4. **`cotisations`** : `id`, `appartement_id`, `resident_id`, `month` *(YYYY-MM)*, `amount` *(MAD)*, `status` *(`pending`/`paid`)*, `paid_at`
5. **`depenses`** : `id`, `syndic_id`, `title`, `category`, `amount` *(MAD)*, `date`, `receipt_image` *(nullable)*
6. **`reclamations`** : `id`, `appartement_id` *(nullable)*, `resident_id`, `title`, `description`, `photo` *(nullable)*, `status` *(`open`/`in_progress`/`resolved`)*
7. **`annonces`** : `id`, `syndic_id`, `title`, `content`, `image` *(nullable)*, `published_at`
