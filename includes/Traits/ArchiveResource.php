<?php
/**
 * ArchiveResource trait
 *
 * Shared methods for resource archive pages.
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Traits
 */

namespace CollectiveLaCabane\Traits;

use CollectiveLaCabane\Post\Resource;
use CollectiveLaCabane\Taxonomy\ResourceCategory;
use CollectiveLaCabane\Template\ResourcesQuery;
use Timber\Timber;

/**
 * Provides archive data for resource hub and category pages.
 */
trait ArchiveResource {

	/**
	 * Returns archive settings from ACF options.
	 *
	 * @return array<string, mixed>
	 */
	public function archive(): array {
		$settings = get_field( 'archive_resources', 'option' );

		return is_array( $settings ) ? $settings : array();
	}

	/**
	 * Returns the resources archive URL.
	 *
	 * @return string
	 */
	public function resources_archive_url(): string {
		$url = get_post_type_archive_link( Resource::POST_TYPE );

		return is_string( $url ) && '' !== $url ? $url : home_url( '/ressources/' );
	}

	/**
	 * Returns all resource categories for the filter grid.
	 *
	 * @return array<int, \Timber\Term>|null
	 */
	public function categories() {
		return Timber::get_terms(
			array(
				'taxonomy'   => ResourceCategory::TAXONOMY,
				'hide_empty' => false,
				'orderby'    => 'term_id',
				'order'      => 'ASC',
			)
		);
	}

	/**
	 * Returns the active category filter on category archives.
	 *
	 * @return \Timber\Term|null
	 */
	public function active_category(): ?\Timber\Term {
		return null;
	}

	/**
	 * Whether the current view is the main resources hub.
	 *
	 * @return bool
	 */
	public function is_resources_hub(): bool {
		return null === $this->active_category();
	}

	/**
	 * Returns the current search query string.
	 *
	 * @return string
	 */
	public function search_query(): string {
		if ( ! isset( $_GET['s'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return '';
		}

		return sanitize_text_field( wp_unslash( $_GET['s'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}

	/**
	 * Returns the number of resources per page.
	 *
	 * @return int
	 */
	public function resources_per_page(): int {
		return ResourcesQuery::PER_PAGE;
	}

	/**
	 * Returns resources for the current archive context.
	 *
	 * @return \Timber\PostCollectionInterface|null
	 */
	public function resources() {
		$category = $this->active_category();
		$term_id  = $category instanceof \Timber\Term ? (int) $category->term_id : 0;

		return Timber::get_posts(
			ResourcesQuery::query_args( 0, ResourcesQuery::PER_PAGE, $this->search_query(), $term_id )
		);
	}
}
