<?php
/**
 * ACF layout: MultiColumn
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * MultiColumn block layout.
 */
class MultiColumn {

	/**
	 * Returns the layout array for the MultiColumn block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_multi_column',
			'name'       => 'multi_column',
			'label'      => __( 'Multi Column', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_multi_column' ),
				AcfFieldHelpers::radius( $key . '_multi_column' ),
				array(
					'key'        => 'field_' . $key . '_multi_column_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_multi_column_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_multi_column_content_title',
							'label'         => __( 'Title', 'collective-la-cabane' ),
							'name'          => 'title',
							'aria-label'    => __( 'Title', 'collective-la-cabane' ),
							'type'          => 'textarea',
							'rows'          => 2,
							'new_lines'     => 'br',
							'placeholder'   => __( 'Enter the title of the block', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'          => 'field_' . $key . '_multi_column_content_title_style',
							'label'        => __( 'Title Style', 'collective-la-cabane' ),
							'name'         => 'title_style',
							'aria-label'   => __( 'Title Style', 'collective-la-cabane' ),
							'instructions' => __( 'Visual style only; does not change the heading level.', 'collective-la-cabane' ),
							'type'         => 'clone',
							'clone'        => array( 'field_clones_style' ),
							'layout'       => 'block',
							'display'      => 'seamless',
						),
						array(
							'key'        => 'field_' . $key . '_multi_column_content_text_alignment',
							'label'      => __( 'Text Alignment', 'collective-la-cabane' ),
							'name'       => 'text_alignment',
							'aria-label' => __( 'Text Alignment', 'collective-la-cabane' ),
							'type'       => 'clone',
							'clone'      => array( 'field_clones_text_alignment' ),
							'layout'     => 'block',
							'display'    => 'seamless',
						),
						array(
							'key'        => 'field_' . $key . '_multi_column_content_texts',
							'label'      => __( 'Texts', 'collective-la-cabane' ),
							'name'       => 'texts',
							'aria-label' => __( 'Texts', 'collective-la-cabane' ),
							'type'       => 'group',
							'layout'     => 'block',
							'sub_fields' => array(
								array(
									'key'         => 'field_' . $key . '_multi_column_content_texts_0',
									'label'       => __( 'First text', 'collective-la-cabane' ),
									'name'        => 0,
									'aria-label'  => __( 'First text', 'collective-la-cabane' ),
									'type'        => 'textarea',
									'rows'        => 4,
									'new_lines'   => 'br',
									'placeholder' => __( 'Enter the first text of the block', 'collective-la-cabane' ),
									'wrapper'     => array(
										'width' => 6 * 100 / 12,
									),
								),
								array(
									'key'         => 'field_' . $key . '_multi_column_content_texts_1',
									'label'       => __( 'Second text', 'collective-la-cabane' ),
									'name'        => 1,
									'aria-label'  => __( 'Second text', 'collective-la-cabane' ),
									'type'        => 'textarea',
									'rows'        => 4,
									'new_lines'   => 'br',
									'placeholder' => __( 'Enter the second text of the block', 'collective-la-cabane' ),
									'wrapper'     => array(
										'width' => 6 * 100 / 12,
									),
								),
							),
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_multi_column_first_row_tab',
					'label'      => __( 'First Row', 'collective-la-cabane' ),
					'name'       => 'first_row',
					'aria-label' => __( 'First Row', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_multi_column_first_row',
					'label'      => __( 'First Row', 'collective-la-cabane' ),
					'name'       => 'first_row',
					'aria-label' => __( 'First Row', 'collective-la-cabane' ),
					'type'       => 'group',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_multi_column_first_row_columns',
							'label'        => __( 'Columns', 'collective-la-cabane' ),
							'name'         => 'columns',
							'aria-label'   => __( 'Columns', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => __( 'Add Column', 'collective-la-cabane' ),
							'max'          => 3,
							'sub_fields'   => array(
								array(
									'key'        => 'field_' . $key . '_multi_column_first_row_columns_image',
									'label'      => __( 'Image', 'collective-la-cabane' ),
									'name'       => 'image',
									'aria-label' => __( 'Image', 'collective-la-cabane' ),
									'type'       => 'image',
								),
								array(
									'key'          => 'field_' . $key . '_multi_column_first_row_columns_pins',
									'label'        => __( 'Pins', 'collective-la-cabane' ),
									'name'         => 'pins',
									'aria-label'   => __( 'Pins', 'collective-la-cabane' ),
									'type'         => 'repeater',
									'layout'       => 'block',
									'button_label' => __( 'Add Pin', 'collective-la-cabane' ),
									'sub_fields'   => array(
										array(
											'key'         => 'field_' . $key . '_multi_column_first_row_columns_pins_title',
											'label'       => __( 'Title', 'collective-la-cabane' ),
											'name'        => 'title',
											'aria-label'  => __( 'Title', 'collective-la-cabane' ),
											'type'        => 'text',
											'placeholder' => __( 'Enter the title of the pin', 'collective-la-cabane' ),
											'parent_repeater' => 'field_' . $key . '_multi_column_first_row_columns_pins',
										),
										array(
											'key'         => 'field_' . $key . '_multi_column_first_row_columns_pins_text',
											'label'       => __( 'Text', 'collective-la-cabane' ),
											'name'        => 'text',
											'aria-label'  => __( 'Text', 'collective-la-cabane' ),
											'type'        => 'textarea',
											'rows'        => 2,
											'new_lines'   => 'br',
											'placeholder' => __( 'Enter the text of the pin', 'collective-la-cabane' ),
											'parent_repeater' => 'field_' . $key . '_multi_column_first_row_columns_pins',
										),
										array(
											'key'         => 'field_' . $key . '_multi_column_first_row_columns_pins_subtitle',
											'label'       => __( 'Subtitle', 'collective-la-cabane' ),
											'name'        => 'subtitle',
											'aria-label'  => __( 'Subtitle', 'collective-la-cabane' ),
											'type'        => 'text',
											'placeholder' => __( 'Enter the subtitle of the pin', 'collective-la-cabane' ),
											'parent_repeater' => 'field_' . $key . '_multi_column_first_row_columns_pins',
										),
										array(
											'key'          => 'field_' . $key . '_multi_column_first_row_columns_pins_images',
											'label'        => __( 'Images', 'collective-la-cabane' ),
											'name'         => 'images',
											'aria-label'   => __( 'Images', 'collective-la-cabane' ),
											'type'         => 'gallery',
											'instructions' => __( 'Select or upload images.', 'collective-la-cabane' ),
											'parent_repeater' => 'field_' . $key . '_multi_column_first_row_columns_pins',
										),
										array(
											'key'        => 'field_' . $key . '_multi_column_first_row_columns_pins_coordinates',
											'label'      => __( 'Coordinates', 'collective-la-cabane' ),
											'name'       => 'coordinates',
											'aria-label' => __( 'Coordinates', 'collective-la-cabane' ),
											'parent_repeater' => 'field_' . $key . '_multi_column_first_row_columns_pins',
											'type'       => 'group',
											'sub_fields' => array(
												array(
													'key'  => 'field_' . $key . '_multi_column_first_row_columns_pins_coordinates_top',
													'label' => __( 'Top', 'collective-la-cabane' ),
													'name' => 'top',
													'aria-label' => __( 'Top', 'collective-la-cabane' ),
													'type' => 'number',
													'min'  => 0,
													'max'  => 100,
													'step' => 0.01,
													'default_value' => 0,
													'append' => __( '%', 'collective-la-cabane' ),
													'wrapper' => array(
														'width' => 6 * 100 / 12,
													),
												),
												array(
													'key'  => 'field_' . $key . '_multi_column_first_row_columns_pins_coordinates_left',
													'label' => __( 'Left', 'collective-la-cabane' ),
													'name' => 'left',
													'aria-label' => __( 'Left', 'collective-la-cabane' ),
													'type' => 'number',
													'min'  => 0,
													'step' => 0.01,
													'max'  => 100,
													'default_value' => 0,
													'append' => __( '%', 'collective-la-cabane' ),
													'wrapper' => array(
														'width' => 6 * 100 / 12,
													),
												),
											),
										),
									),
								),
							),
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_multi_column_second_row_tab',
					'label'      => __( 'Second Row', 'collective-la-cabane' ),
					'name'       => 'second_row',
					'aria-label' => __( 'Second Row', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_multi_column_second_row',
					'label'      => __( 'Second Row', 'collective-la-cabane' ),
					'name'       => 'second_row',
					'aria-label' => __( 'Second Row', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_multi_column_second_row_columns',
							'label'        => __( 'Columns', 'collective-la-cabane' ),
							'name'         => 'columns',
							'aria-label'   => __( 'Columns', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => __( 'Add Column', 'collective-la-cabane' ),
							'max'          => 3,
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_multi_column_second_row_columns_image',
									'label'           => __( 'Image', 'collective-la-cabane' ),
									'name'            => 'image',
									'aria-label'      => __( 'Image', 'collective-la-cabane' ),
									'type'            => 'image',
									'parent_repeater' => 'field_' . $key . '_multi_column_second_row_columns',
								),
								array(
									'key'             => 'field_' . $key . '_multi_column_second_row_columns_title',
									'label'           => __( 'Title', 'collective-la-cabane' ),
									'name'            => 'title',
									'aria-label'      => __( 'Title', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the title of the column', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_multi_column_second_row_columns',
								),
								array(
									'key'             => 'field_' . $key . '_multi_column_second_row_columns_heading',
									'label'           => __( 'Heading', 'collective-la-cabane' ),
									'name'            => 'heading',
									'aria-label'      => __( 'Heading', 'collective-la-cabane' ),
									'type'            => 'clone',
									'clone'           => array( 'field_clones_heading' ),
									'layout'          => 'block',
									'display'         => 'seamless',
									'parent_repeater' => 'field_' . $key . '_multi_column_second_row_columns',
								),
								array(
									'key'             => 'field_' . $key . '_multi_column_second_row_columns_subtitle',
									'label'           => __( 'Subtitle', 'collective-la-cabane' ),
									'name'            => 'subtitle',
									'aria-label'      => __( 'Subtitle', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the subtitle of the column', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_multi_column_second_row_columns',
								),
								array(
									'key'             => 'field_' . $key . '_multi_column_second_row_columns_text',
									'label'           => __( 'Text', 'collective-la-cabane' ),
									'name'            => 'text',
									'aria-label'      => __( 'Text', 'collective-la-cabane' ),
									'type'            => 'textarea',
									'rows'            => 4,
									'new_lines'       => 'br',
									'placeholder'     => __( 'Enter the text of the column', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_multi_column_second_row_columns',
								),
								array(
									'key'             => 'field_' . $key . '_multi_column_second_row_columns_link',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'link',
									'placeholder'     => __( 'Enter the link URL.', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_multi_column_second_row_columns',
								),
							),
						),
					),
				),
			),
		);
	}
}
