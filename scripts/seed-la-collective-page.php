<?php
/**
 * Seed the La collective page from the mockup.
 *
 * Usage: wp eval-file scripts/seed-la-collective-page.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

$page_slug = 'la-collective';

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
 * Returns the La collective page ID, creating the page when missing.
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
			'post_title'   => __( 'La collective', 'collective-la-cabane' ),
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

/**
 * Returns an empty media group for split sections.
 *
 * @return array<string, mixed>
 */
function cabane_seed_empty_media(): array {
	return array(
		'video'  => array(
			'file'   => false,
			'poster' => false,
		),
		'images' => array(
			0 => false,
			1 => false,
		),
	);
}

$page_id = cabane_seed_get_or_create_page( $page_slug );

if ( ! $page_id ) {
	return;
}

$intro = 'Collective La Cabane est une association culturelle en cours de structuration, ancrée à Marseille. Un lieu ressource ouvert, accessible et pluridisciplinaire, dédié à l\'accompagnement des artistes, des collectifs, des structures et des habitant·es qui font vivre la culture.';

wp_update_post(
	array(
		'ID'           => $page_id,
		'post_title'   => 'La collective',
		'post_content' => '<p>' . esc_html( $intro ) . '</p>',
	)
);

update_field(
	'page_header',
	array(
		'overline'  => 'La collective',
		'title'     => 'Qui sommes-<span style="color:#2E8AD6">nous</span> ?',
		'show_star' => 1,
	),
	$page_id
);

