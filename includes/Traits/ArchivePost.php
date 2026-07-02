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
		return Timber::get_terms(
			array(
				'taxonomy'   => 'category',
				'hide_empty' => true,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);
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
		return get_field( 'archive_posts', 'option' )['hero'] ?? null;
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
