<?php
/**
 * Seed the front page blocks from the home mockup.
 *
 * Usage: wp eval-file bin/seed-home-page.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

define( 'CABANE_SKIP_CATEGORY_POSTS_SEED_OUTPUT', true );
require_once __DIR__ . '/seed-category-posts.php';

$front_page_id = (int) get_option( 'page_on_front' );

if ( ! $front_page_id ) {
	echo "No static front page configured.\n";
	return;
}

/**
 * Returns a page URL by slug.
 *
 * @param string $slug Page slug.
 * @return string
 */
function cabane_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );

	return $page instanceof WP_Post ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Builds an ACF link array.
 *
 * @param string $title Link title.
 * @param string $slug  Page slug.
 * @return array<string, string>
 */
function cabane_link( string $title, string $slug ): array {
	return array(
		'title'  => $title,
		'url'    => cabane_page_url( $slug ),
		'target' => '',
	);
}

/**
 * Builds an ACF link array for the resources archive.
 *
 * @param string $title Link title.
 * @return array<string, string>
 */
function cabane_resource_archive_link( string $title ): array {
	$url = get_post_type_archive_link( 'resource' );

	return array(
		'title'  => $title,
		'url'    => is_string( $url ) && '' !== $url ? $url : home_url( '/ressources/' ),
		'target' => '',
	);
}

/**
 * Returns the attachment ID for a theme asset, importing it if needed.
 *
 * @param string $filename Asset filename in src/img/png/.
 * @return int Attachment ID, or 0 on failure.
 */
