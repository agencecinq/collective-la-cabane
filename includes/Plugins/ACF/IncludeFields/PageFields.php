<?php
/**
 * Page Fields
 *
 * Registers ACF field group for default page header content.
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Service;

/**
 * Page Fields
 *
 * Loads advanced custom fields for all pages (default intro section).
 */
class PageFields implements Service {

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'acf/include_fields', array( $this, 'fields' ) );
	}

	/**
	 * Registers the field group.
	 *
	 * @return void
	 */
	public function fields(): void {
		$key      = 'page';
		$location = array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'page',
				),
				array(
					'param'    => 'page_type',
					'operator' => '!=',
					'value'    => 'front_page',
				),
			),
		);

		$fields = array(
			array(
				'key'        => 'field_' . $key . '_header_tab',
				'label'      => __( 'Page header', 'collective-la-cabane' ),
				'name'       => 'page_header_tab',
				'aria-label' => __( 'Page header', 'collective-la-cabane' ),
				'type'       => 'tab',
			),
			array(
				'key'          => 'field_' . $key . '_header',
				'label'        => __( 'Page header', 'collective-la-cabane' ),
				'name'         => 'page_header',
				'aria-label'   => __( 'Page header', 'collective-la-cabane' ),
				'type'         => 'group',
				'layout'       => 'block',
				'instructions' => __( 'Default intro shown at the top of the page (before blocks).', 'collective-la-cabane' ),
				'sub_fields'   => array(
					array(
						'key'          => 'field_' . $key . '_header_overline',
						'label'        => __( 'Overline', 'collective-la-cabane' ),
						'name'         => 'overline',
						'aria-label'   => __( 'Overline', 'collective-la-cabane' ),
						'type'         => 'text',
						'placeholder'  => __( 'Section label above the title', 'collective-la-cabane' ),
						'instructions' => __( 'Small label above the page title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional.', 'collective-la-cabane' ) . ')</em>',
					),
					array(
						'key'          => 'field_' . $key . '_header_title',
						'label'        => __( 'Title', 'collective-la-cabane' ),
						'name'         => 'title',
						'aria-label'   => __( 'Title', 'collective-la-cabane' ),
						'type'         => 'wysiwyg',
						'toolbar'      => 'full',
						'media_upload' => 0,
						'rows'         => 3,
						'instructions' => __( 'Main heading (H1). Expand the toolbar (second row) to apply a theme text color.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional.', 'collective-la-cabane' ) . ')</em> ' . __( 'Falls back to the WordPress page title when empty.', 'collective-la-cabane' ),
					),
					array(
						'key'           => 'field_' . $key . '_header_show_star',
						'label'         => __( 'Decorative star', 'collective-la-cabane' ),
						'name'          => 'show_star',
						'aria-label'    => __( 'Decorative star', 'collective-la-cabane' ),
						'type'          => 'true_false',
						'default_value' => 1,
						'ui'            => 1,
						'instructions'  => __( 'Show the floating star in the page header.', 'collective-la-cabane' ),
					),
				),
			),
		);

		if ( function_exists( 'acf_add_local_field_group' ) ) {
			acf_add_local_field_group(
				array(
					'key'        => 'group_' . $key,
					'title'      => __( 'Page Fields', 'collective-la-cabane' ),
					'fields'     => $fields,
					'location'   => $location,
					'menu_order' => 0,
				)
			);
		}
	}
}
