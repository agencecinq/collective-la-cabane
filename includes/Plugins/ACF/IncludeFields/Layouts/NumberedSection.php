<?php
/**
 * ACF layout: Numbered Section
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Numbered section block (Accompagnement mock sections 01–03).
 */
class NumberedSection {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_numbered_section',
			'name'       => 'numbered_section',
			'label'      => __( 'Numbered section', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_numbered_section_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Numbered content section: gold index, heading, optional accent line, intro and a tag list or card grid. Use the theme and card style options for Accompagnement-style sections (topics, formations, services).', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_numbered_section' ),
				array(
					'key'           => 'field_' . $key . '_numbered_section_index',
					'label'         => __( 'Index number', 'collective-la-cabane' ),
					'name'          => 'index_number',
					'aria-label'    => __( 'Index number', 'collective-la-cabane' ),
					'type'          => 'text',
					'instructions'  => __( 'Displayed before the title (e.g. 01, 02).', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
					'placeholder'   => '01',
					'default_value' => '',
				),
				array(
					'key'           => 'field_' . $key . '_numbered_section_theme',
					'label'         => __( 'Theme', 'collective-la-cabane' ),
					'name'          => 'theme',
					'aria-label'    => __( 'Theme', 'collective-la-cabane' ),
					'type'          => 'select',
					'instructions'  => __( 'Background and text colors for the section band.', 'collective-la-cabane' ),
					'choices'       => array(
						'default'     => __( 'Default (page background)', 'collective-la-cabane' ),
						'teal'        => __( 'Teal band', 'collective-la-cabane' ),
						'cream_light' => __( 'Cream light band', 'collective-la-cabane' ),
					),
					'default_value' => 'default',
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_numbered_section_card_style',
					'label'         => __( 'Card style', 'collective-la-cabane' ),
					'name'          => 'card_style',
					'aria-label'    => __( 'Card style', 'collective-la-cabane' ),
					'type'          => 'select',
					'instructions'  => __( 'How items are displayed below the intro.', 'collective-la-cabane' ),
					'choices'       => array(
						'tags'            => __( 'Tags (pill list)', 'collective-la-cabane' ),
						'title_only'      => __( 'Cards (title only)', 'collective-la-cabane' ),
						'text'            => __( 'Cards (title + text)', 'collective-la-cabane' ),
						'plain'           => __( 'Plain cards (white, rounded)', 'collective-la-cabane' ),
						'outline_on_dark' => __( 'Outline cards on dark band', 'collective-la-cabane' ),
						'values'          => __( 'Value cards (diamond bullet)', 'collective-la-cabane' ),
					),
					'default_value' => 'tags',
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_numbered_section_accent_color',
					'label'         => __( 'Accent color', 'collective-la-cabane' ),
					'name'          => 'accent_color',
					'aria-label'    => __( 'Accent color', 'collective-la-cabane' ),
					'type'          => 'select',
					'instructions'  => __( 'Color of the decorative underline below the heading.', 'collective-la-cabane' ),
					'choices'       => array(
						'bg-teal' => __( 'Teal', 'collective-la-cabane' ),
						'bg-sky'  => __( 'Sky', 'collective-la-cabane' ),
						'bg-gold' => __( 'Gold', 'collective-la-cabane' ),
					),
					'default_value' => 'bg-teal',
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'           => 'field_' . $key . '_numbered_section_show_accent',
					'label'         => __( 'Accent underline', 'collective-la-cabane' ),
					'name'          => 'show_accent',
					'aria-label'    => __( 'Accent underline', 'collective-la-cabane' ),
					'type'          => 'true_false',
					'instructions'  => __( 'Show the organic underline below the heading.', 'collective-la-cabane' ),
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => array(
						'width' => 6 * 100 / 12,
					),
				),
				array(
					'key'        => 'field_' . $key . '_numbered_section_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_numbered_section_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_numbered_section_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading (H2).', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_numbered_section_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Lead paragraph below the heading.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 3,
						),
						array(
							'key'               => 'field_' . $key . '_numbered_section_content_list_heading',
							'label'             => __( 'List heading', 'collective-la-cabane' ),
							'name'              => 'list_heading',
							'aria-label'        => __( 'List heading', 'collective-la-cabane' ),
							'type'              => 'text',
							'instructions'      => __( 'Short label above a tag list.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'conditional_logic' => array(
								array(
									array(
										'field'    => 'field_' . $key . '_numbered_section_card_style',
										'operator' => '==',
										'value'    => 'tags',
									),
								),
							),
						),
						array(
							'key'          => 'field_' . $key . '_numbered_section_content_items',
							'label'        => __( 'Items', 'collective-la-cabane' ),
							'name'         => 'items',
							'aria-label'   => __( 'Items', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Tags or cards displayed in the section.', 'collective-la-cabane' ),
							'layout'       => 'block',
							'button_label' => __( 'Add item', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_numbered_section_content_items_label',
									'label'           => __( 'Label', 'collective-la-cabane' ),
									'name'            => 'label',
									'aria-label'      => __( 'Label', 'collective-la-cabane' ),
									'type'            => 'text',
									'instructions'    => __( 'Tag label or card title.', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_numbered_section_content_items',
								),
								array(
									'key'               => 'field_' . $key . '_numbered_section_content_items_text',
									'label'             => __( 'Text', 'collective-la-cabane' ),
									'name'              => 'text',
									'aria-label'        => __( 'Text', 'collective-la-cabane' ),
									'type'              => 'textarea',
									'instructions'      => __( 'Card description or quote text.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
									'rows'              => 2,
									'parent_repeater'   => 'field_' . $key . '_numbered_section_content_items',
									'conditional_logic' => array(
										array(
											array(
												'field'    => 'field_' . $key . '_numbered_section_card_style',
												'operator' => '==',
												'value'    => 'text',
											),
										),
										array(
											array(
												'field'    => 'field_' . $key . '_numbered_section_card_style',
												'operator' => '==',
												'value'    => 'plain',
											),
										),
										array(
											array(
												'field'    => 'field_' . $key . '_numbered_section_card_style',
												'operator' => '==',
												'value'    => 'outline_on_dark',
											),
										),
										array(
											array(
												'field'    => 'field_' . $key . '_numbered_section_card_style',
												'operator' => '==',
												'value'    => 'values',
											),
										),
									),
								),
								array(
									'key'               => 'field_' . $key . '_numbered_section_content_items_accent_color',
									'label'             => __( 'Accent color', 'collective-la-cabane' ),
									'name'              => 'accent_color',
									'aria-label'        => __( 'Accent color', 'collective-la-cabane' ),
									'type'              => 'select',
									'instructions'      => __( 'Diamond bullet color.', 'collective-la-cabane' ),
									'choices'           => array(
										'bg-teal' => __( 'Teal', 'collective-la-cabane' ),
										'bg-sky'  => __( 'Sky', 'collective-la-cabane' ),
										'bg-gold' => __( 'Gold', 'collective-la-cabane' ),
									),
									'default_value'     => 'bg-teal',
									'parent_repeater'   => 'field_' . $key . '_numbered_section_content_items',
									'conditional_logic' => array(
										array(
											array(
												'field'    => 'field_' . $key . '_numbered_section_card_style',
												'operator' => '==',
												'value'    => 'values',
											),
										),
									),
								),
								array(
									'key'               => 'field_' . $key . '_numbered_section_content_items_is_quote',
									'label'             => __( 'Quote card', 'collective-la-cabane' ),
									'name'              => 'is_quote',
									'aria-label'        => __( 'Quote card', 'collective-la-cabane' ),
									'type'              => 'true_false',
									'instructions'      => __( 'Display as a dashed quote card without a title.', 'collective-la-cabane' ),
									'ui'                => 1,
									'default_value'     => 0,
									'parent_repeater'   => 'field_' . $key . '_numbered_section_content_items',
									'conditional_logic' => array(
										array(
											array(
												'field'    => 'field_' . $key . '_numbered_section_card_style',
												'operator' => '==',
												'value'    => 'outline_on_dark',
											),
										),
									),
								),
								array(
									'key'               => 'field_' . $key . '_numbered_section_content_items_full_width',
									'label'             => __( 'Full width', 'collective-la-cabane' ),
									'name'              => 'full_width',
									'aria-label'        => __( 'Full width', 'collective-la-cabane' ),
									'type'              => 'true_false',
									'instructions'      => __( 'Span both columns in the grid.', 'collective-la-cabane' ),
									'ui'                => 1,
									'default_value'     => 0,
									'parent_repeater'   => 'field_' . $key . '_numbered_section_content_items',
									'conditional_logic' => array(
										array(
											array(
												'field'    => 'field_' . $key . '_numbered_section_card_style',
												'operator' => '==',
												'value'    => 'values',
											),
										),
									),
								),
							),
						),
					),
				),
			),
		);
	}
}
