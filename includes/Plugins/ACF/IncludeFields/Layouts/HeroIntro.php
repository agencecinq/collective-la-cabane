<?php
/**
 * ACF layout: Hero Intro
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Hero intro block.
 */
class HeroIntro {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_hero_intro',
			'name'       => 'hero_intro',
			'label'      => __( 'Hero intro', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_hero_intro_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Two-column page intro: text and call-to-action buttons on the left, image on the right. Ideal as the first block on a landing page or homepage.', 'collective-la-cabane' ),
				),
				array(
					'key'           => 'field_' . $key . '_hero_intro_show_stars',
					'label'         => __( 'Decorative stars', 'collective-la-cabane' ),
					'name'          => 'show_stars',
					'aria-label'    => __( 'Decorative stars', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'instructions'  => __( 'Display animated star illustrations in the background.', 'collective-la-cabane' ),
					'default_value' => 1,
					'ui'            => 1,
				),
				...AcfFieldHelpers::media( $key . '_hero_intro' ),
				array(
					'key'        => 'field_' . $key . '_hero_intro_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_hero_intro_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_hero_intro_content_overline',
							'label'        => __( 'Overline', 'collective-la-cabane' ),
							'name'         => 'overline',
							'aria-label'   => __( 'Overline', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Small label above the main title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'placeholder'  => __( 'Association culturelle · Marseille', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_hero_intro_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'wysiwyg',
							'instructions' => __( 'Main heading (H1). You can highlight a word in another color using the text color tool.', 'collective-la-cabane' ),
							'toolbar'      => 'basic',
							'media_upload' => 0,
							'rows'         => 3,
						),
						array(
							'key'          => 'field_' . $key . '_hero_intro_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Lead paragraph displayed below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 4,
							'new_lines'    => 'br',
						),
						array(
							'key'          => 'field_' . $key . '_hero_intro_content_links',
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
									'key'             => 'field_' . $key . '_hero_intro_content_links_item',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'link',
									'parent_repeater' => 'field_' . $key . '_hero_intro_content_links',
								),
								array(
									'key'             => 'field_' . $key . '_hero_intro_content_links_variant',
									'label'           => __( 'Style', 'collective-la-cabane' ),
									'name'            => 'variant',
									'aria-label'      => __( 'Style', 'collective-la-cabane' ),
									'type'            => 'select',
									'instructions'    => __( 'Button color variant.', 'collective-la-cabane' ),
									'choices'         => array(
										'teal'  => __( 'Teal', 'collective-la-cabane' ),
										'cream' => __( 'Cream', 'collective-la-cabane' ),
									),
									'default_value'   => 'teal',
									'parent_repeater' => 'field_' . $key . '_hero_intro_content_links',
								),
							),
						),
					),
				),
			),
		);
	}
}