$blocks = array(
	array(
		'acf_fc_layout'  => 'split_section',
		'layout'         => array(
			'paddings' => array(
				'top'    => 56,
				'bottom' => 56,
			),
		),
		'index_number'   => '01',
		'image_position' => 'right',
		'accent_color'   => 'text-teal bg-teal',
		'show_accent'    => 1,
		'show_star'      => 0,
		'star_asset'     => '',
		'media'          => cabane_seed_empty_media(),
		'content'        => array(
			'overline' => '',
			'title'    => 'Notre histoire',
			'text'     => '<p>Le projet est né d\'une rencontre professionnelle au sein de l\'association Les Têtes de l\'Art, où les membres fondateur·rices ont exercé des fonctions complémentaires liées à l\'accompagnement artistique, à la coordination de projets culturels et au développement d\'initiatives locales, nationales et internationales.</p><p>De ces parcours croisés est venu un constat partagé : le besoin d\'un lieu ressource coopératif, capable de soutenir celles et ceux qui portent des projets artistiques sur le territoire. La Cabane est née de cette envie commune.</p>',
			'link'     => array(),
			'button'   => array(),
			'notice'   => '',
			'items'    => array(),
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
		'card_style'    => 'outline_on_dark',
		'accent_color'  => 'bg-gold',
		'show_accent'   => 0,
		'content'       => array(
			'title'        => 'Notre projet',
			'intro'        => 'Soutenir la structuration et la création artistique, et contribuer à un écosystème culturel plus inclusif, coopératif et ancré dans les réalités du territoire.',
			'list_heading' => '',
			'items'        => array(
				array(
					'label' => 'Nos objectifs',
					'text'  => 'Soutenir la structuration, la professionnalisation, la création, la production et la diffusion.',
				),
				array(
					'label' => 'Les enjeux',
					'text'  => 'Un secteur culturel plus inclusif et coopératif, où l\'on mutualise plutôt que l\'on se concurrence.',
				),
				array(
					'label' => 'L\'accompagnement',
					'text'  => 'Une logique de « faire avec », pour développer progressivement les capacités d\'action.',
				),
				array(
					'label' => 'La coopération',
					'text'  => 'Transmission, entraide et mutualisation des compétences au cœur de notre fonctionnement.',
				),
				array(
					'label' => 'L\'ancrage territorial',
					'text'  => 'Partir des réalités de Marseille et de son territoire, au plus près des acteur·rices locaux.',
				),
				array(
					'label'    => '',
					'text'     => '« Un lieu qui se construit au fil des rencontres et des projets. »',
					'is_quote' => 1,
				),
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
		'card_style'    => 'values',
		'accent_color'  => 'bg-sky',
		'show_accent'   => 1,
		'content'       => array(
			'title'        => 'Nos valeurs',
			'intro'        => '',
			'list_heading' => '',
			'items'        => array(
				array(
					'label'        => 'Coopération',
					'text'         => 'Travailler ensemble, dans des relations horizontales et solidaires.',
					'accent_color' => 'bg-teal',
				),
				array(
					'label'        => 'Mutualisation',
					'text'         => 'Partager les compétences, les outils et les ressources.',
					'accent_color' => 'bg-sky',
				),
				array(
					'label'        => 'Transmission',
					'text'         => 'Faire circuler les savoirs et les expériences.',
					'accent_color' => 'bg-gold',
				),
				array(
					'label'        => 'Inclusion',
					'text'         => 'Accueillir la diversité des parcours et des pratiques.',
					'accent_color' => 'bg-sky',
				),
				array(
					'label'        => 'Accessibilité',
					'text'         => 'Lever les freins, rendre nos contenus clairs et ouverts à tou·tes.',
					'accent_color' => 'bg-teal',
				),
				array(
					'label'        => 'Expérimentation',
					'text'         => 'Essayer, se tromper, apprendre en faisant — assumer le bricolage.',
					'accent_color' => 'bg-gold',
				),
				array(
					'label'        => 'Accompagnement vers l\'autonomie',
					'text'         => '« Faire avec » plutôt que « faire à la place », pour rendre chacun·e capable d\'agir.',
					'accent_color' => 'bg-sky',
					'full_width'   => 1,
				),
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
		'index_number'  => '04',
		'theme'         => 'cream_light',
		'card_style'    => 'plain',
		'accent_color'  => 'bg-gold',
		'show_accent'   => 0,
		'content'       => array(
			'title'        => 'Notre fonctionnement',
			'intro'        => 'Une organisation collective et transparente, où chacun·e peut trouver sa place et contribuer à hauteur de ses envies et de son temps.',
			'list_heading' => '',
			'items'        => array(
				array(
					'label' => 'Gouvernance',
					'text'  => 'Une organisation collective et partagée, fondée sur la coopération et la décision commune.',
				),
				array(
					'label' => 'Organisation',
					'text'  => 'Des groupes de travail thématiques et des temps de coordination réguliers.',
				),
				array(
					'label' => 'Modalités d\'implication',
					'text'  => 'Plusieurs façons de contribuer, ponctuellement ou dans la durée, selon ses disponibilités.',
				),
				array(
					'label' => 'Fonctionnement collectif',
					'text'  => 'Des décisions construites ensemble, dans la transparence et l\'écoute.',
				),
			),
		),
	),
	array(
		'acf_fc_layout' => 'team',
		'layout'        => array(
			'paddings' => array(
				'top'    => 70,
				'bottom' => 70,
			),
		),
		'index_number'  => '05',
		'content'       => array(
			'title'            => 'L\'équipe & les partenaires',
			'intro'            => 'Des compétences complémentaires au service de l\'accompagnement, et des partenaires qui font vivre le projet sur le territoire.',
			'partners_heading' => 'Nos partenaires',
			'members'          => array(
				array(
					'name'     => 'Prénom Nom',
					'position' => 'Accompagnement & structuration',
					'image'    => false,
					'linkedin' => '',
				),
				array(
					'name'     => 'Prénom Nom',
					'position' => 'Coordination de projets',
					'image'    => false,
					'linkedin' => '',
				),
				array(
					'name'     => 'Prénom Nom',
					'position' => 'Production & diffusion',
					'image'    => false,
					'linkedin' => '',
				),
				array(
					'name'     => 'Prénom Nom',
					'position' => 'Administration & gestion',
					'image'    => false,
					'linkedin' => '',
				),
			),
			'partners'         => array(
				array(
					'logo' => false,
					'link' => '',
				),
				array(
					'logo' => false,
					'link' => '',
				),
				array(
					'logo' => false,
					'link' => '',
				),
				array(
					'logo' => false,
					'link' => '',
				),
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
			'title' => 'Envie d\'en savoir plus, ou de participer ?',
			'text'  => '',
			'links' => array(
				array(
					'link'    => cabane_seed_link( 'Nous rejoindre', 'participer' ),
					'variant' => 'bg-gold text-ink',
				),
				array(
					'link'    => cabane_seed_link( 'Nous écrire', 'contact' ),
					'variant' => 'bg-cream text-ink',
				),
			),
		),
	),
);

update_field( 'blocks', $blocks, $page_id );

echo esc_html( sprintf( 'La collective page seeded on post #%d (%s)', $page_id, cabane_seed_page_url( $page_slug ) ) ) . "\n";
