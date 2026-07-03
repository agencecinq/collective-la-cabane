<?php
/**
 * Document post type
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Post
 */

namespace CollectiveLaCabane\Post;

use CollectiveLaCabane\Service;

/**
 * Registers the document custom post type.
 */
class Document implements Service {

	/**
	 * Post type slug.
	 */
	public const POST_TYPE = 'document';

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
	}

	/**
	 * Registers the document post type.
	 *
	 * @return void
	 */
	public function register_post_type(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'               => __( 'Documents', 'collective-la-cabane' ),
					'singular_name'      => __( 'Document', 'collective-la-cabane' ),
					'add_new'            => __( 'Add New', 'collective-la-cabane' ),
					'add_new_item'       => __( 'Add New Document', 'collective-la-cabane' ),
					'edit_item'          => __( 'Edit Document', 'collective-la-cabane' ),
					'new_item'           => __( 'New Document', 'collective-la-cabane' ),
					'view_item'          => __( 'View Document', 'collective-la-cabane' ),
					'search_items'       => __( 'Search Documents', 'collective-la-cabane' ),
					'not_found'          => __( 'No documents found.', 'collective-la-cabane' ),
					'not_found_in_trash' => __( 'No documents found in Trash.', 'collective-la-cabane' ),
					'all_items'          => __( 'All Documents', 'collective-la-cabane' ),
					'menu_name'          => __( 'Documents', 'collective-la-cabane' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'has_archive'         => false,
				'menu_icon'           => 'dashicons-media-document',
				'menu_position'       => 22,
				'show_in_rest'        => true,
				'supports'            => array( 'title', 'editor', 'page-attributes' ),
				'exclude_from_search' => true,
			)
		);
	}
}
