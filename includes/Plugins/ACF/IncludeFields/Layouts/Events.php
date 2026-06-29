<?php
/**
 * ACF layout: Events
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

/**
 * Events list block.
 */
class Events {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_events',
			'name'       => 'events',
			'label'      => __( 'Events', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_events_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Highlight up to 3 upcoming events with a date badge, title and description. Content is entered manually (not synced with posts or a calendar).', 'collective-la-cabane' ),
				),
				array(
					'key'        => 'field_' . $key . '_events_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_events_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading (e.g. "Upcoming").', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_events_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Short paragraph below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 2,
						),
						array(
							'key'          => 'field_' . $key . '_events_content_link',
							'label'        => __( 'Link', 'collective-la-cabane' ),
							'name'         => 'link',
							'aria-label'   => __( 'Link', 'collective-la-cabane' ),
							'type'         => 'link',
							'instructions' => __( 'Button linking to the full agenda or news page.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'          => 'field_' . $key . '_events_content_events',
							'label'        => __( 'Events', 'collective-la-cabane' ),
							'name'         => 'events',
							'aria-label'   => __( 'Events', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Add up to 3 events. Day: number only (e.g. "12"). Month: abbreviated (e.g. "sept.").', 'collective-la-cabane' ),
							'layout'       => 'block',
							'max'          => 3,
							'button_label' => __( 'Add event', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_events_content_events_day',
									'label'           => __( 'Day', 'collective-la-cabane' ),
									'name'            => 'day',
									'aria-label'      => __( 'Day', 'collective-la-cabane' ),
									'type'            => 'text',
									'instructions'    => __( 'Day number displayed in the badge.', 'collective-la-cabane' ),
									'placeholder'     => '12',
									'parent_repeater' => 'field_' . $key . '_events_content_events',
								),
								array(
									'key'             => 'field_' . $key . '_events_content_events_month',
									'label'           => __( 'Month', 'collective-la-cabane' ),
									'name'            => 'month',
									'aria-label'      => __( 'Month', 'collective-la-cabane' ),
									'type'            => 'text',
									'instructions'    => __( 'Abbreviated month label below the day.', 'collective-la-cabane' ),
									'placeholder'     => 'sept.',
									'parent_repeater' => 'field_' . $key . '_events_content_events',
								),
								array(
									'key'             => 'field_' . $key . '_events_content_events_day_color',
									'label'           => __( 'Day color', 'collective-la-cabane' ),
									'name'            => 'day_color',
									'aria-label'      => __( 'Day color', 'collective-la-cabane' ),
									'type'            => 'select',
									'instructions'    => __( 'Color of the date badge.', 'collective-la-cabane' ),
									'choices'         => array(
										'teal' => __( 'Teal', 'collective-la-cabane' ),
										'sky'  => __( 'Sky', 'collective-la-cabane' ),
										'gold' => __( 'Gold', 'collective-la-cabane' ),
									),
									'default_value'   => 'teal',
									'parent_repeater' => 'field_' . $key . '_events_content_events',
								),
								array(
									'key'             => 'field_' . $key . '_events_content_events_title',
									'label'           => __( 'Title', 'collective-la-cabane' ),
									'name'            => 'title',
									'aria-label'      => __( 'Title', 'collective-la-cabane' ),
									'type'            => 'text',
									'instructions'    => __( 'Event name.', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_events_content_events',
								),
								array(
									'key'             => 'field_' . $key . '_events_content_events_text',
									'label'           => __( 'Text', 'collective-la-cabane' ),
									'name'            => 'text',
									'aria-label'      => __( 'Text', 'collective-la-cabane' ),
									'type'            => 'textarea',
									'instructions'    => __( 'Location, time or short description.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
									'rows'            => 2,
									'parent_repeater' => 'field_' . $key . '_events_content_events',
								),
							),
						),
					),
				),
			),
		);
	}
}
