<?php
/**
 * Seed the resources archive settings, categories and demo resources.
 *
 * Usage: wp eval-file scripts/seed-resources-page.php
 *
 * @package CollectiveLaCabane
 */

use CollectiveLaCabane\Post\Resource;
use CollectiveLaCabane\Taxonomy\ResourceCategory;

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

$page_slug = 'ressources';

/**
 * Returns the resources archive URL.
 *
 * @return string
 */
function cabane_seed_resources_archive_url(): string {
	$url = get_post_type_archive_link( Resource::POST_TYPE );

	return is_string( $url ) && '' !== $url ? $url : home_url( '/ressources/' );
}

/**
 * Removes the legacy resources page so the CPT archive can use /ressources/.
 *
 * @param string $slug Page slug.
 * @return void
 */
function cabane_seed_remove_legacy_resources_page( string $slug ): void {
	$page = get_page_by_path( $slug );

	if ( ! $page instanceof WP_Post ) {
		return;
	}

	wp_trash_post( (int) $page->ID );
}

/**
 * Seeds resource category terms.
 *
 * @return void
 */
function cabane_seed_resource_categories(): void {
	$terms = array(
		'guides-fiches-pratiques' => array(
			'name'        => 'Guides & fiches pratiques',
			'description' => 'Méthodes pas à pas pour avancer sereinement.',
			'icon'        => '📘',
		),
		'modeles-outils'          => array(
			'name'        => 'Modèles & outils',
			'description' => 'Modèles de documents et outils à réutiliser.',
			'icon'        => '🗂️',
		),
		'juridique-ess'           => array(
			'name'        => 'Juridique & ESS',
			'description' => 'Cadres juridiques, statuts, économie sociale et solidaire.',
			'icon'        => '⚖️',
		),
		'appels-a-projets'        => array(
			'name'        => 'Appels à projets',
			'description' => 'Opportunités et dispositifs ouverts.',
			'icon'        => '📣',
		),
		'financements'            => array(
			'name'        => 'Financements',
			'description' => 'Dispositifs de financement et de soutien.',
			'icon'        => '💶',
		),
		'retours-experience'      => array(
			'name'        => 'Retours d\'expérience',
			'description' => 'Ressources produites et partagées par le collectif.',
			'icon'        => '🧰',
		),
	);

	foreach ( $terms as $slug => $data ) {
		$existing = term_exists( $slug, ResourceCategory::TAXONOMY );

		if ( ! $existing ) {
			$result = wp_insert_term(
				$data['name'],
				ResourceCategory::TAXONOMY,
				array(
					'slug'        => $slug,
					'description' => $data['description'],
				)
			);

			if ( is_wp_error( $result ) ) {
				continue;
			}

			$term_id = (int) $result['term_id'];
		} else {
			$term_id = is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
		}

		update_term_meta( $term_id, ResourceCategory::META_ICON, $data['icon'] );
	}
}

/**
 * Returns a resource category term ID by slug.
 *
 * @param string $slug Term slug.
 * @return int
 */
function cabane_seed_resource_category_id( string $slug ): int {
	$term = get_term_by( 'slug', $slug, ResourceCategory::TAXONOMY );

	return $term instanceof WP_Term ? (int) $term->term_id : 0;
}

/**
 * Seeds demo resources.
 *
 * @return int
 */
