<?php
/**
 * ACF layout: Quick Links
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Quick links (pills) block.
 */
class QuickLinks {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_quick_links',
			'name'       => 'quick_links',
			'label'      => __( 'Quick links', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_quick_links_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Horizontal row of pill-shaped links for quick in-page or site navigation. Place after a hero or intro section.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_quick_links' ),
				array(
					'key'        => 'field_' . $key . '_quick_links_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_quick_links_content_label',
							'label'         => __( 'Label', 'collective-la-cabane' ),
							'name'          => 'label',
							'aria-label'    => __( 'Label', 'collective-la-cabane' ),
							'type'          => 'text',
							'instructions'  => __( 'Short prefix shown before the links.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'default_value' => __( 'Explore:', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_quick_links_content_links',
							'label'        => __( 'Links', 'collective-la-cabane' ),
							'name'         => 'links',
							'aria-label'   => __( 'Links', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Add internal pages or external URLs. Each link appears as a pill.', 'collective-la-cabane' ),
							'layout'       => 'table',
							'button_label' => __( 'Add link', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_quick_links_content_links_item',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'link',
									'parent_repeater' => 'field_' . $key . '_quick_links_content_links',
								),
							),
						),
					),
				),
			),
		);
	}
}
