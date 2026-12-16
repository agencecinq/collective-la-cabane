<?php
/**
 * Resource post type
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Post
 */

namespace CollectiveLaCabane\Post;

use CollectiveLaCabane\Service;

/**
 * Registers the resource custom post type.
 */
class Resource implements Service {

	/**
	 * Post type slug.
	 */
	public const POST_TYPE = 'resource';

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
	}

	/**
	 * Registers the resource post type.
	 *
	 * @return void
	 */
	public function register_post_type(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'               => __( 'Resources', 'collective-la-cabane' ),
					'singular_name'      => __( 'Resource', 'collective-la-cabane' ),
					'add_new'            => __( 'Add New', 'collective-la-cabane' ),
					'add_new_item'       => __( 'Add New Resource', 'collective-la-cabane' ),
					'edit_item'          => __( 'Edit Resource', 'collective-la-cabane' ),
					'new_item'           => __( 'New Resource', 'collective-la-cabane' ),
					'view_item'          => __( 'View Resource', 'collective-la-cabane' ),
					'search_items'       => __( 'Search Resources', 'collective-la-cabane' ),
					'not_found'          => __( 'No resources found.', 'collective-la-cabane' ),
					'not_found_in_trash' => __( 'No resources found in Trash.', 'collective-la-cabane' ),
					'all_items'          => __( 'All Resources', 'collective-la-cabane' ),
					'menu_name'          => __( 'Resources', 'collective-la-cabane' ),
				),
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'has_archive'         => 'ressources',
				'rewrite'             => array(
					'slug'       => 'ressources',
					'with_front' => false,
				),
				'menu_icon'           => 'dashicons-book-alt',
				'menu_position'       => 23,
				'show_in_rest'        => true,
				'supports'            => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
				'exclude_from_search' => true,
			)
		);
	}
}
