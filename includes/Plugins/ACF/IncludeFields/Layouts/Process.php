<?php
/**
 * ACF layout: Process
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Process block layout.
 */
class Process {

	/**
	 * Returns the layout array for the Process block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_process',
			'name'       => 'process',
			'label'      => __( 'Process', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_process' ),
				AcfFieldHelpers::radius( $key . '_process' ),
				array(
					'key'        => 'field_' . $key . '_process_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_process_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'         => 'field_' . $key . '_process_content_title',
							'label'       => __( 'Title', 'collective-la-cabane' ),
							'name'        => 'title',
							'aria-label'  => __( 'Title', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the title of the block', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_process_content_subtitle',
							'label'       => __( 'Subtitle', 'collective-la-cabane' ),
							'name'        => 'subtitle',
							'aria-label'  => __( 'Subtitle', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the subtitle of the block', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_process_content_text',
							'label'       => __( 'Text', 'collective-la-cabane' ),
							'name'        => 'text',
							'aria-label'  => __( 'Text', 'collective-la-cabane' ),
							'type'        => 'textarea',
							'rows'        => 4,
							'new_lines'   => 'br',
							'placeholder' => __( 'Optional explanatory text (e.g. right column).', 'collective-la-cabane' ),
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_process_tab_steps',
					'label'      => __( 'Steps', 'collective-la-cabane' ),
					'aria-label' => __( 'Steps', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'          => 'field_' . $key . '_process_steps',
					'label'        => __( 'Steps', 'collective-la-cabane' ),
					'name'         => 'steps',
					'aria-label'   => __( 'Steps', 'collective-la-cabane' ),
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Add Step', 'collective-la-cabane' ),
					'min'          => 1,
					'max'          => 6,
					'sub_fields'   => array(
						array(
							'key'             => 'field_' . $key . '_process_steps_image',
							'label'           => __( 'Image', 'collective-la-cabane' ),
							'name'            => 'image',
							'aria-label'      => __( 'Image', 'collective-la-cabane' ),
							'type'            => 'image',
							'return_format'   => 'array',
							'preview_size'    => 'medium',
							'parent_repeater' => 'field_' . $key . '_process_steps',
						),
						array(
							'key'             => 'field_' . $key . '_process_steps_title',
							'label'           => __( 'Title', 'collective-la-cabane' ),
							'name'            => 'title',
							'aria-label'      => __( 'Title', 'collective-la-cabane' ),
							'type'            => 'text',
							'placeholder'     => __( 'Enter the title of the step', 'collective-la-cabane' ),
							'parent_repeater' => 'field_' . $key . '_process_steps',
						),
						array(
							'key'             => 'field_' . $key . '_process_steps_text',
							'label'           => __( 'Text', 'collective-la-cabane' ),
							'name'            => 'text',
							'aria-label'      => __( 'Text', 'collective-la-cabane' ),
							'type'            => 'textarea',
							'rows'            => 3,
							'new_lines'       => 'br',
							'placeholder'     => __( 'Enter the description of the step', 'collective-la-cabane' ),
							'parent_repeater' => 'field_' . $key . '_process_steps',
						),
						array(
							'key'             => 'field_' . $key . '_process_steps_logos',
							'label'           => __( 'Logos', 'collective-la-cabane' ),
							'name'            => 'logos',
							'aria-label'      => __( 'Logos', 'collective-la-cabane' ),
							'type'            => 'gallery',
							'return_format'   => 'id',
							'preview_size'    => 'thumbnail',
							'parent_repeater' => 'field_' . $key . '_process_steps',
						),
						array(
							'key'             => 'field_' . $key . '_process_steps_link',
							'label'           => __( 'Link', 'collective-la-cabane' ),
							'name'            => 'link',
							'aria-label'      => __( 'Link', 'collective-la-cabane' ),
							'type'            => 'link',
							'parent_repeater' => 'field_' . $key . '_process_steps',
						),
					),
				),
			),
		);
	}
}
