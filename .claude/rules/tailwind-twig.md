---
paths:
  - "views/**/*.twig"
  - "src/stylesheets/**/*.css"
---

# Tailwind dans les Twig

Header, footer, blocs et composants UI se stylent avec des classes Tailwind dans le `.twig`, pas avec une feuille BEM + `@apply` dédiée.

## Exception figée (`src/stylesheets/components/`)

Ces fichiers sont autorisés. Ne pas en ajouter d'autres.

| Fichier | Pourquoi |
|---|---|
| `typographies.css` | Classes de titres La Cabane (`h0` … `h5`, `h-on-title`, `text-brand`) qui composent les tokens `--text-*-mobile` / `-desktop` |
| `wpcf7.css` | Markup généré par Contact Form 7 (la feuille du plugin est retirée par `Enqueue::dequeue_styles()`) |
| `wysiwyg.css` | Markup de contenu éditorial, pas un composant que l'on contrôle |

Pour un nouveau composant (tease, drawer, chip, bloc) : classes Tailwind dans le Twig. Si un style n'est pas exprimable en utilitaires (ex. CSS Anchor Positioning), le mettre dans `src/stylesheets/utilities/`.

## Espacement vertical entre frères

Préférer **`space-y-*`** (ou `gap-*` en flex/grid) sur le conteneur parent plutôt que des marges conditionnelles (`mt-*`, `mb-*`) sur chaque enfant.

```twig
{# DO: empilement de blocs frères #}
<div class="space-y-5">
  {%- if breadcrumb -%}{{- breadcrumb | raw -}}{%- endif -%}
  <h1>{{ post.title }}</h1>
  {%- if post.excerpt({ read_more: false }) | striptags | trim -%}
    <p>{{ post.excerpt({ read_more: false }) }}</p>
  {%- endif -%}
</div>

{# DONT: marge ajoutée seulement si l'élément précédent existe #}
<h1 class="{{ breadcrumb ? 'mt-5' : '' }}">{{ post.title }}</h1>
```

**Exceptions légitimes** : `mt-*` / `mb-*` pour séparer une section d'un autre bloc parent (ex. `mt-10` après une zone `.wysiwyg`), paddings de section (`spacing_top` / `spacing_bottom` du bloc), ou cas où les enfants ne sont pas des frères directs (grid item isolé, positionnement absolu).

Même logique horizontale : `space-x-*` ou `gap-*` plutôt que `ml-*` conditionnel entre items inline.

## Échelle Tailwind avant valeurs arbitraires

Préférer les utilitaires de l'échelle (`max-w-105`, `w-11.5`, `gap-6.5`) aux crochets `[…rem]` ou `[…px]`. Si le linter Tailwind propose une réécriture (ex. `max-w-[26.25rem]` → `max-w-105`), appliquer la variante scale. Voir `design-tokens`.

## Pseudos `before:` / `after:`

### Préférer un pseudo à un tag vide

Décoration sans contenu (scrim, séparateur, ligne, overlay) : `before:` / `after:` sur le parent plutôt qu'un `<div>` / `<span>` vide, quand c'est possible. Garder un vrai tag s'il faut sémantique, focus, lien, image ou texte accessible, ou si un pseudo ne peut pas exprimer la mise en page (plusieurs couches indépendantes qui ont chacune besoin de leur propre contexte d'empilement). `::after` pour peindre au-dessus des enfants ; `::before` derrière ou en séparateur leading.

```twig
{# DO #}
<div class="absolute inset-0 after:absolute after:inset-0 after:bg-hero-overlay">

{# DONT #}
<div class="absolute inset-0">
  <div class="absolute inset-0 bg-hero-overlay" aria-hidden="true"></div>
</div>
```

```twig
{# DO : séparateur de liste en ::before #}
<li class="flex items-center gap-3.75 before:block before:h-3.5 before:w-px before:bg-(--border-color-default) first:before:hidden">

{# DONT #}
<li class="flex items-center gap-3.75">
  {%- if not loop.first -%}
    <span class="block h-3.5 w-px bg-(--border-color-default)" aria-hidden="true"></span>
  {%- endif -%}
```

### Pas de `content-['']` redondant

Dès qu'une classe `before:*` ou `after:*` est présente, Tailwind v3.4+ / v4 pose déjà `content: ""` sur le pseudo. **Ne pas** ajouter `before:content-['']` / `after:content-['']`.

```twig
{# DO #}
<div class="after:absolute after:inset-0 after:bg-hero-overlay">

{# DONT #}
<div class="after:absolute after:inset-0 after:bg-hero-overlay after:content-['']">
```

Réserver `before:content-['…']` / `after:content-['…']` aux cas où le pseudo doit afficher un caractère ou une chaîne non vide.
