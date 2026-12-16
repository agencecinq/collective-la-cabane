<?php
/**
 * Resources query helper
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Template
 */

namespace CollectiveLaCabane\Template;

use CollectiveLaCabane\Post\Resource;
use CollectiveLaCabane\Taxonomy\ResourceCategory;

/**
 * Builds WP_Query args for resource listings.
 */
class ResourcesQuery {

	/**
	 * Default posts per page for resource listings.
	 */
	public const PER_PAGE = 9;

	/**
	 * Returns query args for a resource listing.
	 *
	 * @param int    $offset               Query offset.
	 * @param int    $posts_per_page       Number of posts to fetch.
	 * @param string $search               Search term.
	 * @param int    $resource_category_id Resource category term ID.
	 * @return array<string, mixed>
	 */
	public static function query_args(
		int $offset = 0,
		int $posts_per_page = self::PER_PAGE,
		string $search = '',
		int $resource_category_id = 0
	): array {
		$args = array(
			'post_type'      => Resource::POST_TYPE,
			'posts_per_page' => max( 1, $posts_per_page ),
			'offset'         => max( 0, $offset ),
			'post_status'    => 'publish',
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		);

		if ( '' !== $search ) {
			$args['s'] = $search;
		}

		if ( $resource_category_id > 0 ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => ResourceCategory::TAXONOMY,
					'field'    => 'term_id',
					'terms'    => $resource_category_id,
				),
			);
		}

		return $args;
	}
}
