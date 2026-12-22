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
