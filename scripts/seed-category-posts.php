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

		$ids[] = (int) $post_id;
		echo esc_html( sprintf( 'Post seeded: #%d — %s', $post_id, $fixture['title'] ) ) . "\n";
	}

	return $ids;
}

if ( ! defined( 'CABANE_SKIP_CATEGORY_POSTS_SEED_OUTPUT' ) ) {
	$post_ids = cabane_seed_category_posts();

	echo esc_html( sprintf( 'Done. %d post(s) seeded.', count( $post_ids ) ) ) . "\n";
}
