<?php
/**
 * Seed fixture posts for the Events category (home agenda block).
 *
 * Usage: wp eval-file scripts/seed-category-posts.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

require_once __DIR__ . '/seed-helpers.php';

/**
 * Returns or creates the Events category term ID.
 *
 * @return int
 */
function cabane_events_category_id(): int {
	$term = get_term_by( 'slug', 'evenements', 'category' );

	if ( $term instanceof WP_Term ) {
		return (int) $term->term_id;
	}

	$result = wp_insert_term(
		'Événements',
		'category',
		array(
			'slug' => 'evenements',
		)
	);

	if ( is_wp_error( $result ) ) {
		echo esc_html( sprintf( 'Failed to create category: %s', $result->get_error_message() ) ) . "\n";
		return 0;
	}

	return (int) $result['term_id'];
}

/**
 * Returns the fixture posts definition.
 *
 * @return array<int, array<string, string>>
 */
function cabane_category_post_fixtures(): array {
	return array(
		array(
			'slug'       => 'atelier-structurer-son-association',
			'title'      => 'Atelier — Structurer son association',
			'event_date' => '20260912',
			'color'      => 'text-teal',
			'subtitle'   => 'Statuts, gouvernance et premières démarches. Marseille · sur inscription.',
		),
		array(
			'slug'       => 'permanence-accompagnement',
			'title'      => 'Permanence d\'accompagnement',
			'event_date' => '20260926',
			'color'      => 'text-sky',
			'subtitle'   => 'Un temps d\'écoute pour parler de votre projet. Gratuit · ouvert à tou·tes.',
		),
		array(
			'slug'       => 'rencontre-du-collectif',
			'title'      => 'Rencontre du collectif',
			'event_date' => '20261010',
			'color'      => 'text-gold',
			'subtitle'   => 'Groupes de travail, ressources partagées et moment convivial.',
		),
		array(
			'slug'       => 'atelier-budget-association',
			'title'      => 'Atelier — Monter un budget d\'association',
			'event_date' => '20261024',
			'color'      => 'text-teal',
			'subtitle'   => 'Lire un budget, anticiper les charges et préparer un prévisionnel simple.',
		),
		array(
			'slug'       => 'permanence-questions-juridiques',
			'title'      => 'Permanence questions juridiques',
			'event_date' => '20261107',
			'color'      => 'text-sky',
			'subtitle'   => 'Un temps d\'échange sur les statuts, contrats et responsabilités.',
		),
		array(
			'slug'       => 'apero-decouverte-la-cabane',
			'title'      => 'Apéro découverte de La Cabane',
			'event_date' => '20261114',
			'color'      => 'text-gold',
			'subtitle'   => 'Venez découvrir le collectif, ses ressources et ses façons de travailler.',
		),
		array(
			'slug'       => 'formation-communication-association',
			'title'      => 'Formation — Communiquer pour son association',
			'event_date' => '20261121',
			'color'      => 'text-teal',
			'subtitle'   => 'Affiche, newsletter, réseaux : les bases pour faire connaître son projet.',
		),
		array(
			'slug'       => 'matinee-ressources-numeriques',
			'title'      => 'Matinée ressources numériques',
			'event_date' => '20261128',
			'color'      => 'text-sky',
			'subtitle'   => 'Outils libres, documentation et bonnes pratiques pour les petites structures.',
		),
		array(
			'slug'       => 'rencontre-groupes-de-travail',
			'title'      => 'Rencontre des groupes de travail',
			'event_date' => '20261205',
			'color'      => 'text-gold',
			'subtitle'   => 'Point d\'étape collectif sur les chantiers en cours au sein du collectif.',
		),
		array(
			'slug'       => 'atelier-financement-projet-culturel',
			'title'      => 'Atelier — Financer un projet culturel',
			'event_date' => '20261212',
			'color'      => 'text-teal',
			'subtitle'   => 'Panorama des dispositifs et méthode pour cadrer un dossier de demande.',
		),
		array(
			'slug'       => 'permanence-accompagnement-fin-d-annee',
			'title'      => 'Permanence d\'accompagnement de fin d\'année',
			'event_date' => '20261219',
			'color'      => 'text-sky',
			'subtitle'   => 'Un créneau pour faire le point sur votre projet avant la trêve.',
		),
		array(
			'slug'       => 'balade-rencontre-territoire',
			'title'      => 'Balade-rencontre sur le territoire',
			'event_date' => '20270109',
			'color'      => 'text-gold',
			'subtitle'   => 'Sortie conviviale pour rencontrer des structures et des habitant·es.',
		),
		array(
			'slug'       => 'atelier-gouvernance-collective',
			'title'      => 'Atelier — Gouvernance collective',
			'event_date' => '20270116',
			'color'      => 'text-teal',
			'subtitle'   => 'Décider ensemble, répartir les rôles et tenir dans la durée.',
		),
		array(
			'slug'       => 'soiree-retours-d-experience',
			'title'      => 'Soirée retours d\'expérience',
			'event_date' => '20270123',
			'color'      => 'text-sky',
			'subtitle'   => 'Des structures locales partagent ce qui a marché, et ce qui a bloqué.',
		),
		array(
			'slug'       => 'rencontre-ouverte-nouveaux-arrivants',
			'title'      => 'Rencontre ouverte aux nouveaux arrivants',
			'event_date' => '20270130',
			'color'      => 'text-gold',
			'subtitle'   => 'Découvrir La Cabane, poser ses questions et trouver comment contribuer.',
		),
	);
}

/**
 * Creates or updates fixture posts and returns their IDs.
 *
 * @return array<int, int>
 */
function cabane_seed_category_posts(): array {
	$category_id = cabane_events_category_id();
	$ids         = array();

	if ( ! $category_id ) {
		return $ids;
	}

	foreach ( cabane_category_post_fixtures() as $fixture ) {
		$existing = get_page_by_path( $fixture['slug'], OBJECT, 'post' );
		$post_id  = $existing instanceof WP_Post ? (int) $existing->ID : 0;

		if ( ! $post_id ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_title'   => $fixture['title'],
					'post_name'    => $fixture['slug'],
					'post_content' => '<p>' . esc_html( $fixture['subtitle'] ) . '</p>',
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				echo esc_html( sprintf( 'Failed to create post "%s": %s', $fixture['title'], $post_id->get_error_message() ) ) . "\n";
				continue;
			}
		} else {
			wp_update_post(
				array(
					'ID'         => $post_id,
					'post_title' => $fixture['title'],
				)
			);
		}

		wp_set_post_categories( $post_id, array( $category_id ) );

		update_field(
			'field_post_general',
			array(
				'subtitle'   => $fixture['subtitle'],
				'event_date' => $fixture['event_date'],
				'color'      => $fixture['color'],
				'learn_more' => array(
					'title' => '',
					'text'  => '',
				),
			),
			$post_id
		);

		cabane_seed_post_picsum_thumbnail( (int) $post_id, 'cabane-' . $fixture['slug'], 1200, 750 );

		$ids[] = (int) $post_id;
		echo esc_html( sprintf( 'Post seeded: #%d — %s', $post_id, $fixture['title'] ) ) . "\n";
	}

	return $ids;
}

if ( ! defined( 'CABANE_SKIP_CATEGORY_POSTS_SEED_OUTPUT' ) ) {
	$post_ids = cabane_seed_category_posts();

	echo esc_html( sprintf( 'Done. %d post(s) seeded.', count( $post_ids ) ) ) . "\n";
}
