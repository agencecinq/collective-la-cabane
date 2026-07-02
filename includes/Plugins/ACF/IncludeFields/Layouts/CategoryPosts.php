<?php
/**
 * ACF layout: Category posts
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Posts from a category, with optional date badges for upcoming items.
 */
class CategoryPosts {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_category_posts',
			'name'       => 'category_posts',
			'label'      => __( 'Category posts', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_category_posts_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Highlights up to 3 posts from a category (e.g. Events). Pick posts manually or leave empty to show the next upcoming ones by event date.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_category_posts' ),
				array(
					'key'        => 'field_' . $key . '_category_posts_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_category_posts_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_category_posts_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading (e.g. "Upcoming").', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_category_posts_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Short paragraph below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 2,
						),
						array(
							'key'          => 'field_' . $key . '_category_posts_content_link',
							'label'        => __( 'Link', 'collective-la-cabane' ),
							'name'         => 'link',
							'aria-label'   => __( 'Link', 'collective-la-cabane' ),
							'type'         => 'link',
							'instructions' => __( 'Button linking to the category archive or news page.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'           => 'field_' . $key . '_category_posts_content_category',
							'label'         => __( 'Category', 'collective-la-cabane' ),
							'name'          => 'category',
							'aria-label'    => __( 'Category', 'collective-la-cabane' ),
							'type'          => 'taxonomy',
							'taxonomy'      => 'category',
							'field_type'    => 'select',
							'allow_null'    => 0,
							'return_format' => 'id',
							'instructions'  => __( 'Posts are pulled from this category.', 'collective-la-cabane' ),
						),
						array(
							'key'           => 'field_' . $key . '_category_posts_content_posts',
							'label'         => __( 'Posts', 'collective-la-cabane' ),
							'name'          => 'posts',
							'aria-label'    => __( 'Posts', 'collective-la-cabane' ),
							'type'          => 'relationship',
							'instructions'  => __( 'Pick up to 3 posts. Leave empty to display the next 3 upcoming posts from the category automatically.', 'collective-la-cabane' ),
							'post_type'     => array( 'post' ),
							'filters'       => array( 'search', 'taxonomy' ),
							'return_format' => 'id',
							'min'           => 0,
							'max'           => 3,
						),
					),
				),
			),
		);
	}
}
