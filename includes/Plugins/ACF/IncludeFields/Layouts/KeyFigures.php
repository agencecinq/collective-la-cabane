<?php
/**
 * ACF layout: KeyFigures
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * KeyFigures block layout.
 */
class KeyFigures {

	/**
	 * Returns the layout array for the KeyFigures block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_key_figures',
			'name'       => 'key_figures',
			'label'      => __( 'Key Figures', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_key_figures' ),
				...AcfFieldHelpers::media( $key . '_key_figures' ),
				array(
					'key'        => 'field_' . $key . '_key_figures_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_key_figures_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_key_figures_content_layout',
							'label'         => __( 'Layout', 'collective-la-cabane' ),
							'name'          => 'layout',
							'aria-label'    => __( 'Layout', 'collective-la-cabane' ),
							'type'          => 'select',
							'choices'       => array(
								'full'   => __( 'Full', 'collective-la-cabane' ),
								'column' => __( 'Column', 'collective-la-cabane' ),
							),
							'default_value' => 'full',
							'return_format' => 'value',
						),
						array(
							'key'         => 'field_' . $key . '_key_figures_content_overline',
							'label'       => __( 'Overline', 'collective-la-cabane' ),
							'name'        => 'overline',
							'aria-label'  => __( 'Overline', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the overline of the block', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_key_figures_content_title',
							'label'       => __( 'Title', 'collective-la-cabane' ),
							'name'        => 'title',
							'aria-label'  => __( 'Title', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the title of the block', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_key_figures_content_text',
							'label'       => __( 'Text', 'collective-la-cabane' ),
							'name'        => 'text',
							'aria-label'  => __( 'Text', 'collective-la-cabane' ),
							'new_lines'   => 'br',
							'type'        => 'textarea',
							'rows'        => 4,
							'placeholder' => __( 'Enter the text of the block', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_key_figures_content_link',
							'label'       => __( 'Link', 'collective-la-cabane' ),
							'name'        => 'link',
							'aria-label'  => __( 'Link', 'collective-la-cabane' ),
							'type'        => 'link',
							'placeholder' => __( 'Enter the URL of the link', 'collective-la-cabane' ),
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_key_figures_tab_figures',
					'label'      => __( 'Figures', 'collective-la-cabane' ),
					'aria-label' => __( 'Figures', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_key_figures_items',
					'label'      => __( 'Items', 'collective-la-cabane' ),
					'name'       => 'items',
					'aria-label' => __( 'Items', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'         => 'field_' . $key . '_key_figures_items_label',
							'label'       => __( 'Label', 'collective-la-cabane' ),
							'name'        => 'label',
							'aria-label'  => __( 'Label', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the label of the figures', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_key_figures_items_figures',
							'label'        => __( 'Figures', 'collective-la-cabane' ),
							'name'         => 'figures',
							'aria-label'   => __( 'Figures', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'max'          => 4,
							'button_label' => __( 'Add Figure', 'collective-la-cabane' ),
							'layout'       => 'block',
							'instructions' => __( 'Add up to 4 figures.', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_key_figures_items_figures_overline',
									'label'           => __( 'Overline', 'collective-la-cabane' ),
									'name'            => 'overline',
									'aria-label'      => __( 'Overline', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the overline of the figure', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_key_figures_items_figures',
								),
								array(
									'key'             => 'field_' . $key . '_key_figures_items_figures_content',
									'label'           => __( 'Content', 'collective-la-cabane' ),
									'name'            => 'content',
									'aria-label'      => __( 'Content', 'collective-la-cabane' ),
									'type'            => 'group',
									'layout'          => 'block',
									'parent_repeater' => 'field_' . $key . '_key_figures_items_figures',
									'sub_fields'      => array(
										array(
											'key'         => 'field_' . $key . '_key_figures_items_figures_content_overline',
											'label'       => __( 'Overline', 'collective-la-cabane' ),
											'name'        => 'overline',
											'aria-label'  => __( 'Overline', 'collective-la-cabane' ),
											'type'        => 'text',
											'placeholder' => __( 'Enter the overline of the figure', 'collective-la-cabane' ),
										),
										array(
											'key'         => 'field_' . $key . '_key_figures_items_figures_content_value',
											'label'       => __( 'Value', 'collective-la-cabane' ),
											'name'        => 'value',
											'aria-label'  => __( 'Value', 'collective-la-cabane' ),
											'type'        => 'number',
											'placeholder' => __( 'Enter the value of the figure', 'collective-la-cabane' ),
											'wrapper'     => array(
												'width' => 8 * 100 / 12,
											),
										),
										array(
											'key'         => 'field_' . $key . '_key_figures_items_figures_content_unit',
											'label'       => __( 'Unit', 'collective-la-cabane' ),
											'name'        => 'unit',
											'aria-label'  => __( 'Unit', 'collective-la-cabane' ),
											'type'        => 'text',
											'placeholder' => __( 'Enter the unit of the figure', 'collective-la-cabane' ),
											'default_value' => __( '%', 'collective-la-cabane' ),
											'wrapper'     => array(
												'width' => 4 * 100 / 12,
											),
										),
										array(
											'key'         => 'field_' . $key . '_key_figures_items_figures_content_description',
											'label'       => __( 'Description', 'collective-la-cabane' ),
											'name'        => 'description',
											'aria-label'  => __( 'Description', 'collective-la-cabane' ),
											'type'        => 'textarea',
											'rows'        => 2,
											'new_lines'   => 'br',
											'placeholder' => __( 'Enter the description of the figure', 'collective-la-cabane' ),
										),
									),
								),
								array(
									'key'             => 'field_' . $key . '_key_figures_items_figures_text',
									'label'           => __( 'Text', 'collective-la-cabane' ),
									'name'            => 'text',
									'aria-label'      => __( 'Text', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the text of the figure', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_key_figures_items_figures',
								),
							),
						),
					),
				),
			),
		);
	}
}
