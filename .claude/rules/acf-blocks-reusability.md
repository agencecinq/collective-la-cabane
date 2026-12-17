---
paths:
  - "includes/Plugins/ACF/**/*.php"
  - "views/blocks/**/*.twig"
---

# Blocs ACF réutilisables

## Principe

Un bloc flexible ACF décrit une **section de contenu**, pas une page. Il doit pouvoir être ajouté, réordonné et réutilisé sur n'importe quelle page (accueil, landing, page intérieure) via le champ `blocks`.

## DO

- **Nommer par structure ou fonction**, pas par page : `hero`, `split_section`, `feature_cards`, `events` — pas `home_hero`, `about_team`, `contact_form_block`.
- **Labels admin descriptifs et neutres** : « Hero », « Split section », « Feature cards » — pas « Home — Hero » ni « Page contact — Bandeau ».
- **Un layout = un template Twig** : `acf_fc_layout` `hero` → `views/blocks/hero.html.twig` (conversion automatique dans `blocks/block.html.twig`, seul point d'inclusion d'un bloc).
- **Classe PHP = nom du layout en PascalCase** : `Hero.php`, `SplitSection.php`, dans `includes/Plugins/ACF/IncludeFields/Layouts/`.
- **Contenu entièrement éditable** : titres, textes, liens, repeaters — rien de figé à une page dans le PHP/Twig (pas de slug hardcodé, pas de `is_front_page()`).
- **Options de présentation en champs** : position média, couleur d'accent, affichage des décorations (`show_stars`, `show_accent`…) plutôt qu'un bloc dupliqué pour chaque variante.
- **Réutiliser les helpers existants** : `AcfFieldHelpers::media()`, `AcfFieldHelpers::settings()`, composants Twig (`button`, `image`, etc.).
- **Enregistrer dans `BlocksFields::$layouts`** sans restriction de page : le groupe `blocks` est sur le post type `page` ; c'est le contenu qui compose la home, pas le nom du bloc.
- **Documenter pour l'éditeur** : chaque layout commence par un champ `message` (« About this block ») qui décrit le rendu et l'usage ; les champs non évidents portent une `instructions` (format starter : texte + `<em>(Optional)</em>` si pertinent).

## DONT

- Pas de préfixe de page dans le slug ACF (`home_`, `front_`, `landing_`, `about_`).
- Pas de logique « page d'accueil seulement » dans le layout, le Twig ou le seed (sauf script de seed dédié qui *peuple* une page, sans lier le bloc à cette page).
- Pas de dupliquer un bloc existant du starter (`media_text`, `push`…) quand une variante peut être un champ en plus.
- Pas de nom client ou projet dans le slug du bloc ou les composants Twig : le design system vit dans les tokens CSS et les composants, pas dans les identifiants ACF.

## Nommage rapide

| Décrit… | Exemples de slug |
|---|---|
| Hero | `hero` |
| Navigation rapide | `quick_links` |
| Grille de tags / pills | `tag_grid`, `colored_tags` |
| Deux colonnes texte + média | `split_section`, `media_text` |
| Cartes / offres | `feature_cards` |
| Liste d'événements / agenda | `category_posts` |
| Bandeau CTA | `cta_banner` |

## Seed de contenu

Un script de seed (WP-CLI `wp eval-file`) qui pré-remplit une page (ex. accueil) compose des blocs génériques. Il utilise les slugs réutilisables (`acf_fc_layout => 'hero'`), pas des layouts spécifiques à une page.

Pour les CPT, les fixtures passent par le groupe `general` : `update_field( 'field_{cpt}_general', array( … ), $post_id )` (voir `acf-cpt-fields`).

## WYSIWYG et couleurs du thème

Avant d'ajouter une toolbar custom ou des champs structurés pour colorer du texte, vérifier les options natives ACF :

- **`toolbar => 'full'`** : inclut `forecolor` sur la **2ᵉ ligne** de la toolbar (bouton « Afficher plus d'outils » / `wp_adv`). Référence : `advanced-custom-fields-pro/includes/fields/class-acf-field-wysiwyg.php` (`get_toolbars()`).
- **`toolbar => 'basic'`** : pas de color picker.

Pour limiter la palette aux couleurs du design system et convertir le rendu en classes Tailwind :

- **`includes/Plugins/ACF/Wysiwyg/ThemeColors.php`** : source de vérité (sky, teal, gold).
- **`includes/Plugins/ACF/Wysiwyg/TinyMce.php`** : filtre `tiny_mce_before_init` → `textcolor_map` restreint.
- **`includes/Plugins/ACF/Wysiwyg/InlineColorFormatter.php`** : filtre `acf/format_value/type=wysiwyg` → `<span style="color:…">` devient `<span class="text-sky">` (etc.) au rendu ; retire le `<p>` wrapper TinyMCE sur le titre hero (`_hero_content_title`) pour un rendu valide dans le `<h1>`.

Ne pas créer de toolbar ACF dédiée si `full` + palette restreinte suffit.

## Clone média (`AcfFieldHelpers::media()`)

Le clone starter expose **`media.images[0]`** (mobile) et **`media.images[1]`** (desktop), plus **`media.video.file`**. Pas de clé `media.image`. Utiliser `components/media.html.twig` dans les blocs.
