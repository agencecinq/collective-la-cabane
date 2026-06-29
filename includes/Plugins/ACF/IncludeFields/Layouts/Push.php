<?php
/**
 * ACF layout: Push
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Push block layout.
 */
class Push {

	/**
	 * Returns the layout array for the Push block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_push',
			'name'       => 'push',
			'label'      => __( 'Push', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_push' ),
				array(
					'key'           => 'field_' . $key . '_push_image_position',
					'label'         => __( 'Image position', 'collective-la-cabane' ),
					'name'          => 'image_position',
					'aria-label'    => __( 'Image position', 'collective-la-cabane' ),
					'type'          => 'select',
					'instructions'  => __( 'Choose which side the image appears on.', 'collective-la-cabane' ),
					'choices'       => array(
						'left'  => __( 'Image on the left', 'collective-la-cabane' ),
						'right' => __( 'Image on the right', 'collective-la-cabane' ),
					),
					'default_value' => 'right',
					'return_format' => 'value',
				),
				...AcfFieldHelpers::media( $key . '_push' ),
				array(
					'key'           => 'field_' . $key . '_push_object_fit',
					'label'         => __( 'Object Fit', 'collective-la-cabane' ),
					'name'          => 'object_fit',
					'aria-label'    => __( 'Object Fit', 'collective-la-cabane' ),
					'type'          => 'select',
					'choices'       => array(
						'object-cover'   => __( 'Cover', 'collective-la-cabane' ),
						'object-contain' => __( 'Contain', 'collective-la-cabane' ),
					),
					'default_value' => 'object-cover',
					'instructions'  => __( 'Cover fills the area (may crop). Contain fits inside (may show empty space).', 'collective-la-cabane' ),
					'return_format' => 'value',
				),
				array(
					'key'        => 'field_' . $key . '_push_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_push_content',
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'         => 'field_' . $key . '_push_content_title',
							'label'       => __( 'Title', 'collective-la-cabane' ),
							'name'        => 'title',
							'aria-label'  => __( 'Title', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the title of the content', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_push_content_subtitle',
							'label'       => __( 'Subtitle', 'collective-la-cabane' ),
							'name'        => 'subtitle',
							'aria-label'  => __( 'Subtitle', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the subtitle of the content', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_push_content_text',
							'label'        => __( 'Text', 'collective-la-cabane' ),
							'name'         => 'text',
							'aria-label'   => __( 'Text', 'collective-la-cabane' ),
							'type'         => 'wysiwyg',
							'tabs'         => 'all',
							'toolbar'      => 'basic',
							'media_upload' => 0,
							'placeholder'  => __( 'Enter the text of the content', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_push_content_link',
							'label'        => __( 'Link', 'collective-la-cabane' ),
							'name'         => 'link',
							'aria-label'   => __( 'Link', 'collective-la-cabane' ),
							'type'         => 'link',
							'instructions' => __( 'Enter the link URL.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'          => 'field_' . $key . '_push_content_items',
							'label'        => __( 'Items', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Items', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => __( 'Add Item', 'collective-la-cabane' ),
							'instructions' => __( 'Add points (icon, title, description).', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'min'          => 0,
							'max'          => 6,
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_push_content_items_icon',
									'label'           => __( 'Icon', 'collective-la-cabane' ),
									'name'            => 'icon',
									'aria-label'      => __( 'Icon', 'collective-la-cabane' ),
									'type'            => 'image',
									'return_format'   => 'id',
									'preview_size'    => 'thumbnail',
									'instructions'    => __( 'Select or upload an icon.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
									'parent_repeater' => 'field_' . $key . '_push_content_items',
								),
								array(
									'key'             => 'field_' . $key . '_push_content_items_title',
									'label'           => __( 'Title', 'collective-la-cabane' ),
									'name'            => 'title',
									'aria-label'      => __( 'Title', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Item title', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_push_content_items',
								),
								array(
									'key'             => 'field_' . $key . '_push_content_items_text',
									'label'           => __( 'Text', 'collective-la-cabane' ),
									'name'            => 'text',
									'aria-label'      => __( 'Text', 'collective-la-cabane' ),
									'type'            => 'textarea',
									'rows'            => 2,
									'new_lines'       => 'br',
									'placeholder'     => __( 'Enter the description', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_push_content_items',
								),
							),
						),
					),
				),
			),
		);
	}
}
