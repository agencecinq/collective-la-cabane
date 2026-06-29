<?php
/**
 * Theme Fields
 *
 * Registers ACF field group for the theme options page (Réglages > Thème).
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Service;

/**
 * Theme Fields
 *
 * Loads advanced custom fields for the theme options.
 */
class ThemeFields implements Service {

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
		$key = 'theme_fields';

		$location = array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'options-theme',
				),
			),
		);

		$fields = array(
			array(
				'key'        => 'field_' . $key . '_theme_tab',
				'label'      => __( 'Theme', 'collective-la-cabane' ),
				'name'       => 'theme_tab',
				'aria-label' => __( 'Theme', 'collective-la-cabane' ),
				'type'       => 'tab',
			),
			array(
				'key'        => 'field_' . $key . '_theme',
				'label'      => __( 'Theme', 'collective-la-cabane' ),
				'name'       => 'theme',
				'aria-label' => __( 'Theme', 'collective-la-cabane' ),
				'type'       => 'group',
				'layout'     => 'block',
				'sub_fields' => array(
					array(
						'key'        => 'field_' . $key . '_theme_404_tab',
						'label'      => __( '404', 'collective-la-cabane' ),
						'name'       => 'page_404_tab',
						'aria-label' => __( '404', 'collective-la-cabane' ),
						'type'       => 'tab',
					),
					array(
						'key'        => 'field_' . $key . '_theme_404',
						'label'      => '404',
						'name'       => '404',
						'aria-label' => '404',
						'type'       => 'group',
						'layout'     => 'block',
						'sub_fields' => array(
							array(
								'key'           => 'field_' . $key . '_404_image',
								'label'         => __( 'Image', 'collective-la-cabane' ),
								'name'          => 'image',
								'aria-label'    => __( 'Image', 'collective-la-cabane' ),
								'type'          => 'image',
								'return_format' => 'id',
								'preview_size'  => 'medium',
								'instructions'  => __( 'Select or upload an image for the 404 page.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							),
						),
					),
				),
			),
		);

		if ( function_exists( 'acf_add_local_field_group' ) ) {
			acf_add_local_field_group(
				array(
					'key'      => 'group_' . $key,
					'title'    => __( 'Theme Fields', 'collective-la-cabane' ),
					'fields'   => $fields,
					'location' => $location,
				)
			);
		}
	}
}
