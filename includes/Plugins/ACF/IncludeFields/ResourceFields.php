<?php
/**
 * Resource Fields
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Post\Resource;
use CollectiveLaCabane\Service;

/**
 * ACF fields for the resource post type.
 */
class ResourceFields implements Service {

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
		$key = 'resource';

		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_' . $key,
				'title'    => __( 'Resource', 'collective-la-cabane' ),
				'fields'   => array(
					array(
						'key'          => 'field_' . $key . '_icon',
						'label'        => __( 'Icon', 'collective-la-cabane' ),
						'name'         => 'icon',
						'aria-label'   => __( 'Icon', 'collective-la-cabane' ),
						'type'         => 'text',
						'instructions' => __( 'Emoji displayed before the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						'placeholder'  => '📄',
					),
					array(
						'key'           => 'field_' . $key . '_file',
						'label'         => __( 'File', 'collective-la-cabane' ),
						'name'          => 'file',
						'aria-label'    => __( 'File', 'collective-la-cabane' ),
						'type'          => 'file',
						'instructions'  => __( 'PDF or document file to download.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						'return_format' => 'array',
						'library'       => 'all',
						'mime_types'    => 'pdf,doc,docx',
					),
					array(
						'key'          => 'field_' . $key . '_external_url',
						'label'        => __( 'External URL', 'collective-la-cabane' ),
						'name'         => 'external_url',
						'aria-label'   => __( 'External URL', 'collective-la-cabane' ),
						'type'         => 'url',
						'instructions' => __( 'Link to an external resource. Used instead of the file when set.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => Resource::POST_TYPE,
						),
					),
				),
			)
		);
	}
}
