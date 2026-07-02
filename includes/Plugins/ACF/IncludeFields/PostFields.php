<?php // phpcs:ignore
/**
 * Post Fields
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Service;

/**
 * Post Fields
 */
class PostFields implements Service {

	/**
	 * Group field name for post details.
	 */
	public const GENERAL_GROUP = 'general';

	/**
	 * Meta key for the optional event date subfield (used in category listings).
	 */
	public const EVENT_DATE_META_KEY = 'general_event_date';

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
	public function fields() {
		$key            = 'post';
		$hide_on_screen = array();
		$location       = array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'post',
				),
			),
		);

		$fields = array(
			array(
				'key'        => 'field_' . $key . '_general_tab',
				'label'      => __( 'General', 'collective-la-cabane' ),
				'name'       => 'general',
				'aria-label' => __( 'General', 'collective-la-cabane' ),
				'type'       => 'tab',
			),
			array(
				'key'        => 'field_' . $key . '_general',
				'label'      => __( 'General', 'collective-la-cabane' ),
				'name'       => 'general',
				'aria-label' => __( 'General', 'collective-la-cabane' ),
				'type'       => 'group',
				'layout'     => 'block',
				'sub_fields' => array(
					array(
						'key'          => 'field_' . $key . '_general_subtitle',
						'label'        => __( 'Subtitle', 'collective-la-cabane' ),
						'name'         => 'subtitle',
						'aria-label'   => __( 'Subtitle', 'collective-la-cabane' ),
						'type'         => 'text',
						'placeholder'  => __( 'Enter the subtitle of the post', 'collective-la-cabane' ),
						'instructions' => __( 'Short post subtitle.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional.', 'collective-la-cabane' ) . ')</em>',
					),
					array(
						'key'            => 'field_' . $key . '_general_event_date',
						'label'          => __( 'Event date', 'collective-la-cabane' ),
						'name'           => 'event_date',
						'aria-label'     => __( 'Event date', 'collective-la-cabane' ),
						'type'           => 'date_picker',
						'instructions'   => __( 'Used for the date badge and sorting in category listings (e.g. Events).', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						'display_format' => 'd/m/Y',
						'return_format'  => 'Ymd',
						'first_day'      => 1,
					),
					array(
						'key'           => 'field_' . $key . '_general_color',
						'label'         => __( 'Color', 'collective-la-cabane' ),
						'name'          => 'color',
						'aria-label'    => __( 'Color', 'collective-la-cabane' ),
						'type'          => 'select',
						'instructions'  => __( 'Accent color for the date badge in listing cards.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						'choices'       => array(
							'text-teal' => __( 'Teal', 'collective-la-cabane' ),
							'text-sky'  => __( 'Sky', 'collective-la-cabane' ),
							'text-gold' => __( 'Gold', 'collective-la-cabane' ),
						),
						'default_value' => 'text-teal',
					),
					array(
						'key'        => 'field_' . $key . '_general_learn_more',
						'label'      => __( 'Learn more', 'collective-la-cabane' ),
						'name'       => 'learn_more',
						'aria-label' => __( 'Learn more', 'collective-la-cabane' ),
						'type'       => 'group',
						'layout'     => 'block',
						'sub_fields' => array(
							array(
								'key'          => 'field_' . $key . '_general_learn_more_title',
								'label'        => __( 'Title', 'collective-la-cabane' ),
								'name'         => 'title',
								'aria-label'   => __( 'Title', 'collective-la-cabane' ),
								'type'         => 'text',
								'placeholder'  => __( 'Enter the title of the learn more', 'collective-la-cabane' ),
								'instructions' => __( 'The title of the learn more.', 'collective-la-cabane' ),
							),
							array(
								'key'          => 'field_' . $key . '_general_learn_more_text',
								'label'        => __( 'Text', 'collective-la-cabane' ),
								'name'         => 'text',
								'aria-label'   => __( 'Text', 'collective-la-cabane' ),
								'type'         => 'text',
								'placeholder'  => __( 'Enter the text of the learn more', 'collective-la-cabane' ),
								'instructions' => __( 'The text of the learn more.', 'collective-la-cabane' ),
							),
						),
					),
				),
			),
		);

		if ( function_exists( 'acf_add_local_field_group' ) ) {

			acf_add_local_field_group(
				array(
					'key'            => 'group_' . $key,
					'title'          => __( 'Post Fields', 'collective-la-cabane' ),
					'fields'         => $fields,
					'location'       => $location,
					'hide_on_screen' => $hide_on_screen,
				)
			);

		}
	}
}
