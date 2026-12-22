L'application suit l'architecture **MVC + Services** :

```mermaid
flowchart TD
    U[Utilisateur] --> H["/ (Home publique)"]
    U --> L["/login (Syndic / Résident)"]
    L -->|Guard syndic| GS["/syndic/*"]
    L -->|Guard resident| GR["/resident/*"]
    GS --> C[Controllers & FormRequest]
    GR --> C
    C --> S[Services métier]
    S --> M[Models Eloquent]
    M --> DB[(MySQL 8.0 : 7 tables)]
```
