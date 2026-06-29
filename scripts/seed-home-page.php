<?php
/**
 * Seed the front page blocks from the home mockup.
 *
 * Usage: wp eval-file scripts/seed-home-page.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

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

$blocks = array(
	array(
		'acf_fc_layout' => 'hero_intro',
		'show_stars'    => 1,
		'media'         => array(
			'image' => 0,
			'video' => '',
		),
		'content'       => array(
			'overline' => 'Association culturelle · Marseille & son territoire',
			'title'    => 'Un lieu ressource pour faire vivre la culture,<br><span style="color:#2E8AD6">ensemble.</span>',
			'intro'    => 'Collective La Cabane accompagne les artistes, les porteur·euses de projets, les collectifs et les habitant·es qui souhaitent développer des initiatives artistiques et culturelles. On avance dans une logique de coopération, de transmission et de « faire avec ».',
			'links'    => array(
				array(
					'link'    => cabane_link( 'Découvrir l\'accompagnement', 'accompagnement' ),
					'variant' => 'teal',
				),
				array(
					'link'    => cabane_link( 'Nous écrire', 'contact' ),
					'variant' => 'cream',
				),
			),
		),
	),
	array(
		'acf_fc_layout' => 'quick_links',
		'content'       => array(
			'label' => 'Explorer :',
			'links' => array(
				array( 'link' => cabane_link( 'La collective', 'la-collective' ) ),
				array( 'link' => cabane_link( 'Accompagnement & prestations', 'accompagnement' ) ),
				array( 'link' => cabane_link( 'Ressources', 'ressources' ) ),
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
		'image_position' => 'right',
		'accent_color'   => 'sky',
		'show_accent'    => 1,
		'show_star'      => 1,
		'star_asset'     => 'star-teal2.png',
		'media'          => array(
			'image' => 0,
			'video' => '',
		),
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
		'content'       => array(
			'title' => 'Nos valeurs',
			'intro' => 'Ce qui guide notre manière de travailler, collective et évolutive.',
			'items' => array(
				array(
					'label' => 'Coopération',
					'color' => 'teal',
				),
				array(
					'label' => 'Mutualisation',
					'color' => 'sky',
				),
				array(
					'label' => 'Transmission',
					'color' => 'gold',
				),
				array(
					'label' => 'Inclusion',
					'color' => 'sky',
				),
				array(
					'label' => 'Accessibilité',
					'color' => 'teal',
				),
				array(
					'label' => 'Expérimentation',
					'color' => 'gold',
				),
				array(
					'label' => 'Accompagnement vers l\'autonomie',
					'color' => 'sky',
				),
			),
		),
	),
	array(
		'acf_fc_layout' => 'events',
		'content'       => array(
			'title'  => 'À venir',
			'intro'  => 'Rencontres, ateliers et permanences de la collective.',
			'link'   => cabane_link( 'Tout l\'agenda', 'actualites' ),
			'events' => array(
				array(
					'day'       => '12',
					'month'     => 'sept.',
					'day_color' => 'teal',
					'title'     => 'Atelier — Structurer son association',
					'text'      => 'Statuts, gouvernance et premières démarches. Marseille · sur inscription.',
				),
				array(
					'day'       => '26',
					'month'     => 'sept.',
					'day_color' => 'sky',
					'title'     => 'Permanence d\'accompagnement',
					'text'      => 'Un temps d\'écoute pour parler de votre projet. Gratuit · ouvert à tou·tes.',
				),
				array(
					'day'       => '10',
					'month'     => 'oct.',
					'day_color' => 'gold',
					'title'     => 'Rencontre du collectif',
					'text'      => 'Groupes de travail, ressources partagées et moment convivial.',
				),
			),
		),
	),
	array(
		'acf_fc_layout'  => 'split_section',
		'image_position' => 'left',
		'accent_color'   => 'teal',
		'show_accent'    => 1,
		'show_star'      => 1,
		'star_asset'     => 'star-yellow.png',
		'media'          => array(
			'image' => 0,
			'video' => '',
		),
		'content'        => array(
			'overline' => 'Ressources & partage',
			'title'    => 'Un centre de ressources ouvert, construit petit à petit',
			'text'     => '<p>Outils, guides, modèles et ressources méthodologiques à disposition des artistes, collectifs et acteur·rices culturels. Une démarche de transmission et de mutualisation des savoirs, en accès libre autant que possible.</p>',
			'link'     => array(),
			'button'   => cabane_link( 'Explorer les ressources', 'ressources' ),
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
					'variant' => 'discord',
				),
				array(
					'link'    => cabane_link( 'Devenir membre', 'participer' ),
					'variant' => 'gold',
				),
			),
		),
	),
);

update_field( 'blocks', $blocks, $front_page_id );

echo esc_html( sprintf( 'Front page blocks seeded on post #%d', $front_page_id ) ) . "\n";
