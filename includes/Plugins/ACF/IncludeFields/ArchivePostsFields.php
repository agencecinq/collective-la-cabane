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

		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_' . $key,
				'title'    => __( 'Archive Posts', 'collective-la-cabane' ),
				'fields'   => array(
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
										'instructions' => __( 'Main heading for the posts archive. HTML allowed for accent spans.', 'collective-la-cabane' ),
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
								'key'        => 'field_' . $key . '_newsletter',
								'label'      => __( 'Newsletter band', 'collective-la-cabane' ),
								'name'       => 'newsletter',
								'aria-label' => __( 'Newsletter band', 'collective-la-cabane' ),
								'type'       => 'group',
								'layout'     => 'block',
								'sub_fields' => array(
									array(
										'key'        => 'field_' . $key . '_newsletter_title',
										'label'      => __( 'Title', 'collective-la-cabane' ),
										'name'       => 'title',
										'aria-label' => __( 'Title', 'collective-la-cabane' ),
										'type'       => 'text',
									),
									array(
										'key'        => 'field_' . $key . '_newsletter_text',
										'label'      => __( 'Text', 'collective-la-cabane' ),
										'name'       => 'text',
										'aria-label' => __( 'Text', 'collective-la-cabane' ),
										'type'       => 'textarea',
										'rows'       => 2,
									),
									array(
										'key'          => 'field_' . $key . '_newsletter_button_label',
										'label'        => __( 'Button label', 'collective-la-cabane' ),
										'name'         => 'button_label',
										'aria-label'   => __( 'Button label', 'collective-la-cabane' ),
										'type'         => 'text',
										'instructions' => __( 'Subscribe button label.', 'collective-la-cabane' ),
									),
									array(
										'key'          => 'field_' . $key . '_newsletter_form_url',
										'label'        => __( 'Form action URL', 'collective-la-cabane' ),
										'name'         => 'form_url',
										'aria-label'   => __( 'Form action URL', 'collective-la-cabane' ),
										'type'         => 'url',
										'instructions' => __( 'Newsletter provider endpoint. Leave empty to hide the form.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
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
							'value'    => 'archive-post',
						),
					),
				),
			)
		);
	}
}
