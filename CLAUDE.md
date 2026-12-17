# Thème WordPress CINQ

Ce dépôt est un thème WordPress de l'agence CINQ, basé sur le starter maison. Tout nouveau projet doit partir du starter de référence, jamais d'une simple copie du projet client précédent. Copier l'ancien projet traîne des identifiants, des tokens de design, des SVG, des polices et du PHP qui n'ont rien à voir avec le nouveau client, et oblige à un nettoyage manuel toujours incomplet (composer name jamais renommé, logos d'un autre client laissés dans `public/`, police déclarée qui ne correspond plus, etc.).

Quand l'utilisateur démarre un nouveau projet, applique la skill `init-nouveau-projet` : elle détecte les identifiants du projet courant et liste exactement quoi remplacer et nettoyer.

## Stack

- **Templating** : Timber 2 + Twig. Les `*.php` à la racine (`front-page.php`, `home.php`, `single-post.php`, `category.php`, `archive-<cpt>.php`, etc.) sont des routeurs WordPress qui chargent un contexte Timber et rendent un template de `views/pages/`, sans logique conditionnelle. La présentation vit dans les `.twig`, pas dans le PHP.
- **Build** : Vite (`pnpm dev` / `pnpm build`), plugin `laravel-vite-plugin`. Entrées : `src/stylesheets/styles.css` et `src/scripts/app.js`. Sortie dans `dist/` (gitignored).
- **CSS** : Tailwind CSS v4, configuré en CSS pur (pas de `tailwind.config.js`). Couleurs : rôles (`text-primary`, `bg-page`, `border-default`…), valeurs dans `includes/schemes.php` imprimées dans le `<head>`, noms seuls dans `@theme reference` de `src/stylesheets/theme.css` (la palette Tailwind par défaut n'existe plus). Seules exceptions : les pastilles `teal`, `sky`, `gold` choisies par les éditeurs et stockées en base (voir `design-tokens`). Typo, rayons et ombres : tokens `@theme` de `theme.css`. Polices auto-hébergées dans `src/fonts/` (`font-face.css`, préchargées via `Enqueue::PRELOAD_FONTS`). Le styling des composants se fait dans les `.twig` (classes utilitaires), pas dans des feuilles `components/*.css` (voir `tailwind-twig`).
- **JS** : TypeScript (`pnpm typecheck`). Composants dans `src/scripts/components/*.ts`, chargés à la demande via `load('<tag>', () => import(…))` de `piecesjs`. Pas d'objet global : une donnée PHP utile à un composant passe par le filtre core `script_module_data_{$module_id}` (`Enqueue::script_module_data()`) et se lit dans le JSON `wp-script-module-data-{$module_id}`. Libs : Blossom (`@blossom-carousel/web`, carrousel en scroll natif) et les Web Components [agencecinq/ui](https://agencecinq.github.io/ui/) (`@agencecinq/disclosure-button` pour le menu mobile). Toujours suivre le markup de la doc officielle, pas seulement le README npm.
- **PHP** : POO, PSR-4, standards WordPress (phpcs + wpcs, voir `phpcs.xml`). Le namespace racine est mappé sur `includes/`. Les classes sont rangées comme les fichiers du core WordPress (le hook `after_setup_theme` vit dans `includes/Setup/`, etc.).
- **Champs** : ACF. Les groupes sont définis en PHP dans `includes/Plugins/ACF/IncludeFields/` (et leurs `Layouts/` pour les blocs flexibles), pas seulement en JSON. Les champs d'un post type passent par un onglet + groupe `general` (voir `acf-cpt-fields`). Options globales du thème : Réglages > Thème (`options-theme`, autoload). Contenu éditorial des archives : page d'options ACF sous le menu du type de contenu (voir `archive-options`). Édition : **Classic Editor** (plugin requis).
- **CPT / taxonomies** : dans `includes/Post/` (`Post.php` pour les posts natifs et l'action AJAX `load_more_posts`, `Project`, `Document`, `Resource`) et `includes/Taxonomy/` (`ProjectType`, `ResourceCategory`).
- **i18n** : text domain unique, fichiers dans `languages/` (`.pot` nommé d'après le slug ; `.po`/`.mo`/`.l10n.php` par locale). Traduire dans `fr_FR.po`, puis `msgfmt -o languages/fr_FR.mo languages/fr_FR.po` et `wp i18n make-php languages` (régénère `fr_FR.l10n.php`, que WordPress lit en priorité sur le `.mo`). `wp i18n make-pot` ne lit pas les Twig : ne pas l'utiliser seul pour régénérer le `.pot`, il en retirerait leurs chaînes.
- **CI** : `.github/workflows/ci.yml` sur chaque PR et sur `main` : `composer phpcs`, `pnpm typecheck`, `pnpm format:check`, `pnpm build`.
- **Déploiement** : `deploy.sh` (build prod + purge des fichiers de dev), déclenché par le workflow `.github/workflows/release.yml` sur tag `v*`. Le workflow aligne aussi `style.css` / `package.json` / `composer.json` sur la version du tag et commit le bump sur la branche par défaut.
- **Cache** : `.htaccess` sert `dist/` (fichiers hashés) avec `Cache-Control: immutable` sur un an (Apache ; à reporter dans la conf Nginx le cas échéant).
- **Prérequis** : PHP 8.4, Composer, pnpm 12, Node 26 (`.nvmrc`).

## Arborescence clé

```
includes/
  Setup/            Bootstrap (Context, Enqueue, Twig, hooks core WP)
  schemes.php       Couleurs : primitives, rôles et schémas
  Post/  Taxonomy/  CPT et taxonomies
  Plugins/ACF/      Définition des champs et des blocs (IncludeFields/Layouts)
  Models/           Modèles Timber par contexte (Home, Page, SinglePost…)
  Traits/ Template/ Helpers transverses
src/stylesheets/    CSS source (theme.css = tokens @theme, styles.css = imports)
src/scripts/        TypeScript (components/*.ts montés via piecesjs)
src/icons/          SVG source -> compilés dans public/sprite.svg
src/img/  src/fonts/ Images statiques et polices
views/              Twig (pages/, blocks/, components/, svg/)
languages/          Traductions liées au text domain
acf-json/           Sync JSON ACF (si présent)
*.php (racine)      Routeurs WordPress -> Timber::render(...)
```

## Conventions à respecter

- Pas de logique métier dans les `*.php` racine : ils chargent le contexte et rendent un Twig.
- Nouvelle classe PHP : respecter PSR-4 et le rangement par fichier de core WP, et reprendre le docblock d'en-tête existant (`@package`, `@author CINQ <contact@agencecinq.com> (https://agencecinq.com)`). Faire passer phpcs.
- Nouveau bloc ACF : créer le layout dans `includes/Plugins/ACF/IncludeFields/Layouts/`, le template Twig correspondant dans `views/blocks/`, et le cas échéant le composant TS dans `src/scripts/components/`. Nommer par structure/fonction, jamais par page (voir `acf-blocks-reusability`).
- Nouvelle couleur : un rôle dans `includes/schemes.php` (primitive + rôle) et son nom dans `@theme reference` de `theme.css`. Autre token (typo, radius, ombre) : `@theme` de `theme.css`. Jamais en dur dans les classes utilitaires, suffixe **en anglais** (voir `design-tokens`).
- Nouvelle icône : ajouter le SVG dans `src/icons/`, puis `pnpm build` pour régénérer `public/sprite.svg`. L'utiliser via `views/svg/use.html.twig`.
- Images responsive : composant `views/components/image.html.twig` (srcset, WebP, lazy). Image au-dessus de la ligne de flottaison (hero, une d'article) : `loading: 'eager'` + `attributes: { fetchpriority: 'high' }` ; toutes les autres restent en lazy. Images statiques : `asset('src/img/...')`, exportées à 2× leur taille d'affichage.
- Styling UI : classes Tailwind dans les `.twig`, pas de feuille CSS dédiée par composant (voir `tailwind-twig`).
- Cache Twig : activé dès que `WP_DEBUG` est à false. En `local` / `development`, une notice admin le rappelle. En prod, vider `vendor/timber/timber/cache/*` après une modif de `.twig`.

## Standards de code et langue

- **WordPress Coding Standards (WPCS)** : tout le PHP suit les standards WordPress. Référence : https://github.com/WordPress/wpcs-docs/tree/master. Ils sont vérifiés par phpcs via `phpcs.xml` ; aucun code ne doit introduire de nouvelle erreur phpcs.
- **Langue du code** : le code et les commentaires (docblocks, commentaires inline, noms de variables, de fonctions et de classes) sont rédigés en anglais. Les chaînes destinées à l'utilisateur passent par les fonctions i18n (`__()`, `_e()`, etc.) avec le text domain du thème.
- Ne pas confondre avec la langue de ces fichiers de règles, qui restent en français pour l'équipe.

## Identité agence à ne jamais modifier

Ces chaînes appartiennent à l'agence, pas au projet, et restent identiques partout : `CINQ`, `contact@agencecinq.com`, `https://agencecinq.com`, les lignes `@author CINQ ...`, l'`Author` et l'`Author URI` de `style.css`. Ne pas les remplacer lors d'un renommage de projet.

## DO / DONT

Liste vivante des règles courtes. Elle s'enrichit au fil des projets (voir la section suivante).

DO :

- Suivre les WordPress Coding Standards et faire passer phpcs.
- Coder et commenter en anglais.
- Déclarer les tokens de design dans `@theme` de `theme.css` (noms en anglais, sizes en rem, letter-spacing en em, voir `design-tokens`).
- Passer les chaînes utilisateur par les fonctions i18n.
- Nommer les blocs ACF par structure ou fonction, pas par page (voir `acf-blocks-reusability`).
- Ranger les champs ACF d'un post type dans un onglet + groupe `general` (voir `acf-cpt-fields`).
- Commits en anglais avec gitmoji (voir la skill `git-commits`).
- Styler header, footer, blocs et composants avec Tailwind directement dans les `.twig` (voir `tailwind-twig`).
- Enrichir le markup avec schema.org quand un type correspond (voir `schema-org`).
- Avant de proposer du code ou une architecture custom (ACF, Timber, Vite, etc.), vérifier d'abord la doc officielle, le code du thème courant et du starter (`wp-cinquante-et-un`) : une option native existe souvent déjà.
- Encapsuler les gardes d'affichage dans les composants Twig inclus (voir `twig-components`).
- Placer chaque bloc flexible via `blocks/block.html.twig` : c'est le seul point d'inclusion, qui pose le marqueur `data-cinq-block` dans l'aperçu de [CINQ WP Editor](https://github.com/agencecinq/cinq-wp-editor) ; le conteneur de la pile porte `data-field="blocks"`, et l'élément qui rend un champ ACF de la page hors blocs porte son nom (`data-field="page_header"`).
- Formater les Twig avec le fork agence du plugin Prettier Twig, au style WPCS (`default( 'h2' )`, ` | `), voir `twig-wpcs`. `pnpm format` avant de pousser.
- Peindre avec les rôles de couleur (`text-primary`, `bg-surface`, `border-default`…), voir `design-tokens`.
- Empiler des éléments frères avec `space-y-*` (ou `gap-*`) sur le parent, pas avec des `mt-*` / `mb-*` conditionnels (voir `tailwind-twig`).
- Décoration sans contenu (séparateur, overlay) : pseudo `before:` / `after:` plutôt qu'un tag HTML vide, sans `content-['']` redondant (voir `tailwind-twig`).
- En TypeScript, privatiser champs et méthodes avec `#`, pas le mot-clé `private`. Un callback passé à `on` / `off` est un champ flèche (`#handleClick = () => {}`).
- Charger un composant JS utilisé par certains blocs via `load('<tag>', () => import('…'))` dans `app.js`, pas en import statique (seul ce qui sert sur toutes les pages, comme le menu mobile, reste importé directement).
- Utiliser des entités HTML nommées (`&nbsp;`, `&hellip;`, …) dans les chaînes UI (voir la skill `html-entities`).
- Extraits Timber 2 : `post.excerpt`, jamais `post.preview` ; requêtes Twig avec `get_posts({ … })` (voir `timber-twig`).

DONT :

- Pas de logique métier dans les `*.php` racine.
- Pas de valeurs de design en dur dans les classes utilitaires.
- Pas de valeurs dimensionnelles en px dans les classes Tailwind (`w-[46px]`, `gap-[26px]`, `text-[22px]`) ; utiliser l'échelle spacing ou rem (voir `design-tokens`).
- Pas de letter-spacing en px (`tracking-[0.5px]`) ; utiliser em (voir `design-tokens`).
- Pas de liens de navigation sans `<ul>`/`<li>` ni microdata `SiteNavigationElement` quand c'est un menu (voir `schema-org`).
- Pas de feuille `src/stylesheets/components/<nom>.css` pour styler un composant UI (BEM + `@apply`) ; utiliser Tailwind dans le Twig.
- Pas de `{%- if items -%}` autour d'un `{% include %}` quand le composant peut tester ses props lui-même (voir `twig-components`).
- Pas de backgrounds décoratifs preset (dégradés, fills de section) dans les templates du starter.
- Pas de couleur primitive (`bg-white` de la palette Tailwind, `--palette-*`) dans un template : un rôle. Exception : les pastilles `teal`, `sky`, `gold` stockées en base (voir `design-tokens`).
- Pas d'objet JS global : `script_module_data_{$module_id}`.
- Pas de nonce sur une action AJAX publique en lecture seule : un cache de page le servirait périmé.
- Pas de `fonts.googleapis.com` : héberger les polices dans le thème, Google Fonts comprises.
- Pas de valeurs `[…rem]` ou `[…px]` en arbitraire quand l'échelle Tailwind expose déjà l'utilitaire (`max-w-[26.25rem]` → `max-w-105`).
- Pas de `private` TypeScript : utiliser `#`.
- Ne pas modifier l'identité agence lors d'un renommage.
- Pas de préfixe de page dans les slugs de blocs ACF (`home_`, `about_`, etc.) ; voir `acf-blocks-reusability`.
- Pas de toolbar ACF custom ni de champs structurés de contournement tant qu'une option native ACF/WordPress suffit (ex. `toolbar => 'full'` pour le color picker WYSIWYG) ; voir `acf-blocks-reusability`.
- Pas d'emoji ni de tiret cadratin dans les contenus rédigés.

## Faire évoluer ces règles

Ce fichier est la base de vérité du thème et doit évoluer au fil des projets.

- Quand Jérémy (ou un autre membre de l'équipe) demande d'ajouter un DO ou un DONT, mets ce fichier à jour : ajoute la règle dans la section DO / DONT si elle est générale et transverse, ou complète la section pertinente.
- Si le DO ou le DONT concerne des fichiers précis (Twig, CSS, champs ACF, …), ne surcharge pas ce fichier : crée une règle dédiée dans `.claude/rules/<nom>.md`, avec en frontmatter `paths:` les globs des fichiers concernés (elle se charge quand on travaille sur ces fichiers), puis ajoute ici un pointeur d'une ligne vers cette règle.
- Si c'est une procédure à déclencher à la demande (init, remontée, commit, …), crée une skill dans `.claude/skills/<nom>/SKILL.md`, avec une `description` qui dit quand l'appliquer.
- Garde ce fichier concis : les détails longs vivent dans des règles dédiées, ce fichier reste la vue d'ensemble.

Règles (`.claude/rules/`) et skills (`.claude/skills/`) dédiées :

- `init-nouveau-projet` : procédure d'initialisation d'un nouveau projet à partir du thème.
- `remontee-vers-starter` : procédure pour faire remonter une brique d'un projet vers le starter (flux inverse de l'init).
- `git-commits` : messages de commit en anglais avec gitmoji.
- `html-entities` : entités HTML nommées dans les chaînes UI (`&nbsp;`, `&hellip;`, …).
- `design-tokens` : rôles de couleur (`includes/schemes.php`, `@theme reference`), pastilles stockées en base, tokens en anglais, sizes en rem, letter-spacing en em.
- `tailwind-twig` : styling en Tailwind dans les `.twig` ; feuilles `components/` figées (button, typographies, wpcf7, wysiwyg) ; pseudos plutôt que tags vides.
- `schema-org` : microdata schema.org dans les Twig (nav en ul/li, articles, etc.).
- `twig-components` : gardes, nommage des params, et layout via `classes` dans les composants Twig.
- `twig-wpcs` : style WPCS des Twig, appliqué par le fork agence du plugin Prettier Twig.
- `timber-twig` : Timber 2 en Twig (`get_posts` / `get_post` ; `post.excerpt`, pas `post.preview`).
- `archive-options` : page d'options ACF pour le contenu éditorial des archives (posts sous Articles, CPT sous son menu).
- `acf-blocks-reusability` : nommage et conception des blocs ACF flexibles réutilisables sur toutes les pages.
- `acf-cpt-fields` : onglet General et groupe `general` pour les champs ACF des post types.
