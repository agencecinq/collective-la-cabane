<?php
/**
 * Seed the posts archive settings, categories and demo posts.
 *
 * Usage: wp eval-file scripts/seed-posts-archive.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

require_once __DIR__ . '/seed-helpers.php';

/**
 * Returns or creates a category term ID.
 *
 * @param string $slug Category slug.
 * @param string $name Category label.
 * @return int
 */
function cabane_seed_post_category_id( string $slug, string $name ): int {
	$term = get_term_by( 'slug', $slug, 'category' );

	if ( $term instanceof WP_Term ) {
		return (int) $term->term_id;
	}

	$result = wp_insert_term(
		$name,
		'category',
		array(
			'slug' => $slug,
		)
	);

	if ( is_wp_error( $result ) ) {
		echo esc_html( sprintf( 'Failed to create category %s: %s', $slug, $result->get_error_message() ) ) . "\n";
		return 0;
	}

	return (int) $result['term_id'];
}

/**
 * Seeds archive filter categories.
 *
 * @return array<string, int>
 */
function cabane_seed_post_archive_categories(): array {
	$categories = array(
		'evenements' => 'Événements',
		'appels'     => 'Appels',
		'projets'    => 'Projets',
		'reflexions' => 'Réflexions',
	);

	$ids = array();

	foreach ( $categories as $slug => $name ) {
		$ids[ $slug ] = cabane_seed_post_category_id( $slug, $name );
	}

	return $ids;
}

/**
 * Creates or updates a demo post and returns its ID.
 *
 * @param array<string, mixed> $fixture   Post fixture.
 * @param array<string, int>   $categories Category slug => term ID map.
 * @return int
 */
function cabane_seed_archive_post( array $fixture, array $categories ): int {
	$slug         = (string) $fixture['slug'];
	$category_ids = array();

	foreach ( (array) ( $fixture['categories'] ?? array() ) as $category_slug ) {
		if ( ! empty( $categories[ $category_slug ] ) ) {
			$category_ids[] = (int) $categories[ $category_slug ];
		}
	}

	$existing = get_page_by_path( $slug, OBJECT, 'post' );
	$postarr  = array(
		'post_title'   => (string) $fixture['title'],
		'post_name'    => $slug,
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_content' => (string) ( $fixture['content'] ?? '' ),
		'post_excerpt' => (string) ( $fixture['subtitle'] ?? '' ),
	);

	if ( $existing instanceof WP_Post ) {
		$postarr['ID'] = (int) $existing->ID;
		$post_id       = wp_update_post( $postarr, true );
	} else {
		$post_id = wp_insert_post( $postarr, true );
	}

	if ( is_wp_error( $post_id ) ) {
		echo esc_html( sprintf( 'Failed to seed post %s: %s', $slug, $post_id->get_error_message() ) ) . "\n";
		return 0;
	}

	$post_id = (int) $post_id;

	if ( array() !== $category_ids ) {
		wp_set_post_categories( $post_id, $category_ids, false );
	}

	if ( ! empty( $fixture['subtitle'] ) || ! empty( $fixture['event_date'] ) ) {
		$general = array();

		if ( ! empty( $fixture['subtitle'] ) ) {
			$general['subtitle'] = (string) $fixture['subtitle'];
		}

		if ( ! empty( $fixture['event_date'] ) ) {
			$general['event_date'] = (string) $fixture['event_date'];
		}

		update_field( 'general', $general, $post_id );
	}

	if ( ! empty( $fixture['sticky'] ) && 'future' === get_post_status( $post_id ) ) {
		wp_update_post(
			array(
				'ID'            => $post_id,
				'post_status'   => 'publish',
				'edit_date'     => true,
				'post_date'     => current_time( 'mysql' ),
				'post_date_gmt' => current_time( 'mysql', 1 ),
			)
		);
	}

	$picsum_seed = (string) ( $fixture['picsum_seed'] ?? $slug );
	cabane_seed_post_picsum_thumbnail( $post_id, $picsum_seed );

	echo esc_html( sprintf( 'Post seeded: #%d — %s', $post_id, $fixture['title'] ) ) . "\n";

	return $post_id;
}

