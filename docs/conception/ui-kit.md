# UI Kit — SyndicPro

Ce guide définit les choix visuels de la maquette dans [maquettes/index.html](./maquettes/index.html) avec Tailwind CSS.

## 1. Palette de couleurs

| Usage | Couleur | Classes Tailwind |
|---|---|---|
| Action principale, focus, lien actif | Indigo / Bleu syndic | `bg-indigo-600`, `text-indigo-700`, `ring-indigo-500` |
| Survol action principale | Indigo foncé | `hover:bg-indigo-700` |
| Fond doux badges / accents | Indigo pâle | `bg-indigo-50`, `border-indigo-200` |
| Texte principal | Slate foncé | `text-slate-900` |
| Texte secondaire | Slate moyen | `text-slate-600`, `text-slate-500` |
| Fond général | Slate très clair | `bg-slate-50` |
| Cartes et panneaux | Blanc | `bg-white`, `border-slate-200` |
| Statut Payé / Résolue | Emerald | `bg-emerald-50 text-emerald-800 border-emerald-200` |
| Statut En cours / En attente | Amber | `bg-amber-50 text-amber-800 border-amber-200` |
| Statut Ouverte / Impayée | Rose | `bg-rose-50 text-rose-800 border-rose-200` |

## 2. Typographie & Mise en page
- Police sans empattement lisible (`font-sans`), titres nets (`font-semibold tracking-tight`).
- Conteneur centré : `mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8`.
- Grille dépenses & réclamations : `grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3`.

## 3. Composants clés
- **Bouton principal :** `inline-flex min-h-11 items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700`.
- **Bouton filtre actif :** `rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white`.
- **Carte dépense :** `rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-lg`.
- **Modale accessible :** `role="dialog"`, `aria-modal="true"`, fermeture par Échap et bouton explicite.

## 4. Accessibilité & Responsive
- Approche Mobile-First (1 colonne à 375 px, 2 sur tablette, 3 sur desktop).
- Focus visible sur tous les éléments interactifs et contrastes conformes WCAG 2.2.
