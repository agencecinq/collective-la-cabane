<?php
/**
 * Resource archive fields
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Service;

/**
 * ACF fields for the resources archive (options page).
 */
class ResourceArchiveFields implements Service {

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
		$key = 'archive_resources';

		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_' . $key,
				'title'    => __( 'Resources archive', 'collective-la-cabane' ),
				'fields'   => array(
					array(
						'key'        => 'field_' . $key,
						'label'      => __( 'Resources archive', 'collective-la-cabane' ),
						'name'       => 'archive_resources',
						'aria-label' => __( 'Resources archive', 'collective-la-cabane' ),
						'type'       => 'group',
						'layout'     => 'block',
						'sub_fields' => array(
							array(
								'key'        => 'field_' . $key . '_hero',
								'label'      => __( 'Hero', 'collective-la-cabane' ),
								'name'       => 'hero',
								'aria-label' => __( 'Hero', 'collective-la-cabane' ),
								'type'       => 'group',
								'layout'     => 'block',
								'sub_fields' => array(
									array(
										'key'          => 'field_' . $key . '_hero_overline',
										'label'        => __( 'Overline', 'collective-la-cabane' ),
										'name'         => 'overline',
										'aria-label'   => __( 'Overline', 'collective-la-cabane' ),
										'type'         => 'text',
										'instructions' => __( 'Small label above the archive title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
									),
									array(
										'key'          => 'field_' . $key . '_hero_title',
										'label'        => __( 'Title', 'collective-la-cabane' ),
										'name'         => 'title',
										'aria-label'   => __( 'Title', 'collective-la-cabane' ),
										'type'         => 'wysiwyg',
										'toolbar'      => 'full',
										'media_upload' => 0,
										'instructions' => __( 'Main heading for the resources archive.', 'collective-la-cabane' ),
									),
									array(
										'key'          => 'field_' . $key . '_hero_intro',
										'label'        => __( 'Intro', 'collective-la-cabane' ),
										'name'         => 'intro',
										'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
										'type'         => 'textarea',
										'instructions' => __( 'Lead paragraph below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
										'rows'         => 3,
									),
									array(
										'key'           => 'field_' . $key . '_hero_show_star',
										'label'         => __( 'Decorative star', 'collective-la-cabane' ),
										'name'          => 'show_star',
										'aria-label'    => __( 'Decorative star', 'collective-la-cabane' ),
										'type'          => 'true_false',
										'ui'            => 1,
										'default_value' => 1,
									),
								),
							),
							array(
								'key'          => 'field_' . $key . '_footnote',
								'label'        => __( 'Footnote', 'collective-la-cabane' ),
								'name'         => 'footnote',
								'aria-label'   => __( 'Footnote', 'collective-la-cabane' ),
								'type'         => 'textarea',
								'instructions' => __( 'Optional note displayed below the category grid.', 'collective-la-cabane' ),
								'rows'         => 2,
							),
							array(
								'key'        => 'field_' . $key . '_cta',
								'label'      => __( 'Share a resource band', 'collective-la-cabane' ),
								'name'       => 'cta',
								'aria-label' => __( 'Share a resource band', 'collective-la-cabane' ),
								'type'       => 'group',
								'layout'     => 'block',
								'sub_fields' => array(
									array(
										'key'        => 'field_' . $key . '_cta_title',
										'label'      => __( 'Title', 'collective-la-cabane' ),
										'name'       => 'title',
										'aria-label' => __( 'Title', 'collective-la-cabane' ),
										'type'       => 'text',
									),
									array(
										'key'        => 'field_' . $key . '_cta_text',
										'label'      => __( 'Text', 'collective-la-cabane' ),
										'name'       => 'text',
										'aria-label' => __( 'Text', 'collective-la-cabane' ),
										'type'       => 'textarea',
										'rows'       => 3,
									),
									array(
										'key'          => 'field_' . $key . '_cta_discord_url',
										'label'        => __( 'Discord URL', 'collective-la-cabane' ),
										'name'         => 'discord_url',
										'aria-label'   => __( 'Discord URL', 'collective-la-cabane' ),
										'type'         => 'url',
										'instructions' => __( 'Link to the Discord server.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
									),
								),
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'archive-resource',
						),
					),
				),
			)
		);
	}
}
