<?php
/**
 * Seed fixture projects for the project_cards block.
 *
 * Usage: wp eval-file scripts/seed-projects.php
 *
 * @package CollectiveLaCabane
 */

use CollectiveLaCabane\Post\Project;
use CollectiveLaCabane\Taxonomy\ProjectType;

/**
 * Returns the fixture projects definition.
 *
 * @return array<int, array<string, string>>
 */
function cabane_project_fixtures(): array {
	return array(
		array(
			'slug'  => 'projet-exemple-accompagne',
			'title' => 'Titre du projet',
			'type'  => ProjectType::SUPPORTED,
		),
		array(
			'slug'  => 'projet-exemple-porte',
			'title' => 'Titre du projet',
			'type'  => ProjectType::CARRIED,
		),
		array(
			'slug'  => 'projet-exemple-accompagne-2',
			'title' => 'Titre du projet',
			'type'  => ProjectType::SUPPORTED,
		),
	);
}

/**
 * Creates or updates fixture projects and returns their IDs.
 *
 * @return array<int, int>
 */
function cabane_seed_projects(): array {
	$project_ids = array();

	foreach ( cabane_project_fixtures() as $fixture ) {
		$existing = get_page_by_path( $fixture['slug'], OBJECT, Project::POST_TYPE );

		if ( $existing instanceof WP_Post ) {
			$post_id = (int) $existing->ID;

			wp_update_post(
				array(
					'ID'         => $post_id,
					'post_title' => $fixture['title'],
				)
			);
		} else {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $fixture['title'],
					'post_name'    => $fixture['slug'],
					'post_type'    => Project::POST_TYPE,
					'post_status'  => 'publish',
					'post_content' => '',
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				echo esc_html( sprintf( 'Failed to create project: %s', $post_id->get_error_message() ) ) . "\n";
				continue;
			}

			$post_id = (int) $post_id;
		}

		wp_set_object_terms( $post_id, $fixture['type'], ProjectType::TAXONOMY );
		$project_ids[] = $post_id;
	}

	return $project_ids;
}

$project_ids = cabane_seed_projects();

echo esc_html( sprintf( 'Seeded %d projects (IDs: %s)', count( $project_ids ), implode( ', ', $project_ids ) ) ) . "\n";
