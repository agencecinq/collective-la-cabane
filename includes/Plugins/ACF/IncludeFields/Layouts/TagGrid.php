<?php
/**
 * ACF layout: Tag Grid
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

/**
 * Tag grid band block.
 */
class TagGrid {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_tag_grid',
			'name'       => 'tag_grid',
			'label'      => __( 'Tag grid', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_tag_grid_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Full-width colored band with a title and a grid of short labels (audiences, topics, keywords). Reusable on any page.', 'collective-la-cabane' ),
				),
				array(
					'key'           => 'field_' . $key . '_tag_grid_show_accent',
					'label'         => __( 'Accent underline', 'collective-la-cabane' ),
					'name'          => 'show_accent',
					'aria-label'    => __( 'Accent underline', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'instructions'  => __( 'Show a decorative underline on the title.', 'collective-la-cabane' ),
					'default_value' => 1,
					'ui'            => 1,
				),
				array(
					'key'        => 'field_' . $key . '_tag_grid_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_tag_grid_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading displayed above the tag grid.', 'collective-la-cabane' ),
							'placeholder'  => __( 'Who we work with', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_tag_grid_content_items',
							'label'        => __( 'Items', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Items', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'One short label per row. Keep labels concise (1–4 words).', 'collective-la-cabane' ),
							'layout'       => 'table',
							'button_label' => __( 'Add item', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_tag_grid_content_items_label',
									'label'           => __( 'Label', 'collective-la-cabane' ),
									'name'            => 'label',
									'aria-label'      => __( 'Label', 'collective-la-cabane' ),
									'type'            => 'text',
									'parent_repeater' => 'field_' . $key . '_tag_grid_content_items',
								),
							),
						),
					),
				),
			),
		);
	}
}
