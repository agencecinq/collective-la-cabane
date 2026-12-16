# Collective La Cabane – WordPress Theme

WordPress theme for **Collective La Cabane**, built by [CINQ](https://agencecinq.com) on Timber/Twig, Vite, Tailwind CSS v4 and TypeScript.

## Stack

- **Templating** : Timber 2 + Twig
- **Build** : Vite (`pnpm dev` / `pnpm build`)
- **CSS** : Tailwind CSS v4, color roles in `includes/schemes.php`, other tokens in `src/stylesheets/theme.css`
- **JS** : TypeScript, components in `src/scripts/components/` (loaded on demand with piecesjs)
- **PHP** : PSR-4, namespace `CollectiveLaCabane\`
- **Fields** : ACF (PHP definitions in `includes/Plugins/ACF/`)

## Getting started

Copy the environment template and set your local WordPress URL (used by the Vite dev server for full-page refresh):

```bash
cp .env.sample .env
```

Then edit `.env` and set `APP_URL` to your local site URL, derived from the project slug: `APP_URL = https://<slug>.local` (e.g. `https://collective-la-cabane.local`), without a trailing slash.

Then install dependencies and start the dev server:

```bash
composer install
pnpm install
pnpm dev
```

Production build:

```bash
pnpm build
```

Checks run by the CI on every pull request:

```bash
composer phpcs
pnpm typecheck
pnpm format:check
pnpm build
```

Required plugins: **Advanced Custom Fields PRO**, **Classic Editor** and **Contact Form 7**.

## Colors and fonts

Templates paint with color roles (`text-primary`, `bg-page`, `border-default`, …). Their values live in `includes/schemes.php` (primitives, roles, schemes) and are printed in the `<head>`; `theme.css` only declares the role names. The `teal`, `sky` and `gold` swatches are the only primitives used as classes, because editors pick them in ACF fields and the WYSIWYG, and the class names are stored in the database.

Atkinson Hyperlegible and Shantell Sans are self-hosted in `src/fonts/` (`@font-face` in `src/stylesheets/base/font-face.css`); the above-the-fold files are preloaded through `Enqueue::PRELOAD_FONTS`.

## Performance

- **Asset caching**: `.htaccess` serves `dist/` with `Cache-Control: public, max-age=31536000, immutable`, since Vite hashes every file name. It needs Apache with `mod_headers`; on Nginx, add the same header for the theme's `dist/` location. Never drop an unhashed file into `dist/` by hand.
- **Page navigation**: `src/stylesheets/utilities/view-transition.css` cross-fades between pages (skipped under `prefers-reduced-motion`), and `Setup\Enqueue` prefetches a linked page after a short hover through WordPress speculative loading (6.8+). Add the `no-prefetch` class to an internal link whose visit changes something.
- **Images**: hero and post thumbnail load eagerly with `fetchpriority="high"`, every other image is lazy; WebP sources are encoded at quality 82.
- **Contact Form 7**: its scripts load only on pages that render a form, and its stylesheet is replaced by `src/stylesheets/components/wpcf7.css`.

## Twig cache

With `WP_DEBUG` false (the default of a fresh install), Timber caches Twig and template edits will not show. Set `define( 'WP_DEBUG', true );` while developing, or clear `vendor/timber/timber/cache/*`. On `local` and `development` environments, an admin notice reminds you of this.

## Demo content and migrations

The `bin/` folder holds WP-CLI scripts to seed a local install (pages, posts, projects, resources, documents) and one-off content migrations. Run them from the WordPress root with ACF active:

```bash
wp eval-file wp-content/themes/collective-la-cabane/bin/seed-home-page.php
```

## Translations

```bash
php bin/make-pot.php          # regenerate the .pot (PHP + Twig) and recompile fr_FR.mo
wp i18n make-php languages    # regenerate fr_FR.l10n.php, which WordPress reads before the .mo
```

## Identifiers

| Key | Value |
| --- | --- |
| Text domain | `collective-la-cabane` |
| PHP namespace | `CollectiveLaCabane\` |
| npm package | `@agencecinq/collective-la-cabane` |
| Composer package | `agencecinq/collective-la-cabane` |

## Release

Push a semver tag (`v1.2.3`) to trigger `.github/workflows/release.yml`. The workflow sets `Version` in `style.css` (and `version` in `package.json` / `composer.json`) from the tag, runs `deploy.sh`, zips the theme, publishes a GitHub release, and commits the version bump back to the default branch.
