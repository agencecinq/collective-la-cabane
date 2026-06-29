<?php
/**
 * ACF layout: ChildPagesByParent
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * ChildPagesByParent block layout.
 */
class ChildPagesByParent {

	/**
	 * Returns the layout array for the ChildPagesByParent block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(

			'key'        => 'layout_' . $key . '_child_pages_by_parent',
			'name'       => 'child_pages_by_parent',
			'label'      => __( 'Child Pages by Parent', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_child_pages_by_parent_message',
					'label'      => __( 'Message', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'Message', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Displays the child pages of the selected parent page. Hidden when the parent has no child pages.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_child_pages_by_parent' ),
				array(
					'key'        => 'field_' . $key . '_child_pages_by_parent_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_child_pages_by_parent_content',
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_child_pages_by_parent_content_parent_page',
							'label'         => __( 'Parent Page', 'collective-la-cabane' ),
							'name'          => 'parent_page',
							'aria-label'    => __( 'Parent Page', 'collective-la-cabane' ),
							'type'          => 'post_object',
							'post_type'     => 'page',
							'placeholder'   => __( 'Select the parent page', 'collective-la-cabane' ),
							'return_format' => 'id',
						),
						array(
							'key'           => 'field_' . $key . '_child_pages_by_parent_content_text',
							'label'         => __( 'Text', 'collective-la-cabane' ),
							'name'          => 'text',
							'aria-label'    => __( 'Text', 'collective-la-cabane' ),
							'instructions'  => __( 'Optional text shown below the parent page chips.', 'collective-la-cabane' ),
							'type'          => 'textarea',
							'rows'          => 4,
							'new_lines'     => 'br',
							'placeholder'   => __( 'Enter the text of the block', 'collective-la-cabane' ),
							'default_value' => '',
						),
					),
				),
			),
		);
	}
}
