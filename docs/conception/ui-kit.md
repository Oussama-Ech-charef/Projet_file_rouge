# UI Kit — Gestion Syndic

Ce guide définit le système visuel de la maquette dans [maquettes/index.html](./maquettes/index.html).

## 1. Palette de couleurs (Warm Neutral + Accent)

| Rôle | Valeur | Usage |
|---|---|---|
| Fond de page | `#f7f4ee` | Surface principale chaude (papier/pierre) |
| Carte / Panneau | `#fdfbf7` | Cartes appartements/cotisations, modale, barre de métriques |
| Surface relevée | `#efe9df` | Survol secondaire, barre de progression inactive |
| Texte principal | `#1f1b16` | Titres, numéros d'appartement et montants |
| Texte secondaire | `#5e554a` | Noms des résidents et navigation |
| Texte atténué | `#7b7266` | Étages, dates, références de reçu, libellés méta |
| Accent unique | `#9a3412` | Action principale, filtre actif, barre de progression |
| Bordures (Hairline) | `rgba(31, 27, 22, 0.09)` | Séparateurs fins et bordures de cartes |
| Sémantique | `#166534` / `#b45309` | Statuts `Payée` / `En attente` |

## 2. Typographie & Grille
- **Interface :** `Instrument Sans` (poids `400`, `500`, `600` max).
- **Chiffres & références :** `IBM Plex Mono` avec `font-variant-numeric: tabular-nums`.
- **Grille d'espacement :** multiples de `4px` (`px-6 lg:px-8`, `gap-5`, `p-6`).

## 3. Composants & Rayons
- **Contrôles & boutons :** `rounded-lg` (`8px`), hauteur `h-10` à `h-11`, transition `150ms` (`cubic-bezier(0.22, 1, 0.36, 1)`).
- **Cartes & panneaux :** `rounded-2xl` (`16px`) avec bordure hairline et sans ombre colorée.
- **Signature visuelle :** ligne pointillée (`border-dashed`) avec référence de quittance monospace (`COT-2026-12-01`).
- **Icônes :** icônes linéaires `16px`–`20px` (`stroke-width="1.5"`), aucun emoji.

## 4. Accessibilité & Responsive
- Approche Mobile-First (Hero asymétrique empilé sur mobile, 2 colonnes pour les appartements sur desktop).
- Contraste supérieur à 4.5:1 et fermeture de modale via `Escape`.