function cabane_theme_png_attachment_id( string $filename ): int {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- One-off CLI seed.
				array(
					'key'     => '_wp_attached_file',
					'value'   => $filename,
					'compare' => 'LIKE',
				),
			),
		)
	);

	if ( ! empty( $existing[0] ) ) {
		return (int) $existing[0];
	}

	$theme_dir = get_template_directory();
	$file_path = $theme_dir . '/src/img/png/' . $filename;

	if ( ! is_readable( $file_path ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp_file = wp_tempnam( $filename );

	if ( false === $tmp_file || ! copy( $file_path, $tmp_file ) ) {
		return 0;
	}

	$attachment_id = media_handle_sideload(
		array(
			'name'     => $filename,
			'tmp_name' => $tmp_file,
		),
		0
	);

	if ( is_wp_error( $attachment_id ) ) {
		wp_delete_file( $tmp_file );
		return 0;
	}

	return (int) $attachment_id;
}

/**
 * Builds an ACF media clone array.
 *
 * @param int $image_id Attachment ID for the desktop image.
 * @return array<string, mixed>
 */
function cabane_media( int $image_id = 0 ): array {
	return array(
		'video'  => array(
			'file'   => false,
			'poster' => false,
		),
		'images' => array(
			0 => false,
			1 => $image_id ? $image_id : false,
		),
	);
}

$hero_logo_id = cabane_theme_png_attachment_id( 'logo-cabane-trim.png' );

$blocks = array(
	array(
		'acf_fc_layout' => 'hero',
		'layout'        => array(
			'paddings' => array(
				'top'    => 72,
				'bottom' => 72,
			),
		),
		'show_stars'    => 1,
		'media'         => cabane_media( $hero_logo_id ),
		'content'       => array(
			'overline' => 'Association culturelle · Marseille & son territoire',
			'title'    => 'Un lieu ressource pour faire vivre la culture,<br><span style="color:#2E8AD6">ensemble.</span>',
			'intro'    => 'Collective La Cabane accompagne les artistes, les porteur·euses de projets, les collectifs et les habitant·es qui souhaitent développer des initiatives artistiques et culturelles. On avance dans une logique de coopération, de transmission et de « faire avec ».',
			'links'    => array(
				array(
					'link'    => cabane_link( 'Découvrir l\'accompagnement', 'accompagnement' ),
					'variant' => 'bg-teal text-cream',
				),
				array(
					'link'    => cabane_link( 'Nous écrire', 'contact' ),
					'variant' => 'bg-cream text-ink',
				),
			),
		),
	),
	array(
		'acf_fc_layout' => 'quick_links',
		'layout'        => array(
			'paddings' => array(
				'top'    => 0,
				'bottom' => 56,
			),
		),
		'content'       => array(
			'label' => 'Explorer :',
			'links' => array(
				array( 'link' => cabane_link( 'La collective', 'la-collective' ) ),
				array( 'link' => cabane_link( 'Accompagnement & prestations', 'accompagnement' ) ),
				array( 'link' => cabane_resource_archive_link( 'Ressources' ) ),
				array( 'link' => cabane_link( 'Documents fondateurs', 'documents-fondateurs' ) ),
				array( 'link' => cabane_link( 'Actualités', 'actualites' ) ),
				array( 'link' => cabane_link( 'Participer', 'participer' ) ),
			),
		),
	),
	array(
		'acf_fc_layout' => 'tag_grid',
		'show_accent'   => 1,
		'content'       => array(
			'title' => 'À qui on s\'adresse',
			'items' => array(
				array( 'label' => 'Artistes' ),
				array( 'label' => 'Porteur·euses de projets' ),
				array( 'label' => 'Collectifs' ),
				array( 'label' => 'Associations' ),
				array( 'label' => 'Structures culturelles' ),
				array( 'label' => 'Acteur·rices de l\'ESS' ),
				array( 'label' => 'Habitant·es de Marseille' ),
				array( 'label' => 'Partenaires & financeur·euses' ),
			),
		),
	),
	array(
		'acf_fc_layout'  => 'split_section',
		'layout'         => array(
			'paddings' => array(
				'top'    => 64,
				'bottom' => 76,
			),
		),
		'image_position' => 'right',
		'accent_color'   => 'text-sky bg-sky',
		'show_accent'    => 1,
		'show_star'      => 1,
		'star_asset'     => 'star-teal2.png',
		'media'          => cabane_media(),
		'content'        => array(
			'overline' => 'La collective',
			'title'    => 'Né d\'une rencontre, ancré sur le territoire',
			'text'     => '<p>La Cabane est née de la rencontre de professionnel·les de l\'accompagnement artistique et de la coordination de projets culturels. Une envie commune : un lieu ressource ouvert, accessible et pluridisciplinaire, au service d\'un écosystème culturel plus inclusif et coopératif.</p><p>On y assume une approche « do it yourself » : artisanale, expérimentale et collective, qui se construit au fil des projets et des contributions.</p>',
			'link'     => cabane_link( 'Lire notre histoire, notre projet & nos valeurs', 'la-collective' ),
			'button'   => array(),
			'notice'   => '',
			'items'    => array(),
		),
	),
	array(
		'acf_fc_layout' => 'feature_cards',
		'content'       => array(
			'title' => 'Ce qu\'on propose',
			'intro' => 'Accompagner, transmettre, faire avec. Nos activités soutiennent la structuration, la professionnalisation, la création et la diffusion des projets artistiques et culturels.',
			'cards' => array(
				array(
					'icon'  => 'star-teal.png',
					'title' => 'Accompagnement',
					'text'  => 'Des parcours individuels et collectifs, dans une logique de « faire avec » pour développer l\'autonomie.',
					'meta'  => 'Structuration · professionnalisation · statuts & cadres juridiques · gouvernance · stratégie · financements · production · diffusion · coopération internationale',
				),
				array(
					'icon'  => 'star-blue.png',
					'title' => 'Formations & ateliers',
					'text'  => 'Des temps pour monter en compétences, seul·e ou à plusieurs.',
					'meta'  => 'Pratiques artistiques · administration · production · diffusion · pratiques coopératives · gouvernance',
				),
				array(
					'icon'  => 'star-yellow.png',
					'title' => 'Prestations',
					'text'  => 'Une équipe mobilisable pour porter une partie de votre projet.',
					'meta'  => 'Administration · production · diffusion · coordination · ingénierie culturelle · accompagnement de projets',
				),
				array(
					'icon'  => 'star-teal2.png',
					'title' => 'Projets',
					'text'  => 'Les projets portés ou accompagnés par le collectif, sur le territoire et au-delà.',
					'meta'  => 'Création · coopération · ancrage local · ouverture nationale & internationale',
				),
			),
		),
	),
	array(
		'acf_fc_layout' => 'colored_tags',
		'layout'        => array(
			'paddings' => array(
				'top'    => 76,
				'bottom' => 76,
			),
		),
		'content'       => array(
			'title' => 'Nos valeurs',
			'intro' => 'Ce qui guide notre manière de travailler, collective et évolutive.',
			'items' => array(
				array(
					'label' => 'Coopération',
					'color' => 'bg-teal',
				),
				array(
					'label' => 'Mutualisation',
					'color' => 'bg-sky',
				),
				array(
					'label' => 'Transmission',
					'color' => 'bg-gold',
				),
				array(
					'label' => 'Inclusion',
					'color' => 'bg-sky',
				),
				array(
					'label' => 'Accessibilité',
					'color' => 'bg-teal',
				),
				array(
					'label' => 'Expérimentation',
					'color' => 'bg-gold',
				),
				array(
					'label' => 'Accompagnement vers l\'autonomie',
					'color' => 'bg-sky',
				),
			),
		),
	),
	array(
		'acf_fc_layout' => 'category_posts',
		'layout'        => array(
			'paddings' => array(
				'top'    => 70,
				'bottom' => 70,
			),
		),
		'content'       => array(
			'title'    => 'À venir',
			'intro'    => 'Rencontres, ateliers et permanences de la collective.',
			'link'     => cabane_link( 'Tout l\'agenda', 'actualites' ),
			'category' => 0,
			'posts'    => array(),
		),
	),
	array(
		'acf_fc_layout'  => 'split_section',
		'layout'         => array(
			'paddings' => array(
				'top'    => 64,
				'bottom' => 76,
			),
		),
		'image_position' => 'left',
		'accent_color'   => 'text-teal bg-teal',
		'show_accent'    => 1,
		'show_star'      => 1,
		'star_asset'     => 'star-yellow.png',
		'media'          => cabane_media(),
		'content'        => array(
			'overline' => 'Ressources & partage',
			'title'    => 'Un centre de ressources ouvert, construit petit à petit',
			'text'     => '<p>Outils, guides, modèles et ressources méthodologiques à disposition des artistes, collectifs et acteur·rices culturels. Une démarche de transmission et de mutualisation des savoirs, en accès libre autant que possible.</p>',
			'link'     => array(),
			'button'   => cabane_resource_archive_link( 'Explorer les ressources' ),
			'notice'   => 'Rubrique en construction — enrichie au fil des projets.',
			'items'    => array(
				array( 'label' => 'Guides & fiches pratiques' ),
				array( 'label' => 'Modèles de documents' ),
				array( 'label' => 'Ressources juridiques & ESS' ),
				array( 'label' => 'Appels à projets' ),
				array( 'label' => 'Dispositifs de financement' ),
				array( 'label' => 'Retours d\'expérience' ),
			),
		),
	),
	array(
		'acf_fc_layout' => 'cta_banner',
		'layout'        => array(
			'paddings' => array(
				'top'    => 76,
				'bottom' => 76,
			),
		),
		'show_stars'    => 1,
		'content'       => array(
			'title' => 'Rejoindre la collective',
			'text'  => 'Adhésion, groupes de travail, espaces de contribution… Il y a plein de façons de prendre part au projet. On échange aussi au quotidien sur notre serveur Discord.',
			'links' => array(
				array(
					'link'    => array(
						'title'  => 'Rejoindre le Discord',
						'url'    => '#',
						'target' => '',
					),
					'variant' => 'bg-discord text-white',
				),
				array(
					'link'    => cabane_link( 'Devenir membre', 'participer' ),
					'variant' => 'bg-gold text-ink',
				),
			),
		),
	),
);

$events_category_id = cabane_events_category_id();
$post_ids           = cabane_seed_category_posts();

foreach ( $blocks as $index => $block ) {
	if ( ( $block['acf_fc_layout'] ?? '' ) === 'category_posts' ) {
		if ( $events_category_id ) {
			$blocks[ $index ]['content']['category'] = $events_category_id;
		}

		if ( ! empty( $post_ids ) ) {
			$blocks[ $index ]['content']['posts'] = $post_ids;
		}
	}
}

update_field( 'blocks', $blocks, $front_page_id );

echo esc_html( sprintf( 'Front page blocks seeded on post #%d', $front_page_id ) ) . "\n";
