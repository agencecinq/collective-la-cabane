---
paths:
  - "views/**/*.twig"
  - "src/stylesheets/**/*.css"
---

# Tailwind dans Twig

## Principe

La présentation des composants (header, footer, blocs, cards…) vit **dans les `.twig`**, via des classes utilitaires Tailwind. On n'ajoute pas de feuille dédiée dans `src/stylesheets/components/` pour styler un composant.

## DO

- Écrire les classes Tailwind directement sur le markup Twig (`class="flex items-center gap-4 …"`).
- Extraire des fragments réutilisables via `{% include %}`, macros Twig ou composants Twig — pas via un `.css` par composant.
- Déclarer les tokens de design réutilisables dans `@theme` (`theme.css`) puis les consommer via les utilitaires (`text-ink`, `bg-cream`, `rounded-organic`, etc.).
- Regrouper des classes répétitives dans une macro Twig ou un `{% set classes = '…' %}` si nécessaire.

## DONT

- Pas de nouveau fichier `src/stylesheets/components/<nom>.css` pour styler un header, footer, bloc ou composant UI.
- Pas de pattern BEM + `@apply` dans `@layer components` pour remplacer les classes Tailwind dans le Twig.
- Pas de valeurs de design en dur dans les classes (couleurs hex, ombres custom) : passer par `@theme`.

## Exceptions (CSS autorisé)

Ces fichiers restent légitimes ; ils ne remplacent pas le styling Tailwind des composants :

- **`theme.css`** : tokens `@theme`.
- **`base/`** : reset, styles globaux (`html`, `body`), `@font-face`.
- **`utilities/`** : utilitaires Tailwind custom (`@utility`) ou helpers transverses (`container`, `scrollbar-hidden`).
- **Intégrations tierces** : surcharges de libs (Splide, Contact Form 7, WYSIWYG/prose) quand Tailwind seul ne suffit pas.

## Fichiers legacy

Le starter conserve encore quelques `components/*.css` (button, typographies, wysiwyg…). Ne pas les prendre comme modèle pour du nouveau code ; migrer vers Tailwind/Twig au toucher.

## Tokens vs classes arbitraires

Préférer les utilitaires issus de `@theme`. Les valeurs arbitraires (`text-[1.0625rem]`) restent acceptables pour des ajustements ponctuels ; si une valeur revient plusieurs fois, en faire un token.
