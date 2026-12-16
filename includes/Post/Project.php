<?php
/**
 * Project post type
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Post
 */

namespace CollectiveLaCabane\Post;

use CollectiveLaCabane\Service;

/**
 * Registers the project custom post type.
 */
class Project implements Service {

	/**
	 * Post type slug.
	 */
	public const POST_TYPE = 'project';

	/**
	 * Projects per archive page and per "See more" batch.
	 */
	public const POSTS_PER_PAGE = 12;

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'pre_get_posts', array( $this, 'pre_get_posts' ) );
	}

	/**
	 * Registers the project post type.
	 *
	 * @return void
	 */
	public function register_post_type(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'               => __( 'Projects', 'collective-la-cabane' ),
					'singular_name'      => __( 'Project', 'collective-la-cabane' ),
					'add_new'            => __( 'Add New', 'collective-la-cabane' ),
					'add_new_item'       => __( 'Add New Project', 'collective-la-cabane' ),
					'edit_item'          => __( 'Edit Project', 'collective-la-cabane' ),
					'new_item'           => __( 'New Project', 'collective-la-cabane' ),
					'view_item'          => __( 'View Project', 'collective-la-cabane' ),
					'search_items'       => __( 'Search Projects', 'collective-la-cabane' ),
					'not_found'          => __( 'No projects found.', 'collective-la-cabane' ),
					'not_found_in_trash' => __( 'No projects found in Trash.', 'collective-la-cabane' ),
					'all_items'          => __( 'All Projects', 'collective-la-cabane' ),
					'menu_name'          => __( 'Projects', 'collective-la-cabane' ),
				),
				'public'              => true,
				'has_archive'         => true,
				'rewrite'             => array(
					'slug'       => 'projets',
					'with_front' => false,
				),
				'menu_icon'           => 'dashicons-art',
				'menu_position'       => 21,
				'show_in_rest'        => true,
				'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
				'exclude_from_search' => false,
			)
		);
	}

	/**
	 * Sets posts per page on project archives.
	 *
	 * @param \WP_Query $query The WordPress query instance.
	 * @return void
	 */
	public function pre_get_posts( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( self::POST_TYPE ) ) {
			return;
		}

		$query->set( 'posts_per_page', self::POSTS_PER_PAGE );
	}
}
