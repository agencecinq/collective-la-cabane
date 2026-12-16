<?php
/**
 * Resource category taxonomy
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Taxonomy
 */

namespace CollectiveLaCabane\Taxonomy;

use CollectiveLaCabane\Post\Resource;
use CollectiveLaCabane\Service;

/**
 * Registers the resource_category taxonomy.
 */
class ResourceCategory implements Service {

	/**
	 * Taxonomy slug.
	 */
	public const TAXONOMY = 'resource_category';

	/**
	 * Term meta key for the category icon (emoji).
	 */
	public const META_ICON = 'icon';

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'init', array( $this, 'register_taxonomy' ), 11 );
	}

	/**
	 * Registers the taxonomy.
	 *
	 * @return void
	 */
	public function register_taxonomy(): void {
		register_taxonomy(
			self::TAXONOMY,
			array( Resource::POST_TYPE ),
			array(
				'labels'            => array(
					'name'          => __( 'Resource categories', 'collective-la-cabane' ),
					'singular_name' => __( 'Resource category', 'collective-la-cabane' ),
					'search_items'  => __( 'Search categories', 'collective-la-cabane' ),
					'all_items'     => __( 'All categories', 'collective-la-cabane' ),
					'edit_item'     => __( 'Edit category', 'collective-la-cabane' ),
					'update_item'   => __( 'Update category', 'collective-la-cabane' ),
					'add_new_item'  => __( 'Add new category', 'collective-la-cabane' ),
					'new_item_name' => __( 'New category name', 'collective-la-cabane' ),
					'menu_name'     => __( 'Categories', 'collective-la-cabane' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'         => 'ressources/categorie',
					'with_front'   => false,
					'hierarchical' => false,
				),
			)
		);
	}
}
