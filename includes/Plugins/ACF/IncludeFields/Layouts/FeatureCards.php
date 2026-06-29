<?php
/**
 * ACF layout: Feature Cards
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

/**
 * Feature cards grid block.
 */
class FeatureCards {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_feature_cards',
			'name'       => 'feature_cards',
			'label'      => __( 'Feature cards', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_feature_cards_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Grid of feature or offer cards, each with a star icon, title, short description and keyword line. Displays up to 4 cards in a responsive grid.', 'collective-la-cabane' ),
				),
				array(
					'key'        => 'field_' . $key . '_feature_cards_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_feature_cards_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading displayed above the card grid.', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_feature_cards_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Short paragraph below the title.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 3,
						),
						array(
							'key'          => 'field_' . $key . '_feature_cards_content_cards',
							'label'        => __( 'Cards', 'collective-la-cabane' ),
							'name'         => 'cards',
							'aria-label'   => __( 'Cards', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Add one card per feature or offer. Recommended: 4 cards for a balanced grid.', 'collective-la-cabane' ),
							'layout'       => 'block',
							'button_label' => __( 'Add card', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_feature_cards_content_cards_icon',
									'label'           => __( 'Icon', 'collective-la-cabane' ),
									'name'            => 'icon',
									'aria-label'      => __( 'Icon', 'collective-la-cabane' ),
									'type'            => 'select',
									'instructions'    => __( 'Decorative star icon at the top of the card.', 'collective-la-cabane' ),
									'choices'         => array(
										'star-teal.png'   => __( 'Teal star', 'collective-la-cabane' ),
										'star-blue.png'   => __( 'Blue star', 'collective-la-cabane' ),
										'star-yellow.png' => __( 'Yellow star', 'collective-la-cabane' ),
										'star-teal2.png'  => __( 'Teal star alt', 'collective-la-cabane' ),
									),
									'parent_repeater' => 'field_' . $key . '_feature_cards_content_cards',
								),
								array(
									'key'             => 'field_' . $key . '_feature_cards_content_cards_title',
									'label'           => __( 'Title', 'collective-la-cabane' ),
									'name'            => 'title',
									'aria-label'      => __( 'Title', 'collective-la-cabane' ),
									'type'            => 'text',
									'instructions'    => __( 'Card heading.', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_feature_cards_content_cards',
								),
								array(
									'key'             => 'field_' . $key . '_feature_cards_content_cards_text',
									'label'           => __( 'Text', 'collective-la-cabane' ),
									'name'            => 'text',
									'aria-label'      => __( 'Text', 'collective-la-cabane' ),
									'type'            => 'textarea',
									'instructions'    => __( 'Short description (1–2 sentences).', 'collective-la-cabane' ),
									'rows'            => 2,
									'parent_repeater' => 'field_' . $key . '_feature_cards_content_cards',
								),
								array(
									'key'             => 'field_' . $key . '_feature_cards_content_cards_meta',
									'label'           => __( 'Meta', 'collective-la-cabane' ),
									'name'            => 'meta',
									'aria-label'      => __( 'Meta', 'collective-la-cabane' ),
									'type'            => 'textarea',
									'instructions'    => __( 'Keywords or topics, separated by middle dots (·).', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
									'rows'            => 2,
									'parent_repeater' => 'field_' . $key . '_feature_cards_content_cards',
								),
							),
						),
					),
				),
			),
		);
	}
}
