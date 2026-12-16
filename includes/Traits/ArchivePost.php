<?php
/**
 * ArchivePost Trait
 *
 * Provides methods to retrieve featured and recent posts for archive pages.
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Traits
 */

namespace CollectiveLaCabane\Traits;

use CollectiveLaCabane\Template\ArchivePostsQuery;
use Timber\Timber;

/**
 * Trait ArchivePost
 *
 * This trait provides methods to retrieve featured and recent posts for archive pages.
 *
 * @package CollectiveLaCabane\Traits
 */
trait ArchivePost {
	/**
	 * Retrieves the list of categories for the archive filters.
	 *
	 * @return array<int, object>
	 */
	public function categories() {
		$terms = Timber::get_terms(
			array(
				'taxonomy'   => 'category',
				'hide_empty' => true,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		$order = array(
			'evenements',
			'appels',
			'projets',
			'reflexions',
		);

		usort(
			$terms,
			static function ( $left, $right ) use ( $order ): int {
				$left_slug  = $left->slug ?? '';
				$right_slug = $right->slug ?? '';
				$left_pos   = array_search( $left_slug, $order, true );
				$right_pos  = array_search( $right_slug, $order, true );

				if ( false === $left_pos && false === $right_pos ) {
					return strcmp( (string) ( $left->name ?? '' ), (string) ( $right->name ?? '' ) );
				}

				if ( false === $left_pos ) {
					return 1;
				}

				if ( false === $right_pos ) {
					return -1;
				}

				return $left_pos <=> $right_pos;
			}
		);

		return $terms;
	}

	/**
	 * Returns the active category filter on category archives.
	 *
	 * @return \Timber\Term|null
	 */
	public function active_category() {
		if ( ! is_category() ) {
			return null;
		}

		$queried = get_queried_object();

		if ( ! $queried instanceof \WP_Term || 'category' !== $queried->taxonomy ) {
			return null;
		}

		$term = Timber::get_term( $queried );

		return $term instanceof \Timber\Term ? $term : null;
	}

	/**
	 * Retrieves the category associated with the current archive.
	 *
	 * @return object|null
	 */
	public function category() {
		return $this->active_category();
	}


	/**
	 * Retrieves the hero for the home and category archive models.
	 *
	 * @return array Hero.
	 */
	public function hero() {
		return $this->archive()['hero'] ?? array();
	}

	/**
	 * Returns archive options for the posts hub.
	 *
	 * @return array<string, mixed>
	 */
	public function archive(): array {
		$archive = get_field( 'archive_posts', 'option' );

		return is_array( $archive ) ? $archive : array();
	}

	/**
	 * Returns newsletter band settings for the posts archive.
	 *
	 * @return array<string, mixed>
	 */
	public function newsletter(): array {
		return $this->archive()['newsletter'] ?? array();
	}

	/**
	 * Returns sticky post IDs for the current archive context.
	 *
	 * @return array<int, int>
	 */
	public function sticky_post_ids(): array {
		$category = $this->active_category();

		return ArchivePostsQuery::sticky_post_ids(
			$category instanceof \Timber\Term ? (int) $category->term_id : null
		);
	}

	/**
	 * Returns the sticky post highlighted as featured, if any.
	 *
	 * @return \Timber\Post|null
	 */
	public function featured_sticky_post() {
		$sticky_ids = $this->sticky_post_ids();

		if ( array() === $sticky_ids ) {
			return null;
		}

		$post = Timber::get_post( $sticky_ids[0] );

		return $post instanceof \Timber\Post ? $post : null;
	}
}
