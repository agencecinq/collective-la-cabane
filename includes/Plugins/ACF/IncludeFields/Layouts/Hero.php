<?php
/**
 * ACF layout: Hero
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Hero block layout.
 */
class Hero {

	/**
	 * Returns the layout array for the Hero block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_hero',
			'name'       => 'hero',
			'label'      => __( 'Hero', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_hero' ),
				...AcfFieldHelpers::media( $key . '_hero' ),
				array(
					'key'        => 'field_' . $key . '_hero_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_hero_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_hero_content_title',
							'label'         => __( 'Title', 'collective-la-cabane' ),
							'name'          => 'title',
							'aria-label'    => __( 'Title', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Enter the title of the block', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'        => 'field_' . $key . '_hero_content_heading',
							'label'      => __( 'Heading', 'collective-la-cabane' ),
							'name'       => 'heading',
							'aria-label' => __( 'Heading', 'collective-la-cabane' ),
							'type'       => 'clone',
							'clone'      => array( 'field_clones_heading' ),
							'display'    => 'seamless',
							'layout'     => 'block',
						),
						array(
							'key'           => 'field_' . $key . '_hero_content_link',
							'label'         => __( 'Link', 'collective-la-cabane' ),
							'name'          => 'link',
							'aria-label'    => __( 'Link', 'collective-la-cabane' ),
							'type'          => 'link',
							'placeholder'   => __( 'Enter the URL of the link', 'collective-la-cabane' ),
							'default_value' => '',
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_hero_footer_tab',
					'label'      => __( 'Footer', 'collective-la-cabane' ),
					'aria-label' => __( 'Footer', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_hero_footer',
					'label'      => __( 'Footer', 'collective-la-cabane' ),
					'name'       => 'footer',
					'aria-label' => __( 'Footer', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_hero_footer_items',
							'label'        => __( 'Items', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Items', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Add up to 3 items. Leave empty to hide the footer.', 'collective-la-cabane' ),
							'layout'       => 'block',
							'max'          => 3,
							'button_label' => __( 'Add Item', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'     => 'field_' . $key . '_hero_footer_items_image',
									'label'   => __( 'Image', 'collective-la-cabane' ),
									'name'    => 'image',
									'aria-label' => __( 'Image', 'collective-la-cabane' ),
									'type'    => 'image',
									'instructions' => '<em>' . __( 'Optional', 'collective-la-cabane' ) . '</em>',
									'wrapper' => array(
										'width' => 4 * 100 / 12,
									),
									'preview_size' => 'thumbnail',
									'return_format' => 'id',
									'parent_repeater' => 'field_' . $key . '_hero_footer_items',
								),
								array(
									'key'     => 'field_' . $key . '_hero_footer_items_title',
									'label'   => __( 'Title', 'collective-la-cabane' ),
									'name'    => 'title',
									'aria-label' => __( 'Title', 'collective-la-cabane' ),
									'type'    => 'text',
									'wrapper' => array(
										'width' => 8 * 100 / 12,
									),
									'placeholder' => __( 'Enter the title of the item', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_hero_footer_items',
								),
							),
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_hero_featured_posts_tab',
					'label'      => __( 'Featured Posts', 'collective-la-cabane' ),
					'aria-label' => __( 'Featured Posts', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_hero_featured_posts',
					'label'      => __( 'Featured Posts', 'collective-la-cabane' ),
					'name'       => 'featured_posts',
					'aria-label' => __( 'Featured Posts', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_hero_featured_posts_posts',
							'label'         => __( 'Posts', 'collective-la-cabane' ),
							'name'          => 'posts',
							'aria-label'    => __( 'Posts', 'collective-la-cabane' ),
							'type'          => 'relationship',
							'post_type'     => 'post',
							'multiple'      => true,
							'return_format' => 'id',
						),
					),
				),
			),
		);
	}
}
