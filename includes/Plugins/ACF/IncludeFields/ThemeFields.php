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
					array(
						'key'        => 'field_' . $key . '_theme_footer_tab',
						'label'      => __( 'Footer', 'collective-la-cabane' ),
						'name'       => 'footer_tab',
						'aria-label' => __( 'Footer', 'collective-la-cabane' ),
						'type'       => 'tab',
					),
					array(
						'key'        => 'field_' . $key . '_theme_footer',
						'label'      => __( 'Footer', 'collective-la-cabane' ),
						'name'       => 'footer',
						'aria-label' => __( 'Footer', 'collective-la-cabane' ),
						'type'       => 'group',
						'layout'     => 'block',
						'sub_fields' => array(
							array(
								'key'           => 'field_' . $key . '_footer_tagline',
								'label'         => __( 'Tagline', 'collective-la-cabane' ),
								'name'          => 'tagline',
								'aria-label'    => __( 'Tagline', 'collective-la-cabane' ),
								'type'          => 'textarea',
								'rows'          => 3,
								'default_value' => __(
									'A cultural, cooperative and experimental resource space, rooted in Marseille and its territory.',
									'collective-la-cabane'
								),
								'instructions'  => __( 'Short description displayed in the footer.', 'collective-la-cabane' ),
							),
							array(
								'key'           => 'field_' . $key . '_footer_email',
								'label'         => __( 'Contact email', 'collective-la-cabane' ),
								'name'          => 'email',
								'aria-label'    => __( 'Contact email', 'collective-la-cabane' ),
								'type'          => 'email',
								'default_value' => 'contact@collectivelacabane.fr',
								'instructions'  => __( 'Email address displayed in the footer.', 'collective-la-cabane' ),
							),
							array(
								'key'           => 'field_' . $key . '_footer_show_construction_notice',
								'label'         => __( 'Show construction notice', 'collective-la-cabane' ),
								'name'          => 'show_construction_notice',
								'aria-label'    => __( 'Show construction notice', 'collective-la-cabane' ),
								'type'          => 'true_false',
								'default_value' => 1,
								'ui'            => 1,
							),
							array(
								'key'               => 'field_' . $key . '_footer_construction_notice',
								'label'             => __( 'Construction notice', 'collective-la-cabane' ),
								'name'              => 'construction_notice',
								'aria-label'        => __( 'Construction notice', 'collective-la-cabane' ),
								'type'              => 'text',
								'default_value'     => __( 'Site under construction', 'collective-la-cabane' ),
								'conditional_logic' => array(
									array(
										array(
											'field'    => 'field_' . $key . '_footer_show_construction_notice',
											'operator' => '==',
											'value'    => '1',
										),
									),
								),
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
