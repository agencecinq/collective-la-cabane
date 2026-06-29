<?php
/**
 * ACF layout: Presentation
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Presentation block layout.
 */
class Presentation {

	/**
	 * Returns the layout array for the Presentation block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_presentation',
			'name'       => 'presentation',
			'label'      => __( 'Presentation', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_presentation' ),
				AcfFieldHelpers::radius( $key . '_presentation' ),
				array(
					'key'        => 'field_' . $key . '_presentation_tab_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_presentation_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_presentation_content_breadcrumb',
							'label'         => __( 'Breadcrumb', 'collective-la-cabane' ),
							'name'          => 'breadcrumb',
							'aria-label'    => __( 'Breadcrumb', 'collective-la-cabane' ),
							'type'          => 'true_false',
							'default_value' => false,
							'instructions'  => __( 'Show the breadcrumb of the page.', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_presentation_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'placeholder'  => __( 'Enter the title of the content', 'collective-la-cabane' ),
							'instructions' => __( 'Will use the page title if not set.', 'collective-la-cabane' ),
						),
						array(
							'key'        => 'field_' . $key . '_presentation_content_heading',
							'label'      => __( 'Heading', 'collective-la-cabane' ),
							'name'       => 'heading',
							'aria-label' => __( 'Heading', 'collective-la-cabane' ),
							'type'       => 'clone',
							'clone'      => array( 'field_clones_heading' ),
							'layout'     => 'block',
							'display'    => 'seamless',
						),
						array(
							'key'         => 'field_' . $key . '_presentation_content_subtitle',
							'label'       => __( 'Subtitle', 'collective-la-cabane' ),
							'name'        => 'subtitle',
							'aria-label'  => __( 'Subtitle', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the subtitle of the content', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_presentation_content_text',
							'label'       => __( 'Text', 'collective-la-cabane' ),
							'name'        => 'text',
							'aria-label'  => __( 'Text', 'collective-la-cabane' ),
							'type'        => 'textarea',
							'rows'        => 4,
							'new_lines'   => 'br',
							'placeholder' => __( 'Enter the text of the content', 'collective-la-cabane' ),
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_presentation_tab_links',
					'label'      => __( 'Links', 'collective-la-cabane' ),
					'aria-label' => __( 'Links', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'          => 'field_' . $key . '_presentation_links',
					'label'        => __( 'Links', 'collective-la-cabane' ),
					'name'         => 'links',
					'aria-label'   => __( 'Links', 'collective-la-cabane' ),
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Add Link', 'collective-la-cabane' ),
					'sub_fields'   => array(
						array(
							'key'        => 'field_' . $key . '_presentation_links_link',
							'label'      => __( 'Link', 'collective-la-cabane' ),
							'name'       => 'link',
							'aria-label' => __( 'Link', 'collective-la-cabane' ),
							'type'       => 'link',
						),
					),
				),
				array(
					'key'        => 'field_' . $key . '_presentation_tab_items',
					'label'      => __( 'Items', 'collective-la-cabane' ),
					'aria-label' => __( 'Items', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'          => 'field_' . $key . '_presentation_items',
					'label'        => __( 'Items', 'collective-la-cabane' ),
					'name'         => 'items',
					'aria-label'   => __( 'Items', 'collective-la-cabane' ),
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __( 'Add Item', 'collective-la-cabane' ),
					'sub_fields'   => array(
						array(
							'key'             => 'field_' . $key . '_presentation_items_title',
							'label'           => __( 'Title', 'collective-la-cabane' ),
							'name'            => 'title',
							'aria-label'      => __( 'Title', 'collective-la-cabane' ),
							'type'            => 'text',
							'placeholder'     => __( 'Enter the title of the item', 'collective-la-cabane' ),
							'parent_repeater' => 'field_' . $key . '_presentation_items',
						),
						array(
							'key'             => 'field_' . $key . '_presentation_items_text',
							'label'           => __( 'Text', 'collective-la-cabane' ),
							'name'            => 'text',
							'aria-label'      => __( 'Text', 'collective-la-cabane' ),
							'type'            => 'textarea',
							'rows'            => 4,
							'new_lines'       => 'br',
							'placeholder'     => __( 'Enter the text of the item', 'collective-la-cabane' ),
							'parent_repeater' => 'field_' . $key . '_presentation_items',
						),
					),
				),
			),
		);
	}
}
