---
paths:
  - "src/stylesheets/**/*.css"
  - "includes/schemes.php"
  - "**/*.twig"
---

# Design tokens

## Colors: roles, in the Tailwind namespace of their group

Templates paint with **roles** only. The group picks the Tailwind namespace:

| Group | CSS property | Classes |
| --- | --- | --- |
| Text: `primary` (ink), `secondary` (charcoal), `muted`, `inverse` (cream), `accent` (teal), `highlight` (gold), `error` | `--text-color-*` | `text-primary`, `text-muted`… |
| Background: `page` (cream), `surface` (cream-light), `white`, `inverse` (ink), `accent` (teal), `accent-secondary` (sky), `highlight` (gold) | `--background-color-*` | `bg-page`, `bg-surface`… |
| Border: `default` (ink), `subtle` (cream-border), `inverse` (cream), `accent`, `highlight`, `error` | `--border-color-*` | `border-default`, `divide-subtle`… |
| Buttons: `button-primary` (sky / white), `button-secondary` (gold / ink), `button-discord` | `--background-color-button-*`, `--text-color-button-*` | `bg-button-primary text-button-primary`… |
| Other: `accent`, `focus-ring`, `shadow` | `--color-*` | `accent-accent`, `outline-focus-ring`; `--color-shadow` feeds the `shadow-*` tokens |

- Values live in `includes/schemes.php`: primitives `cinq_palette()`, roles `cinq_scheme_roles()`, schemes `cinq_schemes()`, printed in the `<head>` by `cinq_colors_css()` (inline style registered in `Setup\Enqueue`). `theme.css` only declares the names (`@theme reference`, `--color-*: initial`): the Tailwind palette (`bg-white` of Tailwind, `text-gray-500`, `border-black`) no longer exists.
- The `@theme reference` block comes **after** the `@theme` block: `--text-*: initial` there would otherwise wipe the `--text-color-*` roles.
- Only the default scheme `''` exists (no block has a `color_scheme` field). A scheme added later goes in `cinq_schemes()` and is applied with `data-scheme`.
- A role that paints another property than its own goes through the variable: `ring-(--border-color-default)`, `bg-[repeating-linear-gradient(…var(--border-color-subtle)…)]`.
- Shadows mix `--color-shadow`: `--shadow-brutal-sm: 3px 4px 0 var(--color-shadow)`.
- Never `bg-[#1b1b1a]`, never a hex value in a template or a stylesheet outside `schemes.php`.

## Swatches stored in the database

Some class names are content: editors pick them in ACF choices (post color, tag and numbered list colors, split section accents, hero and CTA banner button styles) and in the WYSIWYG colors (`Plugins/ACF/Wysiwyg/ThemeColors.php`). The class name is saved in the database, so it must keep working:

- `text-teal`, `text-sky`, `text-gold`, `text-amber`, `bg-teal`, `bg-sky`, `bg-gold` (`--color-teal`, `--color-sky`, `--color-gold`, `--color-amber`);
- `bg-cream`, `bg-discord`, `text-cream`, `text-ink`, `text-white` (button styles).

They are declared at the end of the `@theme reference` block, pointing to `var(--palette-*)`. They are the only primitives allowed as classes, and only where the value comes from an ACF choice, a model mapping a category to a swatch (`SinglePost`, `SingleProject`), or the Twig default of such a choice. Renaming them means a migration script (WP-CLI `wp eval-file`) that rewrites the saved values.

## Token names in English

All custom property **suffixes** in `@theme` and `schemes.php` must be in **English**, kebab-case (`--color-accent`, not `--color-vert`). Never add French token names.

## No preset section backgrounds in the starter

The starter must not ship decorative section backgrounds (gradients, branded fills) in Twig templates. Background colors and images are chosen per project via tokens and block content, not baked into layout shells.

## Sizes in `rem` (no `px` in utilities)

All dimensional values in Tailwind classes and CSS must use **rem** or the **spacing scale** (`--spacing`), never **px** arbitrary values.

Applies to: `font-size`, `width`, `height`, `gap`, `padding`, `margin`, `inset`, etc.

- **Prefer spacing utilities** when the design value maps to the scale: `w-11.5` (46px), `gap-6.5` (26px), `py-3.5` (14px), `max-w-105` (420px / 26.25rem), not `w-[46px]`, `gap-[26px]`, or `max-w-[26.25rem]`.
- **Tailwind arbitrary values in Twig**: last resort only when no scale utility exists. Never use `[…rem]` or `[…px]` if the linter or IntelliSense proposes an equivalent scale class (e.g. `max-w-[26.25rem]` → `max-w-105`).
- **`@theme` tokens** (`--text-*`, `--width-*`, etc.): declare in rem, not px.
- **CSS** (`base/`, `utilities/`, legacy `components/`): dimensional properties in rem or `calc(var(--spacing) * n)`.

Conversion reference: `rem = px / 16` (e.g. `46px` → `2.875rem` or `w-11.5`, `26px` → `1.625rem` or `gap-6.5`).

**Exceptions:** `border-width` utilities (`border-2`), box-shadow offsets in `@theme` (`--shadow-brutal-sm`), and HTML `width`/`height` attributes on `<img>` (intrinsic dimensions).

If a value is reused, add a token in `@theme` rather than repeating rem arbitrary values in Twig.

## Letter-spacing in `em`

All `letter-spacing` values must be expressed in **em**, never in **px**.

- **`@theme` typography tokens** (`--text-*--letter-spacing`, or dedicated tokens): declare in em (`0.025em`, not `0.5px`).
- **Tailwind classes in Twig**: `tracking-[0.0227em]`, never `tracking-[0.5px]` or `tracking-wide` when a precise design value is required (utility presets are acceptable for generic typography classes).
- **CSS**: `letter-spacing` in em only.

Conversion reference: `em = px / font-size-px` on the same element (e.g. `0.5px` at `22px` / `1.375rem` → `0.0227em`).

If a value is reused, add a token in `@theme` rather than repeating em arbitrary values in Twig.

## Typography

La Cabane composes its type scale from `@theme` tokens in `theme.css`, each with a mobile and a desktop value (`--text-h1-mobile`, `--text-h1-desktop`, `--text-body-large-*`, `--text-button-*`, `--text-mention-*`…). The composite classes `h0` … `h5`, `h-on-title` and `text-brand` in `components/typographies.css` pair them (`text-h1-mobile lg:text-h1-desktop`). Body text uses `--default-font-family` (Atkinson Hyperlegible), headings `font-heading` (Shantell Sans), both self-hosted (`base/font-face.css`, `Enqueue::PRELOAD_FONTS`).

Radii are `--radius-*` tokens (`rounded-15`, `rounded-organic`), shadows `--shadow-*` tokens.

## Checklist when adding a token

1. English kebab-case name: a role in `schemes.php` (and its name in `@theme reference`) for a color, a token in `@theme` otherwise.
2. Used via a utility class in Twig/CSS, not an arbitrary value.
3. Sizes in rem or spacing scale, letter-spacing in em (see above).
4. `pnpm build` passes.
