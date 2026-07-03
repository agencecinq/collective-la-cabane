<?php
/**
 * Document Fields
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Post\Document;
use CollectiveLaCabane\Service;

/**
 * ACF fields for the document post type.
 */
class DocumentFields implements Service {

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
		$key = 'document';

		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_' . $key,
				'title'    => __( 'Document', 'collective-la-cabane' ),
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
						'instructions'  => __( 'PDF or document file to download.', 'collective-la-cabane' ),
						'return_format' => 'array',
						'library'       => 'all',
						'mime_types'    => 'pdf,doc,docx',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => Document::POST_TYPE,
						),
					),
				),
			)
		);
	}
}
