# Collective La Cabane – WordPress Theme

WordPress theme for **Collective La Cabane**, built by [CINQ](https://agencecinq.com) on Timber/Twig, Vite, Tailwind CSS v4 and TypeScript.

## Stack

- **Templating** : Timber 2 + Twig
- **Build** : Vite (`pnpm dev` / `pnpm build`)
- **CSS** : Tailwind CSS v4, tokens in `src/stylesheets/theme.css`
- **JS** : TypeScript, components in `src/scripts/components/`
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

## Identifiers

| Key | Value |
| --- | --- |
| Text domain | `collective-la-cabane` |
| PHP namespace | `CollectiveLaCabane\` |
| npm package | `@agencecinq/collective-la-cabane` |
| Composer package | `agencecinq/collective-la-cabane` |

## Deployment

Production packaging is handled by `deploy.sh` and the GitHub release workflow on tag `v*`.
