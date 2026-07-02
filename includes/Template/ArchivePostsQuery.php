<?php
/**
 * Archive posts query helpers (sticky posts, load more).
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Template
 * @author CINQ <contact@agencecinq.com> (https://agencecinq.com)
 */

namespace CollectiveLaCabane\Template;

/**
 * Builds post archive queries aligned with WordPress sticky post behaviour.
 */
class ArchivePostsQuery {

	/**
	 * Returns published sticky post IDs, optionally filtered by category.
	 *
	 * @param int|null $category_id Category term ID.
	 * @return array<int, int>
	 */
	public static function sticky_post_ids( ?int $category_id = null ): array {
		$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );

		if ( array() === $sticky ) {
			return array();
		}

		$sticky = array_values(
			array_filter(
				$sticky,
				static function ( int $post_id ): bool {
					return 'publish' === get_post_status( $post_id );
				}
			)
		);

		if ( null === $category_id || $category_id <= 0 ) {
			return $sticky;
		}

		return array_values(
			array_filter(
				$sticky,
				static function ( int $post_id ) use ( $category_id ): bool {
					return in_category( $category_id, $post_id );
				}
			)
		);
	}

	/**
	 * Returns query args for archive listings and load-more requests.
	 *
	 * @param int      $offset          Query offset.
	 * @param int      $posts_per_page  Posts per page.
	 * @param int|null $category_id     Optional category filter.
	 * @return array<string, mixed>
	 */
	public static function query_args( int $offset, int $posts_per_page, ?int $category_id = null ): array {
		$args = array(
			'post_type'      => 'post',
			'posts_per_page' => $posts_per_page,
			'offset'         => $offset,
			'post_status'    => 'publish',
		);

		if ( null !== $category_id && $category_id > 0 ) {
			$args['cat']                 = $category_id;
			$args['ignore_sticky_posts'] = true;
		} elseif ( 0 === $offset ) {
			$args['ignore_sticky_posts'] = false;
		} else {
			$args['ignore_sticky_posts'] = true;
		}

		return $args;
	}

	/**
	 * Returns the total number of posts for an archive query.
	 *
	 * @param int|null $category_id Optional category filter.
	 * @return int
	 */
	public static function found_posts_count( ?int $category_id = null ): int {
		$args = self::query_args( 0, 1, $category_id );
		unset( $args['offset'], $args['posts_per_page'] );
		$args['posts_per_page'] = 1;
		$args['fields']         = 'ids';

		$query = new \WP_Query( $args );

		return (int) $query->found_posts;
	}
}
