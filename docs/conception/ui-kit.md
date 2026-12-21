# UI Kit — Cabinet Médical & Téléconsultation

Ce guide définit les choix visuels de la maquette dans [maquettes/index.html](./maquettes/index.html) avec Tailwind CSS.

## 1. Palette de couleurs

| Usage | Couleur | Classes Tailwind |
|---|---|---|
| Action principale, focus, lien actif | Teal médical | `bg-teal-600`, `text-teal-700`, `ring-teal-500` |
| Survol action principale | Teal foncé | `hover:bg-teal-700` |
| Fond doux badges / accents | Teal pâle | `bg-teal-50`, `border-teal-200` |
| Texte principal | Slate foncé | `text-slate-900` |
| Texte secondaire | Slate moyen | `text-slate-600`, `text-slate-500` |
| Fond général | Slate très clair | `bg-slate-50` |
| Cartes et panneaux | Blanc | `bg-white`, `border-slate-200` |
| Badge Téléconsultation | Sky / Bleu | `bg-sky-50 text-sky-800 border-sky-200` |
| Badge Cabinet | Emerald | `bg-emerald-50 text-emerald-800 border-emerald-200` |

## 2. Typographie & Mise en page
- Police sans empattement lisible (`font-sans`), titres nets (`font-semibold tracking-tight`).
- Conteneur centré : `mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8`.
- Grille praticiens : `grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3`.

## 3. Composants clés
- **Bouton principal :** `inline-flex min-h-11 items-center justify-center rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-700`.
- **Bouton filtre actif :** `rounded-full bg-teal-600 px-4 py-2 text-sm font-semibold text-white`.
- **Carte praticien :** `rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-teal-200 hover:shadow-lg`.
- **Modale accessible :** `role="dialog"`, `aria-modal="true"`, fermeture par Échap et bouton explicite.

## 4. Accessibilité & Responsive
- Approche Mobile-First (1 colonne à 375 px, 2 sur tablette, 3 sur desktop).
- Focus visible sur tous les éléments interactifs et contrastes conformes WCAG 2.2.
