<?php
/**
 * ACF layout: Colored Tags
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Colored tags block.
 */
class ColoredTags {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_colored_tags',
			'name'       => 'colored_tags',
			'label'      => __( 'Colored tags', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_colored_tags_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'List of values, principles or keywords, each with a colored dot. Suitable for values, skills, themes or any labeled list.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_colored_tags' ),
				array(
					'key'        => 'field_' . $key . '_colored_tags_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_colored_tags_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_colored_tags_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading.', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_colored_tags_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Short paragraph below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 2,
						),
						array(
							'key'          => 'field_' . $key . '_colored_tags_content_items',
							'label'        => __( 'Tags', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Tags', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'One tag per row. Pick a dot color to vary the visual rhythm.', 'collective-la-cabane' ),
							'layout'       => 'table',
							'button_label' => __( 'Add tag', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_colored_tags_content_items_label',
									'label'           => __( 'Label', 'collective-la-cabane' ),
									'name'            => 'label',
									'aria-label'      => __( 'Label', 'collective-la-cabane' ),
									'type'            => 'text',
									'parent_repeater' => 'field_' . $key . '_colored_tags_content_items',
								),
								array(
									'key'             => 'field_' . $key . '_colored_tags_content_items_color',
									'label'           => __( 'Dot color', 'collective-la-cabane' ),
									'name'            => 'color',
									'aria-label'      => __( 'Dot color', 'collective-la-cabane' ),
									'type'            => 'select',
									'instructions'    => __( 'Color of the bullet dot before the label.', 'collective-la-cabane' ),
									'choices'         => array(
										'bg-teal' => __( 'Teal', 'collective-la-cabane' ),
										'bg-sky'  => __( 'Sky', 'collective-la-cabane' ),
										'bg-gold' => __( 'Gold', 'collective-la-cabane' ),
									),
									'default_value'   => 'bg-teal',
									'parent_repeater' => 'field_' . $key . '_colored_tags_content_items',
								),
							),
						),
					),
				),
			),
		);
	}
}
