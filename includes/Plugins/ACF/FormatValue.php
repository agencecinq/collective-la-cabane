<?php
/**
 * ACF Format Value
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF
 */

namespace CollectiveLaCabane\Plugins\ACF;

use CollectiveLaCabane\Models\{ SinglePost, SingleProject };
use CollectiveLaCabane\Post\Project;
use CollectiveLaCabane\Taxonomy\ProjectType;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\PostFields;
use CollectiveLaCabane\Service;
use Timber\PostCollectionInterface;
use Timber\Timber;

/**
 * FormatValue
 */
class FormatValue implements Service {

	/**
	 * Runs the service: registers the ACF format_value filter.
	 *
	 * @return void
	 */
	public function run(): void {
		add_filter( 'acf/format_value/name=blocks', array( $this, 'format_value_blocks' ), 10, 3 );
	}

	/**
	 * Formats the blocks value
	 *
	 * @param array<int, array<string, mixed>> $value   The flexible content value (array of layouts).
	 * @param int|string                       $post_id The post ID (or 'option' for options).
	 * @param array<string, mixed>             $field   The ACF field array.
	 * @return array<int, array<string, mixed>>
	 */
	public function format_value_blocks( $value, $post_id, $field ) {
		if ( ! is_array( $value ) ) {
			return $value;
		}

		foreach ( $value as &$layout ) {
			if ( empty( $layout['acf_fc_layout'] ) ) {
				continue;
			}

			$layout['id'] = 'block-' . str_replace( '_', '-', $layout['acf_fc_layout'] ) . '-' . uniqid();

			if ( 'category_posts' === $layout['acf_fc_layout'] ) {
				$layout['posts'] = $this->get_block_category_posts( $layout['content'] ?? array() );
			}

			if ( 'project_cards' === $layout['acf_fc_layout'] ) {
				$layout['projects'] = $this->get_block_projects( $layout['content'] ?? array() );
			}
		}

		return $value;
	}

	/**
	 * Resolves posts for the category_posts block layout.
	 *
	 * @param array<string, mixed> $content Block content group.
	 * @return PostCollectionInterface|array<int, SinglePost>
	 */
	private function get_block_category_posts( array $content ) {
		$selected_ids = $content['posts'] ?? array();
		$category_id  = isset( $content['category'] ) ? (int) $content['category'] : 0;

		if ( is_array( $selected_ids ) && ! empty( $selected_ids ) ) {
			return Timber::get_posts(
				self::upcoming_posts_query_args(
					array(
						'post_type'      => 'post',
						'post__in'       => array_map( 'intval', $selected_ids ),
						'orderby'        => 'post__in',
						'posts_per_page' => 3,
					)
				)
			);
		}

		$args = array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
		);

		if ( $category_id > 0 ) {
			$args['cat'] = $category_id;
		}

		return Timber::get_posts( self::upcoming_posts_query_args( $args ) );
	}

	/**
	 * Resolves projects for the project_cards block layout.
	 *
	 * @param array<string, mixed> $content Block content group.
	 * @return PostCollectionInterface|array<int, SingleProject>
	 */
	private function get_block_projects( array $content ) {
		$selected_ids = $content['projects'] ?? array();
		$type_id      = isset( $content['project_type'] ) ? (int) $content['project_type'] : 0;
		$limit        = isset( $content['limit'] ) ? (int) $content['limit'] : 3;

		$limit = max( 1, min( 12, $limit ) );

		if ( is_array( $selected_ids ) && ! empty( $selected_ids ) ) {
			$selected_ids = array_map( 'intval', $selected_ids );

			return Timber::get_posts(
				array(
					'post_type'      => Project::POST_TYPE,
					'post__in'       => $selected_ids,
					'orderby'        => 'post__in',
					'posts_per_page' => count( $selected_ids ),
				)
			);
		}

		$args = array(
			'post_type'      => Project::POST_TYPE,
			'posts_per_page' => $limit,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);

		if ( $type_id > 0 ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => ProjectType::TAXONOMY,
					'field'    => 'term_id',
					'terms'    => $type_id,
				),
			);
		}

		return Timber::get_posts( $args );
	}

	/**
	 * Returns query args that exclude posts with a past event date.
	 *
	 * @param array<string, mixed> $args Optional Timber/WP_Query args.
	 * @return array<string, mixed>
	 */
	public static function upcoming_posts_query_args( array $args = array() ): array {
		$meta_query   = $args['meta_query'] ?? array();
		$meta_query   = is_array( $meta_query ) ? $meta_query : array();
		$meta_query[] = self::upcoming_event_date_clause();

		$args['meta_query'] = $meta_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Upcoming events filter on the event date.

		if ( empty( $args['orderby'] ) ) {
			$args['meta_key'] = PostFields::EVENT_DATE_META_KEY; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Sort by event date.
			$args['orderby']  = 'meta_value';
			$args['order']    = $args['order'] ?? 'ASC';
		}

		return $args;
	}

	/**
	 * Returns the meta_query clause for upcoming event dates.
	 *
	 * @return array<string, mixed>
	 */
	public static function upcoming_event_date_clause(): array {
		return array(
			'key'     => PostFields::EVENT_DATE_META_KEY,
			'value'   => wp_date( 'Ymd' ),
			'compare' => '>=',
			'type'    => 'NUMERIC',
		);
	}
}
