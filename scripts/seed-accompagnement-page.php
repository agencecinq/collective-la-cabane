<?php
/**
 * Seed the Accompagnement page from the mockup.
 *
 * Usage: wp eval-file scripts/seed-accompagnement-page.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

require_once __DIR__ . '/seed-projects.php';

use CollectiveLaCabane\Post\Project;

$page_slug = 'accompagnement';

/**
 * Returns a page URL by slug.
 *
 * @param string $slug Page slug.
 * @return string
 */
function cabane_seed_page_url( string $slug ): string {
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
function cabane_seed_link( string $title, string $slug ): array {
	return array(
		'title'  => $title,
		'url'    => cabane_seed_page_url( $slug ),
		'target' => '',
	);
}

/**
 * Returns the Accompagnement page ID, creating the page when missing.
 *
 * @param string $slug Page slug.
 * @return int
 */
function cabane_seed_get_or_create_page( string $slug ): int {
	$page = get_page_by_path( $slug );

	if ( $page instanceof WP_Post ) {
		return (int) $page->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'   => __( 'Accompagnement', 'collective-la-cabane' ),
			'post_name'    => $slug,
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_content' => '',
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		echo esc_html( sprintf( 'Failed to create page: %s', $page_id->get_error_message() ) ) . "\n";
		return 0;
	}

	return (int) $page_id;
}

$project_ids = cabane_seed_projects();

$page_id = cabane_seed_get_or_create_page( $page_slug );

if ( ! $page_id ) {
	return;
}

$intro = 'Accompagner, transmettre, faire avec : nous soutenons la structuration, la professionnalisation, la création et la diffusion des projets artistiques et culturels — à chaque étape, et au plus près de vos besoins.';

wp_update_post(
	array(
		'ID'           => $page_id,
		'post_title'   => 'Accompagnement',
		'post_content' => '<p>' . esc_html( $intro ) . '</p>',
	)
);

update_field(
	'page_header',
	array(
		'overline'  => 'Accompagnement, activités & prestations',
		'title'     => 'On avance <span style="color:#2E8AD6">avec vous</span>',
		'show_star' => 1,
	),
	$page_id
);

$blocks = array(
	array(
		'acf_fc_layout' => 'numbered_section',
		'layout'        => array(
			'paddings' => array(
				'top'    => 50,
				'bottom' => 50,
			),
		),
		'index_number'  => '01',
		'theme'         => 'default',
		'card_style'    => 'tags',
		'accent_color'  => 'bg-teal',
		'show_accent'   => 1,
		'content'       => array(
			'title'        => 'L\'accompagnement',
			'intro'        => 'Des parcours d\'accompagnement individuels et collectifs, pensés dans une logique de « faire avec » : développer progressivement les capacités d\'action des personnes et des structures accompagnées.',
			'list_heading' => 'Les thématiques que l\'on peut accompagner :',
			'items'        => array(
				array( 'label' => 'Structuration des activités' ),
				array( 'label' => 'Professionnalisation' ),
				array( 'label' => 'Statuts & cadres juridiques' ),
				array( 'label' => 'Organisation' ),
				array( 'label' => 'Gouvernance' ),
				array( 'label' => 'Stratégie' ),
				array( 'label' => 'Partenariats' ),
				array( 'label' => 'Financements' ),
				array( 'label' => 'Coopération internationale' ),
				array( 'label' => 'Production' ),
				array( 'label' => 'Diffusion' ),
			),
		),
	),
	array(
		'acf_fc_layout' => 'numbered_section',
		'layout'        => array(
			'paddings' => array(
				'top'    => 64,
				'bottom' => 64,
			),
		),
		'index_number'  => '02',
		'theme'         => 'teal',
		'card_style'    => 'title_only',
		'accent_color'  => 'bg-teal',
		'show_accent'   => 0,
		'content'       => array(
			'title'        => 'Les formations & ateliers',
			'intro'        => 'Des temps pour monter en compétences, seul·e ou à plusieurs, autour des pratiques artistiques et des pratiques de gestion de projet.',
			'list_heading' => '',
			'items'        => array(
				array( 'label' => 'Pratiques artistiques' ),
				array( 'label' => 'Administration' ),
				array( 'label' => 'Production' ),
				array( 'label' => 'Diffusion' ),
				array( 'label' => 'Pratiques coopératives' ),
				array( 'label' => 'Gouvernance' ),
			),
		),
	),
	array(
		'acf_fc_layout' => 'numbered_section',
		'layout'        => array(
			'paddings' => array(
				'top'    => 70,
				'bottom' => 70,
			),
		),
		'index_number'  => '03',
		'theme'         => 'default',
		'card_style'    => 'text',
		'accent_color'  => 'bg-sky',
		'show_accent'   => 1,
		'content'       => array(
			'title'        => 'Les prestations',
			'intro'        => 'Une équipe mobilisable pour porter, avec vous ou pour vous, une partie de votre projet.',
			'list_heading' => '',
			'items'        => array(
				array(
					'label' => 'Administration',
					'text'  => 'Gestion, suivi, cadre juridique et social.',
				),
				array(
					'label' => 'Production',
					'text'  => 'Montage, budget et suivi de production.',
				),
				array(
					'label' => 'Diffusion',
					'text'  => 'Stratégie et mise en relation pour diffuser les projets.',
				),
				array(
					'label' => 'Coordination',
					'text'  => 'Pilotage et coordination de projets collectifs.',
				),
				array(
					'label' => 'Ingénierie culturelle',
					'text'  => 'Conception et structuration de dispositifs.',
				),
				array(
					'label' => 'Accompagnement de projets',
					'text'  => 'Un appui sur mesure, du démarrage à la concrétisation.',
				),
			),
		),
	),
	array(
		'acf_fc_layout' => 'project_cards',
		'layout'        => array(
			'paddings' => array(
				'top'    => 70,
				'bottom' => 70,
			),
		),
		'index_number'  => '04',
		'content'       => array(
			'title'    => 'Les projets',
			'intro'    => 'Les projets portés ou accompagnés par le collectif, sur le territoire et au-delà.',
			'projects' => $project_ids,
			'limit'    => 3,
			'link'     => array(
				'title'  => 'Voir tous les projets',
				'url'    => get_post_type_archive_link( Project::POST_TYPE ) ? get_post_type_archive_link( Project::POST_TYPE ) : home_url( '/projets/' ),
				'target' => '',
			),
		),
	),
	array(
		'acf_fc_layout' => 'cta_banner',
		'layout'        => array(
			'paddings' => array(
				'top'    => 60,
				'bottom' => 60,
			),
		),
		'theme'         => 'sky',
		'show_stars'    => 0,
		'content'       => array(
			'title' => 'Un projet, une envie, une question ?',
			'text'  => 'Parlons-en — l\'accompagnement commence souvent par une simple discussion.',
			'links' => array(
				array(
					'link'    => cabane_seed_link( 'Demander un accompagnement', 'contact' ),
					'variant' => 'bg-gold text-ink',
				),
			),
		),
	),
);

update_field( 'blocks', $blocks, $page_id );

echo esc_html( sprintf( 'Accompagnement page seeded on post #%d (%s)', $page_id, cabane_seed_page_url( $page_slug ) ) ) . "\n";
