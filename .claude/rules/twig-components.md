---
paths:
  - "views/**/*.twig"
---

# Composants Twig

## Principe

Un composant dans `views/components/` encapsule son markup **et** ses préconditions. Le template parent passe les données ; le composant décide s'il a assez de contenu pour s'afficher.

## DO

- **Garde dans le composant** : tester `items|length`, `image`, `url`, etc. à l'intérieur du `.twig` inclus, pas dans le parent autour du `{% include %}`.

```twig
{# components/footer-nav.html.twig #}
{%- if items|length -%}
  <h3>{{ title }}</h3>
  <nav aria-label="{{ label }}">…</nav>
{%- endif -%}
```

```twig
{# parent #}
{{ include('components/footer-nav.html.twig', { title: '…', items: footer_items, label: '…' }) }}
```

- **`label`** pour le libellé accessible d'un `<nav>` (`aria-label`), pas `nav_label` ni `aria_label`.
- Documenter les `@param` en tête de fichier (docblock Twig).
- Nommer les params de façon courte et générique : `title`, `items`, `label`, `classes`.
- Côté modèle Timber, exposer au Twig des noms courts et génériques (`color`, `accent_color`, `text`, `day`) ; pas de suffixes `_class`, `_slug` ou de noms calqués sur les champs ACF (`day_color_class`). Le mapping vers les classes Tailwind vit dans le modèle PHP.
- **Inline plutôt que `{% set %}`** : dans les templates de page, préférer l'expression directement dans la garde et le markup plutôt qu'une variable intermédiaire.

```twig
{%- if post.hero.title | default(post.title) -%}
  <h1>{{ post.hero.title | default(post.title) }}</h1>
{%- endif -%}
```

Réserver `{% set %}` aux cas où la même valeur coûteuse est réutilisée plusieurs fois ou allège une condition complexe.

## Layout et comportement dans le parent

Un composant ne décide **jamais** de son placement dans le parent (sticky, colonne de grille, `self-start`, visibilité responsive liée au layout). Soit le parent passe ces classes via `classes`, soit le parent les pose sur un wrapper autour de l'`include`. Jamais hardcodées dans le composant.

```twig
{# DO: le parent décide du sticky #}
{{ include('components/toc.html.twig', {
  items: items,
  classes: ['lg:sticky', 'lg:top-32', 'lg:col-span-3']
}) }}

{# DONT: le composant s'auto-sticky #}
<nav class="… lg:sticky lg:top-32">
```

## DONT

- Pas de suffixe `_class` ou `_slug` sur les méthodes Timber exposées au Twig (`color`, pas `day_color_class`).
- Pas de `{%- if items -%}` autour d'un `{% include %}` quand le composant peut le faire lui-même.
- Pas de préfixe redondant sur les params (`nav_label`, `button_title`) quand le contexte du composant est déjà explicite.
- Pas de duplication de la même garde parent + enfant.
- Pas de `{% set foo = … %}` pour un affichage unique quand l'expression peut rester inline dans le `if` et le contenu.
- Pas de classes de layout/placement (`sticky`, `col-span-*`, `lg:top-*`, …) hardcodées dans un composant : passer par `classes` ou un wrapper parent.

## Références

- `views/components/footer-nav.html.twig` : garde `items | length` interne.
