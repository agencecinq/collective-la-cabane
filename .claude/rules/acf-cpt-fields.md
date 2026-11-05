---
paths:
  - "includes/Plugins/ACF/IncludeFields/*Fields.php"
  - "includes/Models/*.php"
  - "scripts/seed-*.php"
  - "scripts/migrate-*.php"
---

# Champs ACF des post types

## Principe

Les champs custom d'un post type (CPT ou natif) vivent dans un **onglet General** suivi d'un **groupe ACF `general`**. C'est le pattern du starter (`PostFields.php`) : extensible (autres onglets plus tard) et cohérent entre post types.

## Structure attendue

```
group_{post_type_key}
├── tab general          (type: tab, name: general)
└── group general        (type: group, name: general)
    ├── subtitle
    ├── event_date
    └── …
```

Référence starter : `includes/Plugins/ACF/IncludeFields/PostFields.php`.

## DO

- **Onglet + groupe `general`** pour tout nouveau groupe ACF lié à un post type.
- **Lecture PHP** via `get_field( 'general', $post_id )` ou une méthode `general()` sur le modèle Timber (`includes/Models/`).
- **Exposer au Twig** via des méthodes courtes du modèle (`day()`, `month()`, `color()`, `text()`), pas via des meta keys brutes ni des noms calqués sur ACF (`day_color_class`).
- **Couleurs / variantes visuelles** : stocker les classes Tailwind en `value` des `choices` ACF (littéraux PHP scannés au build), directement dans le layout ou le field group concerné ; pas de dict de mapping dans le Twig quand une value = une classe.
- **Seeds et migrations** : `update_field( 'general', array( 'event_date' => '…', … ), $post_id )`.
- **Seeds et migrations (WP-CLI)** : préférer la clé ACF du groupe (`field_{cpt}_general`, ex. `field_event_general`) plutôt que le name `general` seul, pour éviter les collisions entre field groups qui partagent le même name.
- **WP_Query / meta_query** sur un sous-champ de groupe : clé meta `{group}_{subfield}` (ex. `general_event_date`). Exposer la constante dans la classe `*Fields.php` si la clé est utilisée ailleurs (`EventFields::EVENT_DATE_META_KEY`).
- **CPT datés** : exclure les entrées périmées côté front via `pre_get_posts` dans `includes/Post/{Cpt}.php` ou via `FormatValue` pour les blocs Timber. Sur les posts natifs, la date d'événement vit dans `general.event_date` (`PostFields.php`).
- **Nouveaux onglets** : ajouter un `tab` puis un `group` homonyme (ex. tab `seo` + group `seo`), sans champs à la racine du field group.

## DONT

- Pas de champs ACF **à la racine** du field group d'un post type (ex. `event_date` sans groupe `general`).
- Pas de `get_field( 'event_date' )` direct dans le modèle quand le champ est dans `general`.
- Pas de meta key plate (`event_date`) dans les `meta_query` si le champ est rangé dans `general`.

## Exemple projet (bloc agenda)

| Fichier | Rôle |
|---|---|
| `PostFields.php` | `general.event_date`, `general.color` |
| `Models/SinglePost.php` | `day()`, `month()`, `color()`, `text()` |
| `Layouts/CategoryPosts.php` | bloc flexible `category_posts` |
| `FormatValue.php` | `upcoming_posts_query_args()` |
