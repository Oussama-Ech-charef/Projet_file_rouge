L'application suit l'architecture **MVC + Services** :

```mermaid
flowchart TD
    U[Utilisateur] --> H["/ (Home publique)"]
    U --> L["/login (Email + Mot de passe)"]
    L -->|role = syndic| GS["/syndic/*"]
    L -->|role = resident| GR["/resident/*"]
    GS --> C[Controllers & FormRequest]
    GR --> C
    C --> S[Services métier]
    S --> M[Models Eloquent]
    M --> DB[(MySQL 8.0 : 6 tables)]
```