function cabane_seed_resources(): int {
	$fixtures = array(
		array(
			'slug'         => 'guide-statuts-association',
			'title'        => 'Guide : choisir un statut associatif',
			'excerpt'      => 'Une fiche pour comparer les statuts courants et leurs implications juridiques.',
			'icon'         => '📘',
			'category'     => 'guides-fiches-pratiques',
			'external_url' => 'https://example.com/guide-statuts',
			'menu_order'   => 1,
		),
		array(
			'slug'         => 'fiche-montage-projet-culturel',
			'title'        => 'Fiche pratique : monter un projet culturel',
			'excerpt'      => 'Étapes clés, calendrier type et points de vigilance pour structurer un projet.',
			'icon'         => '📘',
			'category'     => 'guides-fiches-pratiques',
			'external_url' => 'https://example.com/montage-projet',
			'menu_order'   => 2,
		),
		array(
			'slug'         => 'guide-budget-previsionnel',
			'title'        => 'Guide : construire un budget prévisionnel',
			'excerpt'      => 'Lignes budgétaires courantes, coûts cachés et conseils pour anticiper.',
			'icon'         => '📘',
			'category'     => 'guides-fiches-pratiques',
			'external_url' => 'https://example.com/budget-previsionnel',
			'menu_order'   => 3,
		),
		array(
			'slug'         => 'modele-convention-partenariat',
			'title'        => 'Modèle de convention de partenariat',
			'excerpt'      => 'Un canevas adaptable pour formaliser un partenariat culturel.',
			'icon'         => '🗂️',
			'category'     => 'modeles-outils',
			'external_url' => '',
			'menu_order'   => 4,
		),
		array(
			'slug'         => 'modele-compte-rendu-reunion',
			'title'        => 'Modèle de compte rendu de réunion',
			'excerpt'      => 'Trame simple pour documenter les décisions et actions d\'un collectif.',
			'icon'         => '🗂️',
			'category'     => 'modeles-outils',
			'external_url' => 'https://example.com/cr-reunion',
			'menu_order'   => 5,
		),
		array(
			'slug'         => 'checklist-diffusion-spectacle',
			'title'        => 'Checklist diffusion d\'un spectacle',
			'excerpt'      => 'Liste de contrôle avant, pendant et après la diffusion d\'une création.',
			'icon'         => '🗂️',
			'category'     => 'modeles-outils',
			'external_url' => 'https://example.com/checklist-diffusion',
			'menu_order'   => 6,
		),
		array(
			'slug'         => 'fiche-ess-cooperatives',
			'title'        => 'Fiche ESS : les coopératives culturelles',
			'excerpt'      => 'Principes, gouvernance et ressources pour monter une SCIC ou SCOP.',
			'icon'         => '⚖️',
			'category'     => 'juridique-ess',
			'external_url' => 'https://example.com/fiche-ess',
			'menu_order'   => 7,
		),
		array(
			'slug'         => 'fiche-contrat-cession-droits',
			'title'        => 'Fiche juridique : cession de droits d\'auteur',
			'excerpt'      => 'Comprendre les clauses essentielles avant de signer un contrat artistique.',
			'icon'         => '⚖️',
			'category'     => 'juridique-ess',
			'external_url' => 'https://example.com/cession-droits',
			'menu_order'   => 8,
		),
		array(
			'slug'         => 'appel-projets-drac',
			'title'        => 'Veille : appels à projets DRAC',
			'excerpt'      => 'Synthèse des dispositifs régionaux ouverts aux structures et artistes.',
			'icon'         => '📣',
			'category'     => 'appels-a-projets',
			'external_url' => 'https://example.com/appels-drac',
			'menu_order'   => 9,
		),
		array(
			'slug'         => 'appel-residence-creation',
			'title'        => 'Appel à projets : résidence de création',
			'excerpt'      => 'Opportunité de résidence sur le territoire, critères et calendrier.',
			'icon'         => '📣',
			'category'     => 'appels-a-projets',
			'external_url' => 'https://example.com/residence-creation',
			'menu_order'   => 10,
		),
		array(
			'slug'         => 'dispositif-financement-amorcage',
			'title'        => 'Dispositif de financement : amorçage de projet',
			'excerpt'      => 'Aide ponctuelle pour lancer une phase de recherche ou de structuration.',
			'icon'         => '💶',
			'category'     => 'financements',
			'external_url' => 'https://example.com/financement-amorcage',
			'menu_order'   => 11,
		),
		array(
			'slug'         => 'guide-subventions-publiques',
			'title'        => 'Guide des subventions publiques culturelles',
			'excerpt'      => 'Panorama des financements publics accessibles aux projets émergents.',
			'icon'         => '💶',
			'category'     => 'financements',
			'external_url' => 'https://example.com/subventions-publiques',
			'menu_order'   => 12,
		),
		array(
			'slug'         => 'retour-experience-coproduction',
			'title'        => 'Retour d\'expérience : coproduction locale',
			'excerpt'      => 'Ce qu\'on a appris en montant une coproduction avec trois structures du territoire.',
			'icon'         => '🧰',
			'category'     => 'retours-experience',
			'external_url' => 'https://example.com/rex-coproduction',
			'menu_order'   => 13,
		),
		array(
			'slug'         => 'retour-experience-mediation',
			'title'        => 'Retour d\'expérience : médiation en milieu scolaire',
			'excerpt'      => 'Modalités, budget, partenariats et écueils à éviter sur un dispositif de médiation.',
			'icon'         => '🧰',
			'category'     => 'retours-experience',
			'external_url' => 'https://example.com/rex-mediation',
			'menu_order'   => 14,
		),
		array(
			'slug'         => 'outil-planning-equipe',
			'title'        => 'Outil : planning d\'équipe partagé',
			'excerpt'      => 'Modèle de suivi des tâches et disponibilités pour un collectif de travail.',
			'icon'         => '🗂️',
			'category'     => 'modeles-outils',
			'external_url' => 'https://example.com/planning-equipe',
			'menu_order'   => 15,
		),
	);

	$count = 0;

	foreach ( $fixtures as $fixture ) {
		$existing = get_posts(
			array(
				'name'           => $fixture['slug'],
				'post_type'      => Resource::POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( ! empty( $existing ) ) {
			$post_id = (int) $existing[0];

			wp_update_post(
				array(
					'ID'           => $post_id,
					'post_title'   => $fixture['title'],
					'post_excerpt' => $fixture['excerpt'],
					'menu_order'   => $fixture['menu_order'],
				)
			);
		} else {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $fixture['title'],
					'post_name'    => $fixture['slug'],
					'post_type'    => Resource::POST_TYPE,
					'post_status'  => 'publish',
					'post_excerpt' => $fixture['excerpt'],
					'menu_order'   => $fixture['menu_order'],
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				continue;
			}
		}

		update_field( 'icon', $fixture['icon'], $post_id );
		update_field( 'external_url', $fixture['external_url'], $post_id );

		$category_id = cabane_seed_resource_category_id( $fixture['category'] );

		if ( $category_id > 0 ) {
			wp_set_object_terms( $post_id, array( $category_id ), ResourceCategory::TAXONOMY );
		}

		++$count;
	}

	return $count;
}

cabane_seed_remove_legacy_resources_page( $page_slug );
cabane_seed_resource_categories();

update_field(
	'archive_resources',
	array(
		'hero'     => array(
			'overline'  => 'Ressources & partage',
			'title'     => 'Un centre de ressources <span style="color:#2E8AD6">ouvert</span>',
			'intro'     => 'Outils, guides, modèles et ressources méthodologiques à disposition des artistes, collectifs et acteur·rices culturels. Une démarche de transmission et de mutualisation, en accès libre autant que possible.',
			'show_star' => 1,
		),
		'footnote' => 'Rubrique en construction — les ressources seront mises en ligne progressivement, au fil des projets.',
		'cta'      => array(
			'title'       => 'Une ressource à partager ?',
			'text'        => 'Ce centre de ressources se veut collectif et mutualisé. Vous avez un outil, un modèle, un retour d\'expérience utile à la communauté ? Partagez-le avec nous — notamment via notre serveur Discord.',
			'discord_url' => '#',
		),
	),
	'option'
);

$seeded_count = cabane_seed_resources();

flush_rewrite_rules();

echo esc_html(
	sprintf(
		'Resources archive seeded at %s — %d resources',
		cabane_seed_resources_archive_url(),
		$seeded_count
	)
) . "\n";
