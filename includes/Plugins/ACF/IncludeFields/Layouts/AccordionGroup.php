<?php
/**
 * ACF layout: AccordionGroup
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * AccordionGroup block layout.
 */
class AccordionGroup {

	/**
	 * Returns the layout array for the AccordionGroup block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_accordion_group',
			'name'       => 'accordion_group',
			'label'      => __( 'Accordion Group', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_accordion_group' ),
				AcfFieldHelpers::radius( $key . '_accordion_group' ),
				array(
					'key'        => 'field_' . $key . '_accordion_group_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_accordion_group_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_accordion_group_content_overline',
							'label'         => __( 'Overline', 'collective-la-cabane' ),
							'name'          => 'overline',
							'aria-label'    => __( 'Overline', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Overline of the block', 'collective-la-cabane' ),
							'instructions'  => __( 'Optional text shown above the main title.', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'           => 'field_' . $key . '_accordion_group_content_title',
							'label'         => __( 'Title', 'collective-la-cabane' ),
							'name'          => 'title',
							'aria-label'    => __( 'Title', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Title of the block', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'        => 'field_' . $key . '_accordion_group_content_contact',
							'label'      => __( 'Contact', 'collective-la-cabane' ),
							'name'       => 'contact',
							'aria-label' => __( 'Contact', 'collective-la-cabane' ),
							'type'       => 'group',
							'layout'     => 'block',
							'sub_fields' => array(

								array(
									'key'           => 'field_' . $key . '_accordion_group_content_contact_image',
									'label'         => __( 'Image', 'collective-la-cabane' ),
									'name'          => 'image',
									'aria-label'    => __( 'Image', 'collective-la-cabane' ),
									'instructions'  => __( 'Select or upload an image.', 'collective-la-cabane' ),
									'type'          => 'image',
									'return_format' => 'id',
								),
								array(
									'key'           => 'field_' . $key . '_accordion_group_content_contact_title',
									'label'         => __( 'Title', 'collective-la-cabane' ),
									'name'          => 'title',
									'aria-label'    => __( 'Title', 'collective-la-cabane' ),
									'type'          => 'text',
									'placeholder'   => __( 'Title of the contact', 'collective-la-cabane' ),
									'instructions'  => __( 'Contact name or title.', 'collective-la-cabane' ),
									'default_value' => '',
								),
								array(
									'key'           => 'field_' . $key . '_accordion_group_content_contact_text',
									'label'         => __( 'Text', 'collective-la-cabane' ),
									'name'          => 'text',
									'aria-label'    => __( 'Text', 'collective-la-cabane' ),
									'instructions'  => __( 'Short description or bio.', 'collective-la-cabane' ),
									'default_value' => '',
									'placeholder'   => __( 'Text of the contact', 'collective-la-cabane' ),
									'type'          => 'textarea',
									'rows'          => 2,
								),
								array(
									'key'          => 'field_' . $key . '_accordion_group_content_contact_link',
									'label'        => __( 'Link', 'collective-la-cabane' ),
									'name'         => 'link',
									'aria-label'   => __( 'Link', 'collective-la-cabane' ),
									'type'         => 'link',
									'instructions' => __( 'Enter the link URL.', 'collective-la-cabane' ),
								),
							),
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_accordion_group_tab_accordions',
					'label'      => __( 'Accordions', 'collective-la-cabane' ),
					'aria-label' => __( 'Accordions', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'          => 'field_' . $key . '_accordion_group_accordions',
					'label'        => __( 'Accordions', 'collective-la-cabane' ),
					'name'         => 'accordions',
					'aria-label'   => __( 'Accordions', 'collective-la-cabane' ),
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Add Accordion', 'collective-la-cabane' ),
					'sub_fields'   => array(
						array(
							'key'           => 'field_' . $key . '_accordion_group_accordions_header',
							'label'         => __( 'Header', 'collective-la-cabane' ),
							'name'          => 'header',
							'aria-label'    => __( 'Header', 'collective-la-cabane' ),
							'type'          => 'text',
							'placeholder'   => __( 'Enter the title of the accordion', 'collective-la-cabane' ),
							'default_value' => '',
						),
						array(
							'key'           => 'field_' . $key . '_accordion_group_accordions_content',
							'label'         => __( 'Content', 'collective-la-cabane' ),
							'name'          => 'content',
							'aria-label'    => __( 'Content', 'collective-la-cabane' ),
							'type'          => 'textarea',
							'new_lines'     => 'br',
							'rows'          => 4,
							'placeholder'   => __( 'Enter the content of the accordion', 'collective-la-cabane' ),
							'default_value' => '',
						),
					),
				),
			),
		);
	}
}
