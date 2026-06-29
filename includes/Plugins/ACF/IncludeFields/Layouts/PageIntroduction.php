<?php
/**
 * ACF layout: Page Introduction
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Page Introduction block layout (intro section with text + media).
 */
class PageIntroduction {

	/**
	 * Returns the layout array for the Page Introduction block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_page_introduction',
			'name'       => 'page_introduction',
			'label'      => __( 'Page Introduction', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_page_introduction' ),
				AcfFieldHelpers::radius( $key . '_page_introduction' ),
				...AcfFieldHelpers::media( $key . '_page_introduction' ),
				array(
					'key'        => 'field_' . $key . '_page_introduction_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_page_introduction_content',
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_page_introduction_content_breadcrumb',
							'label'         => __( 'Breadcrumb', 'collective-la-cabane' ),
							'name'          => 'breadcrumb',
							'aria-label'    => __( 'Breadcrumb', 'collective-la-cabane' ),
							'type'          => 'true_false',
							'default_value' => false,
							'instructions'  => __( 'Show the breadcrumb of the page.', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_page_introduction_content_title',
							'label'       => __( 'Title', 'collective-la-cabane' ),
							'name'        => 'title',
							'aria-label'  => __( 'Title', 'collective-la-cabane' ),
							'type'        => 'text',
							'placeholder' => __( 'Enter the title of the block', 'collective-la-cabane' ),
						),
						array(
							'key'         => 'field_' . $key . '_page_introduction_content_text',
							'label'       => __( 'Text', 'collective-la-cabane' ),
							'name'        => 'text',
							'aria-label'  => __( 'Text', 'collective-la-cabane' ),
							'type'        => 'textarea',
							'rows'        => 4,
							'new_lines'   => 'br',
							'placeholder' => __( 'Enter the text of the block', 'collective-la-cabane' ),
						),
					),
				),
			),
		);
	}
}