/**
 * Returns demo posts aligned with Actualites.dc.html.
 *
 * @return array<int, array<string, mixed>>
 */
function cabane_seed_archive_post_fixtures(): array {
	return array(
		array(
			'slug'        => 'lancement-collective-la-cabane',
			'title'       => 'Lancement de Collective La Cabane',
			'subtitle'    => 'On vous raconte la naissance du collectif, nos premiers chantiers et comment prendre part à l\'aventure dès maintenant.',
			'categories'  => array( 'evenements' ),
			'event_date'  => '20260901',
			'sticky'      => true,
			'picsum_seed' => 'cabane-lancement',
			'content'     => '<p>On vous raconte la naissance du collectif, nos premiers chantiers et comment prendre part à l\'aventure dès maintenant.</p><p>Collective La Cabane est un espace ressource culturel, coopératif et expérimental, ancré à Marseille et sur son territoire.</p><p>Ce premier article pose le cadre : qui nous sommes, ce que nous faisons, et comment nous rejoindre pour construire ensemble des outils, des rencontres et des réflexions utiles au secteur culturel.</p>',
		),
		array(
			'slug'        => 'rejoignez-un-groupe-de-travail',
			'title'       => 'Rejoignez un groupe de travail',
			'subtitle'    => 'On cherche des contributeur·rices pour les chantiers ressources.',
			'categories'  => array( 'appels' ),
			'picsum_seed' => 'cabane-appel',
			'content'     => '<p>On cherche des contributeur·rices pour les chantiers ressources.</p><p>Si vous avez envie de partager vos pratiques, vos outils ou vos questionnements, écrivez-nous.</p>',
		),
		array(
			'slug'        => 'faire-avec-notre-approche',
			'title'       => '« Faire avec » : notre approche',
			'subtitle'    => 'Pourquoi l\'accompagnement vers l\'autonomie change tout.',
			'categories'  => array( 'reflexions' ),
			'picsum_seed' => 'cabane-reflexion',
			'content'     => '<p>Pourquoi l\'accompagnement vers l\'autonomie change tout.</p><p>Notre posture vise à renforcer les capacités des structures plutôt qu\'à produire à leur place.</p>',
		),
		array(
			'slug'        => 'un-nouveau-projet-accompagne',
			'title'       => 'Un nouveau projet accompagné',
			'subtitle'    => 'Retour sur un accompagnement mené avec un collectif local.',
			'categories'  => array( 'projets' ),
			'picsum_seed' => 'cabane-projet',
			'content'     => '<p>Retour sur un accompagnement mené avec un collectif local.</p><p>Un exemple concret de ce que peut donner une démarche d\'accompagnement sur plusieurs mois.</p>',
		),
		array(
			'slug'        => 'soiree-de-rentree-du-collectif',
			'title'       => 'Soirée de rentrée du collectif',
			'subtitle'    => 'Un moment convivial pour faire connaissance et présenter les chantiers à venir.',
			'categories'  => array( 'evenements' ),
			'picsum_seed' => 'cabane-rentree',
			'content'     => '<p>Un moment convivial pour faire connaissance et présenter les chantiers à venir.</p>',
		),
		array(
			'slug'        => 'appel-a-candidatures-residence-locale',
			'title'       => 'Appel à candidatures — résidence locale',
			'subtitle'    => 'Une résidence pour expérimenter des formats de médiation en territoire.',
			'categories'  => array( 'appels' ),
			'picsum_seed' => 'cabane-residence',
			'content'     => '<p>Une résidence pour expérimenter des formats de médiation en territoire.</p>',
		),
		array(
			'slug'        => 'carnet-de-bord-transmettre-un-outil',
			'title'       => 'Carnet de bord : transmettre un outil',
			'subtitle'    => 'Comment documenter une méthode pour qu\'elle soit réutilisable par d\'autres collectifs.',
			'categories'  => array( 'reflexions' ),
			'picsum_seed' => 'cabane-carnet',
			'content'     => '<p>Comment documenter une méthode pour qu\'elle soit réutilisable par d\'autres collectifs.</p>',
		),
		array(
			'slug'        => 'accompagnement-compagnie-emergente',
			'title'       => 'Accompagnement d\'une compagnie émergente',
			'subtitle'    => 'Structurer un projet artistique tout en gardant de la souplesse opérationnelle.',
			'categories'  => array( 'projets' ),
			'picsum_seed' => 'cabane-compagnie',
			'content'     => '<p>Structurer un projet artistique tout en gardant de la souplesse opérationnelle.</p>',
		),
		array(
			'slug'        => 'journee-portes-ouvertes-la-cabane',
			'title'       => 'Journée portes ouvertes à La Cabane',
			'subtitle'    => 'Visite des espaces, rencontres et ateliers découverte ouverts à tou·tes.',
			'categories'  => array( 'evenements' ),
			'picsum_seed' => 'cabane-portes-ouvertes',
			'content'     => '<p>Visite des espaces, rencontres et ateliers découverte ouverts à tou·tes.</p>',
		),
		array(
			'slug'        => 'recherche-volontaires-accueil',
			'title'       => 'On recherche des volontaires pour l\'accueil',
			'subtitle'    => 'Rejoignez l\'équipe ponctuelle qui accueille le public lors des événements.',
			'categories'  => array( 'appels' ),
			'picsum_seed' => 'cabane-volontaires',
			'content'     => '<p>Rejoignez l\'équipe ponctuelle qui accueille le public lors des événements.</p>',
		),
		array(
			'slug'        => 'reussir-son-premier-dossier-de-subvention',
			'title'       => 'Réussir son premier dossier de subvention',
			'subtitle'    => 'Quelques repères pour cadrer un dossier lisible, même sans expérience.',
			'categories'  => array( 'reflexions' ),
			'picsum_seed' => 'cabane-subvention',
			'content'     => '<p>Quelques repères pour cadrer un dossier lisible, même sans expérience.</p>',
		),
		array(
			'slug'        => 'portrait-structure-en-structuration',
			'title'       => 'Portrait : une structure en structuration',
			'subtitle'    => 'Retour sur six mois d\'accompagnement administratif et collectif.',
			'categories'  => array( 'projets' ),
			'picsum_seed' => 'cabane-portrait',
			'content'     => '<p>Retour sur six mois d\'accompagnement administratif et collectif.</p>',
		),
		array(
			'slug'        => 'table-ronde-culture-et-territoire',
			'title'       => 'Table ronde — culture et territoire',
			'subtitle'    => 'Échanges entre acteur·rices locales autour des liens culture / territoire.',
			'categories'  => array( 'evenements' ),
			'picsum_seed' => 'cabane-table-ronde',
			'content'     => '<p>Échanges entre acteur·rices locales autour des liens culture / territoire.</p>',
		),
		array(
			'slug'        => 'benevolat-rejoindre-equipe-animation',
			'title'       => 'Bénévolat : rejoindre l\'équipe d\'animation',
			'subtitle'    => 'On cherche des personnes pour co-animer des ateliers et des permanences.',
			'categories'  => array( 'appels' ),
			'picsum_seed' => 'cabane-benevolat',
			'content'     => '<p>On cherche des personnes pour co-animer des ateliers et des permanences.</p>',
		),
		array(
			'slug'        => 'open-source-au-service-des-associations',
			'title'       => 'L\'open source au service des associations',
			'subtitle'    => 'Pourquoi partager des outils numériques peut renforcer l\'autonomie des structures.',
			'categories'  => array( 'reflexions' ),
			'picsum_seed' => 'cabane-open-source',
			'content'     => '<p>Pourquoi partager des outils numériques peut renforcer l\'autonomie des structures.</p>',
		),
		array(
			'slug'        => 'bilan-chantier-mediation-culturelle',
			'title'       => 'Bilan d\'un chantier de médiation culturelle',
			'subtitle'    => 'Ce qu\'on retient d\'une série d\'ateliers menés avec des structures locales.',
			'categories'  => array( 'projets' ),
			'picsum_seed' => 'cabane-mediation',
			'content'     => '<p>Ce qu\'on retient d\'une série d\'ateliers menés avec des structures locales.</p>',
		),
		array(
			'slug'        => 'matinee-rencontres-ressources-partagees',
			'title'       => 'Matinée « Ressources partagées »',
			'subtitle'    => 'Découvrir les outils mis à disposition et comment les réutiliser.',
			'categories'  => array( 'evenements' ),
			'picsum_seed' => 'cabane-matinee',
			'content'     => '<p>Découvrir les outils mis à disposition et comment les réutiliser.</p>',
		),
		array(
			'slug'        => 'appel-temoignages-pratiques-locales',
			'title'       => 'Appel à témoignages de pratiques locales',
			'subtitle'    => 'Vous avez une expérience à partager ? On collecte des récits pour la bibliothèque.',
			'categories'  => array( 'appels' ),
			'picsum_seed' => 'cabane-temoignages',
			'content'     => '<p>Vous avez une expérience à partager ? On collecte des récits pour la bibliothèque.</p>',
		),
		array(
			'slug'        => 'prendre-soin-des-equipes-en-projet',
			'title'       => 'Prendre soin des équipes en projet',
			'subtitle'    => 'Quelques pistes pour éviter l\'épuisement quand on porte un collectif.',
			'categories'  => array( 'reflexions' ),
			'picsum_seed' => 'cabane-equipes',
			'content'     => '<p>Quelques pistes pour éviter l\'épuisement quand on porte un collectif.</p>',
		),
	);
}

