<?php
/**
 * Archive Posts Fields
 *
 * Registers ACF field group for the posts archive (options: theme and archive-post).
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Service;

/**
 * Archive Posts Fields
 *
 * Loads advanced custom fields for the posts archive options.
 */
class ArchivePostsFields implements Service {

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
		$key = 'archive_posts';

		$location = array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'archive-post',
				),
			),
		);

		$fields = array(
			array(
				'key'        => 'field_' . $key,
				'label'      => __( 'Archive Posts', 'collective-la-cabane' ),
				'name'       => 'archive_posts',
				'aria-label' => __( 'Archive Posts', 'collective-la-cabane' ),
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
								'key'          => 'field_' . $key . '_hero_title',
								'label'        => __( 'Title', 'collective-la-cabane' ),
								'name'         => 'title',
								'aria-label'   => __( 'Title', 'collective-la-cabane' ),
								'type'         => 'text',
								'placeholder'  => __( 'Enter the title of the hero', 'collective-la-cabane' ),
								'instructions' => __( 'Main heading for the posts archive hero.', 'collective-la-cabane' ),
							),
							array(
								'key'          => 'field_' . $key . '_hero_intro',
								'label'        => __( 'Intro', 'collective-la-cabane' ),
								'name'         => 'intro',
								'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
								'type'         => 'textarea',
								'instructions' => __( 'Short paragraph below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
								'rows'         => 3,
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
					'title'    => __( 'Archive Posts', 'collective-la-cabane' ),
					'fields'   => $fields,
					'location' => $location,
				)
			);
		}
	}
}
