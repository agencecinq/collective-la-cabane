<?php
/**
 * Project type taxonomy
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Taxonomy
 */

namespace CollectiveLaCabane\Taxonomy;

use CollectiveLaCabane\Post\Project;
use CollectiveLaCabane\Service;

/**
 * Registers the project_type taxonomy (carried / supported).
 */
class ProjectType implements Service {

	/**
	 * Taxonomy slug.
	 */
	public const TAXONOMY = 'project_type';

	/**
	 * Term slug for projects carried by the collective.
	 */
	public const CARRIED = 'carried';

	/**
	 * Term slug for supported projects.
	 */
	public const SUPPORTED = 'supported';

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'init', array( $this, 'register_taxonomy' ), 11 );
		add_action( 'init', array( $this, 'register_default_terms' ), 12 );
	}

	/**
	 * Registers the taxonomy.
	 *
	 * @return void
	 */
	public function register_taxonomy(): void {
		register_taxonomy(
			self::TAXONOMY,
			array( Project::POST_TYPE ),
			array(
				'labels'            => array(
					'name'          => __( 'Project types', 'collective-la-cabane' ),
					'singular_name' => __( 'Project type', 'collective-la-cabane' ),
					'search_items'  => __( 'Search project types', 'collective-la-cabane' ),
					'all_items'     => __( 'All project types', 'collective-la-cabane' ),
					'edit_item'     => __( 'Edit project type', 'collective-la-cabane' ),
					'update_item'   => __( 'Update project type', 'collective-la-cabane' ),
					'add_new_item'  => __( 'Add new project type', 'collective-la-cabane' ),
					'new_item_name' => __( 'New project type name', 'collective-la-cabane' ),
					'menu_name'     => __( 'Project types', 'collective-la-cabane' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug' => 'type-projet',
				),
			)
		);
	}

	/**
	 * Creates default terms when missing.
	 *
	 * @return void
	 */
	public function register_default_terms(): void {
		$terms = array(
			self::SUPPORTED => __( 'Projet accompagné', 'collective-la-cabane' ),
			self::CARRIED   => __( 'Projet porté', 'collective-la-cabane' ),
		);

		foreach ( $terms as $slug => $label ) {
			if ( ! term_exists( $slug, self::TAXONOMY ) ) {
				wp_insert_term( $label, self::TAXONOMY, array( 'slug' => $slug ) );
			}
		}
	}
}