/**
 * Seeds archive options in ACF.
 *
 * @return void
 */
function cabane_seed_archive_posts_options(): void {
	update_field(
		'archive_posts',
		array(
			'hero'       => array(
				'overline'  => 'Actualités',
				'title'     => 'Ce qui se passe <span class="text-sky">à La Cabane</span>',
				'intro'     => 'Événements, rencontres, appels, projets et textes de réflexion — suivez la vie du collectif.',
				'show_star' => 1,
			),
			'newsletter' => array(
				'title'        => 'Recevez nos actualités',
				'text'         => 'Une lettre occasionnelle pour suivre la vie du collectif. Pas de spam, promis.',
				'button_label' => 'S\'abonner',
				'form_url'     => '',
			),
		),
		'option'
	);
}

/**
 * Ensures the Actualités page is set as the posts page when available.
 *
 * @return void
 */
function cabane_seed_configure_posts_page(): void {
	$page = get_page_by_path( 'actualites' );

	if ( ! $page instanceof WP_Post ) {
		return;
	}

	update_option( 'page_for_posts', (int) $page->ID );
	echo esc_html( sprintf( 'Posts page set to #%d (actualites)', (int) $page->ID ) ) . "\n";
}

$categories = cabane_seed_post_archive_categories();
$sticky_ids = array();

foreach ( cabane_seed_archive_post_fixtures() as $fixture ) {
	$seeded_post_id = cabane_seed_archive_post( $fixture, $categories );

	if ( $seeded_post_id > 0 && ! empty( $fixture['sticky'] ) ) {
		$sticky_ids[] = $seeded_post_id;
	}
}

if ( array() !== $sticky_ids ) {
	update_option( 'sticky_posts', $sticky_ids );
	echo esc_html( sprintf( 'Sticky posts set: %s', implode( ', ', array_map( 'strval', $sticky_ids ) ) ) ) . "\n";
}

cabane_seed_archive_posts_options();
cabane_seed_configure_posts_page();

echo "Posts archive seeded.\n";
