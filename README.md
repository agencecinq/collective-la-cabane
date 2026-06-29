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
