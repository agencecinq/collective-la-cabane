<?php
/**
 * ACF Format Value
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF
 */

namespace CollectiveLaCabane\Plugins\ACF;

use CollectiveLaCabane\Models\SinglePost;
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
	 * Returns query args that exclude posts with a past event date.
	 *
	 * @param array<string, mixed> $args Optional Timber/WP_Query args.
	 * @return array<string, mixed>
	 */
	public static function upcoming_posts_query_args( array $args = array() ): array {
		$meta_query   = $args['meta_query'] ?? array();
		$meta_query   = is_array( $meta_query ) ? $meta_query : array();
		$meta_query[] = self::upcoming_event_date_clause();

		$args['meta_query'] = $meta_query;

		if ( empty( $args['orderby'] ) ) {
			$args['meta_key'] = PostFields::EVENT_DATE_META_KEY;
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
