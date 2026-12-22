Le diagramme ci-dessous montre les actions du **Syndic** et du **Résident** :

```mermaid
flowchart LR
    S[Syndic] --> S1[Gérer résidents et appartements]
    S --> S2[Générer et valider cotisations]
    S --> S3[Publier dépenses et annonces]
    S --> S4[Traiter réclamations]

    R[Résident] --> R1[Voir ses cotisations et quittance]
    R --> R2[Voir dépenses et annonces]
    R --> R3[Envoyer une réclamation]
```
