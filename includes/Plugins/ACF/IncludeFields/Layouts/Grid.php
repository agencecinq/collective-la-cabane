<?php
/**
 * ACF layout: Grid
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Grid block layout.
 */
class Grid {

	/**
	 * Returns the layout array for the Grid block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_grid',
			'name'       => 'grid',
			'label'      => __( 'Grid', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_grid' ),
				array(
					'key'           => 'field_' . $key . '_grid_color_scheme',
					'label'         => __( 'Color Scheme', 'collective-la-cabane' ),
					'name'          => 'color_scheme',
					'aria-label'    => __( 'Color Scheme', 'collective-la-cabane' ),
					'type'          => 'select',
					'choices'       => array(
						'light' => __( 'Light', 'collective-la-cabane' ),
						'dark'  => __( 'Dark', 'collective-la-cabane' ),
					),
					'default_value' => 'light',
					'return_format' => 'value',
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				AcfFieldHelpers::radius( $key . '_grid' ),
				array(
					'key'        => 'field_' . $key . '_grid_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_grid_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_grid_content_items',
							'label'        => __( 'Items', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Items', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => __( 'Add Item', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_grid_content_items_image',
									'label'           => __( 'Image', 'collective-la-cabane' ),
									'name'            => 'image',
									'aria-label'      => __( 'Image', 'collective-la-cabane' ),
									'type'            => 'image',
									'instructions'    => __( 'If a video is selected, the image will be ignored or used as a poster.', 'collective-la-cabane' ) . ' <em>' . __( 'Optional', 'collective-la-cabane' ) . '</em>.',
									'preview_size'    => 'thumbnail',
									'return_format'   => 'id',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'wrapper'         => array(
										'width' => 6 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_video',
									'label'           => __( 'Video', 'collective-la-cabane' ),
									'name'            => 'video',
									'aria-label'      => __( 'Video', 'collective-la-cabane' ),
									'type'            => 'file',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'instructions'    => __( 'Supported formats: mp4, mpeg, avi, ogv, webm, and 3gp.', 'collective-la-cabane' ) . ' <em>' . __( 'Optional', 'collective-la-cabane' ) . '</em>.',
									'return_format'   => 'array',
									'library'         => 'all',
									'mime_types'      => 'mp4,mpeg,avi,ogv,webm,3gp',
									'wrapper'         => array(
										'width' => 6 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_object_fit',
									'label'           => __( 'Object Fit', 'collective-la-cabane' ),
									'name'            => 'object_fit',
									'aria-label'      => __( 'Object Fit', 'collective-la-cabane' ),
									'type'            => 'select',
									'choices'         => array(
										'object-cover'   => __( 'Cover', 'collective-la-cabane' ),
										'object-contain' => __( 'Contain', 'collective-la-cabane' ),
									),
									'default_value'   => 'object-cover',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'instructions'    => __( 'Cover fills the area (may crop). Contain fits inside (may show empty space).', 'collective-la-cabane' ),
									'return_format'   => 'value',
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_title',
									'label'           => __( 'Title', 'collective-la-cabane' ),
									'name'            => 'title',
									'aria-label'      => __( 'Title', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the title of the item', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_text',
									'label'           => __( 'Text', 'collective-la-cabane' ),
									'name'            => 'text',
									'aria-label'      => __( 'Text', 'collective-la-cabane' ),
									'type'            => 'textarea',
									'rows'            => 4,
									'new_lines'       => 'br',
									'placeholder'     => __( 'Enter the text of the item', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_link',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'link',
									'instructions'    => '<em>' . __( 'Optional', 'collective-la-cabane' ) . '</em>',
									'placeholder'     => __( 'Enter the URL of the link', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'wrapper'         => array(
										'width' => 6 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_logo',
									'label'           => __( 'Logo', 'collective-la-cabane' ),
									'name'            => 'logo',
									'aria-label'      => __( 'Logo', 'collective-la-cabane' ),
									'type'            => 'image',
									'instructions'    => '<em>' . __( 'Optional', 'collective-la-cabane' ) . '</em>',
									'preview_size'    => 'thumbnail',
									'return_format'   => 'id',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'wrapper'         => array(
										'width' => 6 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_background_color',
									'label'           => __( 'Background Color', 'collective-la-cabane' ),
									'name'            => 'background_color',
									'aria-label'      => __( 'Background Color', 'collective-la-cabane' ),
									'type'            => 'select',
									'choices'         => array(
										'bg-blue'  => __( 'Blue', 'collective-la-cabane' ),
										'bg-green'  => __( 'Green', 'collective-la-cabane' ),
										'bg-off-white' => __( 'White', 'collective-la-cabane' ),
										'bg-red/80' => __( 'Red', 'collective-la-cabane' ),
									),
									'default_value'   => 'bg-off-white',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'return_format'   => 'value',
									'wrapper'         => array(
										'width' => 4 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_text_color',
									'label'           => __( 'Text Color', 'collective-la-cabane' ),
									'name'            => 'text_color',
									'aria-label'      => __( 'Text Color', 'collective-la-cabane' ),
									'type'            => 'select',
									'choices'         => array(
										'text-blue'  => __( 'Blue', 'collective-la-cabane' ),
										'text-off-white' => __( 'White', 'collective-la-cabane' ),
									),
									'default_value'   => 'text-blue',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'return_format'   => 'value',
									'wrapper'         => array(
										'width' => 4 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_fill_color',
									'label'           => __( 'Fill Color', 'collective-la-cabane' ),
									'name'            => 'fill_color',
									'aria-label'      => __( 'Fill Color', 'collective-la-cabane' ),
									'type'            => 'select',
									'choices'         => array(
										'text-green'  => __( 'Green', 'collective-la-cabane' ),
										'text-off-white' => __( 'White', 'collective-la-cabane' ),
									),
									'default_value'   => 'text-green',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'return_format'   => 'value',
									'wrapper'         => array(
										'width' => 4 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_column_span',
									'label'           => __( 'Column Span', 'collective-la-cabane' ),
									'name'            => 'column_span',
									'aria-label'      => __( 'Column Span', 'collective-la-cabane' ),
									'type'            => 'select',
									'choices'         => array(
										'lg:col-span-6' => __( 'Full', 'collective-la-cabane' ),
										'lg:col-span-4' => __( 'Two Thirds', 'collective-la-cabane' ),
										'lg:col-span-3' => __( 'Half', 'collective-la-cabane' ),
										'lg:col-span-2' => __( 'One Third', 'collective-la-cabane' ),
									),
									'default_value'   => 'lg:col-span-2',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'wrapper'         => array(
										'width' => 6 * 100 / 12,
									),
								),
								array(
									'key'             => 'field_' . $key . '_grid_content_items_row_span',
									'label'           => __( 'Row Span', 'collective-la-cabane' ),
									'name'            => 'row_span',
									'aria-label'      => __( 'Row Span', 'collective-la-cabane' ),
									'type'            => 'select',
									'choices'         => array(
										'lg:row-span-2' => __( 'Double', 'collective-la-cabane' ),
										'lg:row-span-1' => __( 'Single', 'collective-la-cabane' ),
									),
									'default_value'   => 'lg:row-span-1',
									'parent_repeater' => 'field_' . $key . '_grid_content_items',
									'wrapper'         => array(
										'width' => 6 * 100 / 12,
									),
								),
							),
						),
					),
				),
			),
		);
	}
}
