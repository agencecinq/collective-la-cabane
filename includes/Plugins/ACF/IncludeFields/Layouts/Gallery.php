<?php
/**
 * ACF layout: Gallery
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Gallery block layout.
 */
class Gallery {

	/**
	 * Returns the layout array for the Gallery block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_gallery',
			'name'       => 'gallery',
			'label'      => __( 'Gallery', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_gallery' ),
				array(
					'key'           => 'field_' . $key . '_gallery_images_per_row',
					'label'         => __( 'Images per row', 'collective-la-cabane' ),
					'name'          => 'images_per_row',
					'aria-label'    => __( 'Images per row', 'collective-la-cabane' ),
					'type'          => 'number',
					'instructions'  => __( 'Number of images per row on desktop.', 'collective-la-cabane' ),
					'default_value' => 4,
					'min'           => 1,
					'max'           => 12,
					'step'          => 1,
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_gallery_marquee',
					'label'         => __( 'Enable marquee mode', 'collective-la-cabane' ),
					'name'          => 'marquee',
					'aria-label'    => __( 'Enable marquee mode', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'default_value' => 0,
					'message'       => __( 'Display images in a horizontal scrolling row instead of a fixed grid.', 'collective-la-cabane' ),
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'        => 'field_' . $key . '_gallery_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_gallery_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_gallery_content_title',
							'label'         => __( 'Title', 'collective-la-cabane' ),
							'name'          => 'title',
							'aria-label'    => __( 'Title', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Enter the title of the block', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'        => 'field_' . $key . '_gallery_content_gallery',
							'label'      => __( 'Gallery', 'collective-la-cabane' ),
							'name'       => 'gallery',
							'aria-label' => __( 'Gallery', 'collective-la-cabane' ),
							'type'       => 'gallery',
						),
					),
				),
			),
		);
	}
}
