<?php
/**
 * ACF layout: Hero
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Hero block (two-column intro with optional decorative stars).
 */
class Hero {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_hero',
			'name'       => 'hero',
			'label'      => __( 'Hero', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_hero_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Two-column hero: text and call-to-action buttons on one side, image on the other. Use vertical padding in Settings to place the block anywhere on the page (e.g. centered vertically).', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_hero' ),
				array(
					'key'           => 'field_' . $key . '_hero_show_stars',
					'label'         => __( 'Decorative stars', 'collective-la-cabane' ),
					'name'          => 'show_stars',
					'aria-label'    => __( 'Decorative stars', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'instructions'  => __( 'Display animated star illustrations in the background.', 'collective-la-cabane' ),
					'default_value' => 1,
					'ui'            => 1,
				),
				...AcfFieldHelpers::media( $key . '_hero' ),
				array(
					'key'        => 'field_' . $key . '_hero_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_hero_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_hero_content_overline',
							'label'        => __( 'Overline', 'collective-la-cabane' ),
							'name'         => 'overline',
							'aria-label'   => __( 'Overline', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Small label above the main title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'placeholder'  => __( 'Association culturelle · Marseille', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_hero_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'wysiwyg',
							'instructions' => __( 'Main heading (H1). Expand the toolbar (second row) to apply a theme text color.', 'collective-la-cabane' ),
							'toolbar'      => 'full',
							'media_upload' => 0,
							'rows'         => 3,
						),
						array(
							'key'          => 'field_' . $key . '_hero_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Lead paragraph displayed below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 4,
							'new_lines'    => 'br',
						),
						array(
							'key'          => 'field_' . $key . '_hero_content_links',
							'label'        => __( 'Links', 'collective-la-cabane' ),
							'name'         => 'links',
							'aria-label'   => __( 'Links', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Add up to 2 call-to-action buttons. Choose Teal or Cream style for each.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'layout'       => 'table',
							'max'          => 2,
							'button_label' => __( 'Add link', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_hero_content_links_item',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'link',
									'parent_repeater' => 'field_' . $key . '_hero_content_links',
								),
								array(
									'key'             => 'field_' . $key . '_hero_content_links_variant',
									'label'           => __( 'Style', 'collective-la-cabane' ),
									'name'            => 'variant',
									'aria-label'      => __( 'Style', 'collective-la-cabane' ),
									'type'            => 'select',
									'instructions'    => __( 'Button color variant.', 'collective-la-cabane' ),
									'choices'         => array(
										'bg-teal text-cream' => __( 'Teal', 'collective-la-cabane' ),
										'bg-cream text-ink'  => __( 'Cream', 'collective-la-cabane' ),
									),
									'default_value'   => 'bg-teal text-cream',
									'parent_repeater' => 'field_' . $key . '_hero_content_links',
								),
							),
						),
					),
				),
			),
		);
	}
}
