<?php
/**
 * ACF layout: Contact
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Contact block layout.
 */
class Contact {

	/**
	 * Returns the layout array for the Contact block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_contact',
			'name'       => 'contact',
			'label'      => __( 'Contact us', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_contact' ),
				...AcfFieldHelpers::media( $key . '_contact' ),
				array(
					'key'        => 'field_' . $key . '_contact_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_contact_content',
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_contact_content_image',
							'label'         => __( 'Image', 'collective-la-cabane' ),
							'name'          => 'image',
							'aria-label'    => __( 'Image', 'collective-la-cabane' ),
							'type'          => 'image',
							'return_format' => 'id',
						),
						array(
							'key'         => 'field_' . $key . '_contact_content_title',
							'label'       => __( 'Title', 'collective-la-cabane' ),
							'name'        => 'title',
							'aria-label'  => __( 'Title', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the title', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_contact_content_text',
							'label'       => __( 'Text', 'collective-la-cabane' ),
							'name'        => 'text',
							'aria-label'  => __( 'Text', 'collective-la-cabane' ),
							'type'        => 'textarea',
							'rows'        => 4,
							'new_lines'   => 'br',
							'placeholder' => __( 'Enter the text', 'collective-la-cabane' ),
						),
						array(
							'key'        => 'field_' . $key . '_contact_content_link',
							'label'      => __( 'Link', 'collective-la-cabane' ),
							'name'       => 'link',
							'aria-label' => __( 'Link', 'collective-la-cabane' ),
							'type'       => 'link',
						),
					),
				),
			),
		);
	}
}
