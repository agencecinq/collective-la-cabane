<?php
/**
 * ACF layout: CTA Banner
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * CTA banner block.
 */
class CtaBanner {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_cta_banner',
			'name'       => 'cta_banner',
			'label'      => __( 'CTA banner', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_cta_banner_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Full-width call-to-action band with centered title, text and up to 2 buttons. Use the dark theme for membership actions or the sky theme for contact prompts.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_cta_banner' ),
				array(
					'key'           => 'field_' . $key . '_cta_banner_theme',
					'label'         => __( 'Theme', 'collective-la-cabane' ),
					'name'          => 'theme',
					'aria-label'    => __( 'Theme', 'collective-la-cabane' ),
					'type'          => 'select',
					'instructions'  => __( 'Background color of the band.', 'collective-la-cabane' ),
					'choices'       => array(
						'ink' => __( 'Dark (ink)', 'collective-la-cabane' ),
						'sky' => __( 'Sky blue', 'collective-la-cabane' ),
					),
					'default_value' => 'ink',
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_cta_banner_show_stars',
					'label'         => __( 'Decorative stars', 'collective-la-cabane' ),
					'name'          => 'show_stars',
					'aria-label'    => __( 'Decorative stars', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'instructions'  => __( 'Display star illustrations on desktop.', 'collective-la-cabane' ),
					'default_value' => 1,
					'ui'            => 1,
				),
				array(
					'key'        => 'field_' . $key . '_cta_banner_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_cta_banner_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_cta_banner_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Main heading, displayed large and centered.', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_cta_banner_content_text',
							'label'        => __( 'Text', 'collective-la-cabane' ),
							'name'         => 'text',
							'aria-label'   => __( 'Text', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Supporting paragraph below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 3,
						),
						array(
							'key'          => 'field_' . $key . '_cta_banner_content_links',
							'label'        => __( 'Links', 'collective-la-cabane' ),
							'name'         => 'links',
							'aria-label'   => __( 'Links', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Add up to 2 buttons. Discord style for external community links, Gold for primary site actions.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'layout'       => 'table',
							'max'          => 2,
							'button_label' => __( 'Add link', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_cta_banner_content_links_item',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'link',
									'parent_repeater' => 'field_' . $key . '_cta_banner_content_links',
								),
								array(
									'key'             => 'field_' . $key . '_cta_banner_content_links_variant',
									'label'           => __( 'Style', 'collective-la-cabane' ),
									'name'            => 'variant',
									'aria-label'      => __( 'Style', 'collective-la-cabane' ),
									'type'            => 'select',
									'instructions'    => __( 'Button color variant.', 'collective-la-cabane' ),
									'choices'         => array(
										'bg-discord text-white' => __( 'Discord', 'collective-la-cabane' ),
										'bg-gold text-ink' => __( 'Gold', 'collective-la-cabane' ),
										'bg-cream text-ink' => __( 'Cream', 'collective-la-cabane' ),
									),
									'default_value'   => 'bg-discord text-white',
									'parent_repeater' => 'field_' . $key . '_cta_banner_content_links',
								),
							),
						),
					),
				),
			),
		);
	}
}
