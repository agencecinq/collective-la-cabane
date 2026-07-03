<?php
/**
 * Documents page Fields
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Service;

/**
 * ACF fields for the Documents page template.
 */
class DocumentsPageFields implements Service {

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
		$key = 'documents_page';

		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_' . $key,
				'title'    => __( 'Documents page', 'collective-la-cabane' ),
				'fields'   => array(
					array(
						'key'          => 'field_' . $key . '_footnote',
						'label'        => __( 'Footnote', 'collective-la-cabane' ),
						'name'         => 'documents_footnote',
						'aria-label'   => __( 'Footnote', 'collective-la-cabane' ),
						'type'         => 'textarea',
						'instructions' => __( 'Optional note displayed below the documents list.', 'collective-la-cabane' ),
						'rows'         => 2,
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'page_template',
							'operator' => '==',
							'value'    => 'page-templates/documents-page.php',
						),
					),
				),
			)
		);
	}
}
