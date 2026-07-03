<?php
/**
 * ACF layout: Split Section
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Split section block (text + media).
 */
class SplitSection {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_split_section',
			'name'       => 'split_section',
			'label'      => __( 'Split section', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_split_section_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Two columns: rich text on one side, image or video on the other. Use a text link or a button (not both required). Optionally add a tag grid or a notice below the text.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_split_section' ),
				array(
					'key'          => 'field_' . $key . '_split_section_index',
					'label'        => __( 'Index number', 'collective-la-cabane' ),
					'name'         => 'index_number',
					'aria-label'   => __( 'Index number', 'collective-la-cabane' ),
					'type'         => 'text',
					'instructions' => __( 'Displayed before the title (e.g. 01). Replaces the overline when set.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
					'placeholder'  => '01',
				),
				array(
					'key'           => 'field_' . $key . '_split_section_image_position',
					'label'         => __( 'Media position', 'collective-la-cabane' ),
					'name'          => 'image_position',
					'aria-label'    => __( 'Media position', 'collective-la-cabane' ),
					'type'          => 'select',
					'instructions'  => __( 'Choose which side the media appears on.', 'collective-la-cabane' ),
					'choices'       => array(
						'right' => __( 'Right', 'collective-la-cabane' ),
						'left'  => __( 'Left', 'collective-la-cabane' ),
					),
					'default_value' => 'right',
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_split_section_accent_color',
					'label'         => __( 'Accent color', 'collective-la-cabane' ),
					'name'          => 'accent_color',
					'aria-label'    => __( 'Accent color', 'collective-la-cabane' ),
					'type'          => 'select',
					'instructions'  => __( 'Text and underline colors as Tailwind classes (e.g. text-sky bg-sky).', 'collective-la-cabane' ),
					'choices'       => array(
						'text-teal bg-teal' => __( 'Teal', 'collective-la-cabane' ),
						'text-sky bg-sky'   => __( 'Sky', 'collective-la-cabane' ),
						'text-gold bg-gold' => __( 'Gold', 'collective-la-cabane' ),
					),
					'default_value' => 'text-sky bg-sky',
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_split_section_show_accent',
					'label'         => __( 'Accent underline', 'collective-la-cabane' ),
					'name'          => 'show_accent',
					'aria-label'    => __( 'Accent underline', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'instructions'  => __( 'Show a decorative underline on the overline.', 'collective-la-cabane' ),
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_split_section_show_star',
					'label'         => __( 'Decorative star', 'collective-la-cabane' ),
					'name'          => 'show_star',
					'aria-label'    => __( 'Decorative star', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'instructions'  => __( 'Display a star illustration near the media column.', 'collective-la-cabane' ),
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'               => 'field_' . $key . '_split_section_star_asset',
					'label'             => __( 'Star image', 'collective-la-cabane' ),
					'name'              => 'star_asset',
					'aria-label'        => __( 'Star image', 'collective-la-cabane' ),
					'type'              => 'select',
					'instructions'      => __( 'Pick the star color variant.', 'collective-la-cabane' ),
					'choices'           => array(
						'star-teal2.png'  => __( 'Teal star', 'collective-la-cabane' ),
						'star-yellow.png' => __( 'Yellow star', 'collective-la-cabane' ),
					),
					'default_value'     => 'star-teal2.png',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_' . $key . '_split_section_show_star',
								'operator' => '==',
								'value'    => '1',
							),
						),
					),
				),
				...AcfFieldHelpers::media( $key . '_split_section' ),
				array(
					'key'        => 'field_' . $key . '_split_section_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_split_section_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_split_section_content_overline',
							'label'        => __( 'Overline', 'collective-la-cabane' ),
							'name'         => 'overline',
							'aria-label'   => __( 'Overline', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Small label above the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'          => 'field_' . $key . '_split_section_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Section heading. Line breaks are preserved.', 'collective-la-cabane' ),
							'rows'         => 2,
							'new_lines'    => 'br',
						),
						array(
							'key'          => 'field_' . $key . '_split_section_content_text',
							'label'        => __( 'Text', 'collective-la-cabane' ),
							'name'         => 'text',
							'aria-label'   => __( 'Text', 'collective-la-cabane' ),
							'type'         => 'wysiwyg',
							'instructions' => __( 'Body copy. Use paragraphs for readability.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'toolbar'      => 'basic',
							'media_upload' => 0,
						),
						array(
							'key'          => 'field_' . $key . '_split_section_content_link',
							'label'        => __( 'Text link', 'collective-la-cabane' ),
							'name'         => 'link',
							'aria-label'   => __( 'Text link', 'collective-la-cabane' ),
							'type'         => 'link',
							'instructions' => __( 'Underlined text link with arrow. Use for a secondary action.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'          => 'field_' . $key . '_split_section_content_button',
							'label'        => __( 'Button', 'collective-la-cabane' ),
							'name'         => 'button',
							'aria-label'   => __( 'Button', 'collective-la-cabane' ),
							'type'         => 'link',
							'instructions' => __( 'Primary call-to-action button. Prefer this over the text link for the main action.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'          => 'field_' . $key . '_split_section_content_notice',
							'label'        => __( 'Notice', 'collective-la-cabane' ),
							'name'         => 'notice',
							'aria-label'   => __( 'Notice', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Small italic note below the actions (e.g. work in progress).', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'          => 'field_' . $key . '_split_section_content_items',
							'label'        => __( 'Grid items', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Grid items', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Optional grid of tag labels below the text (e.g. resource categories). Leave empty to hide.', 'collective-la-cabane' ),
							'layout'       => 'table',
							'button_label' => __( 'Add item', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_split_section_content_items_label',
									'label'           => __( 'Label', 'collective-la-cabane' ),
									'name'            => 'label',
									'aria-label'      => __( 'Label', 'collective-la-cabane' ),
									'type'            => 'text',
									'parent_repeater' => 'field_' . $key . '_split_section_content_items',
								),
							),
						),
					),
				),
			),
		);
	}
}
