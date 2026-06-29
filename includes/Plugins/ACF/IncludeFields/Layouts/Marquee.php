<?php
/**
 * ACF layout: Marquee
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Marquee block layout.
 */
class Marquee {

	/**
	 * Returns the layout array for the Marquee block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_marquee',
			'name'       => 'marquee',
			'label'      => __( 'Marquee', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_marquee' ),
				array(
					'key'           => 'field_' . $key . '_marquee_color_scheme',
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
				),
				AcfFieldHelpers::radius( $key . '_marquee' ),
				array(
					'key'        => 'field_' . $key . '_marquee_tab_2',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_marquee_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_marquee_content_title',
							'label'         => __( 'Title', 'collective-la-cabane' ),
							'name'          => 'title',
							'aria-label'    => __( 'Title', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Enter the title of the block', 'collective-la-cabane' ),
							'default_value' => '',
						),
					),
				),
			),
		);
	}
}
