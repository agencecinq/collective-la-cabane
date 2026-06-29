<?php
/**
 * ACF layout: Support
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Support block layout.
 */
class Support {

	/**
	 * Returns the layout array for the Support block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_support',
			'name'       => 'support',
			'label'      => __( 'Support', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_support' ),
				AcfFieldHelpers::radius( $key . '_support' ),
				array(
					'key'        => 'field_' . $key . '_support_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_support_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_support_content_title',
							'label'         => __( 'Title', 'collective-la-cabane' ),
							'name'          => 'title',
							'aria-label'    => __( 'Title', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Enter the title of the block', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'          => 'field_' . $key . '_support_content_items',
							'label'        => __( 'Items', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Items', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => __( 'Add Item', 'collective-la-cabane' ),
							'min'          => 1,
							'max'          => 6,
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_support_content_items_title',
									'label'           => __( 'Title', 'collective-la-cabane' ),
									'name'            => 'title',
									'aria-label'      => __( 'Title', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the title of the item', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_support_content_items',
								),
								array(
									'key'             => 'field_' . $key . '_support_content_items_text',
									'label'           => __( 'Text', 'collective-la-cabane' ),
									'name'            => 'text',
									'aria-label'      => __( 'Text', 'collective-la-cabane' ),
									'type'            => 'textarea',
									'rows'            => 3,
									'new_lines'       => 'br',
									'placeholder'     => __( 'Enter the description', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_support_content_items',
								),
								array(
									'key'             => 'field_' . $key . '_support_content_items_link',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'link',
									'return_format'   => 'array',
									'parent_repeater' => 'field_' . $key . '_support_content_items',
								),
							),
						),
					),
				),
			),
		);
	}
}
