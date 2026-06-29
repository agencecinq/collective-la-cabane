<?php
/**
 * ACF layout: LatestPosts
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * LatestPosts block layout.
 */
class LatestPosts {

	/**
	 * Returns the layout array for the LatestPosts block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_latest_posts',
			'name'       => 'latest_posts',
			'label'      => __( 'Latest Posts', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_latest_posts' ),
				array(
					'key'        => 'field_' . $key . '_latest_posts_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_latest_posts_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_latest_posts_content_overline',
							'label'        => __( 'Overline', 'collective-la-cabane' ),
							'name'         => 'overline',
							'aria-label'   => __( 'Overline', 'collective-la-cabane' ),
							'type'         => 'text',
							'placeholder'  => __( 'Enter the overline of the block', 'collective-la-cabane' ),
							'instructions' => __( 'Small label above the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'           => 'field_' . $key . '_latest_posts_content_title',
							'label'         => __( 'Title', 'collective-la-cabane' ),
							'name'          => 'title',
							'aria-label'    => __( 'Title', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Enter the title of the block', 'collective-la-cabane' ),
							'instructions'  => __( 'Section heading displayed above the posts list.', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'          => 'field_' . $key . '_latest_posts_content_category',
							'label'        => __( 'Category', 'collective-la-cabane' ),
							'name'         => 'category',
							'aria-label'   => __( 'Category', 'collective-la-cabane' ),
							'type'         => 'taxonomy',
							'taxonomy'     => 'category',
							'multiple'     => 1,
							'instructions' => __( 'Leave empty to show latest posts from all categories.', 'collective-la-cabane' ),
						),
					),
				),
			),
		);
	}
}
