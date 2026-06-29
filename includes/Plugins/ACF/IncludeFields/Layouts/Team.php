<?php
/**
 * ACF layout: Team
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Team block layout.
 */
class Team {

	/**
	 * Returns the layout array for the Team block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_team',
			'name'       => 'team',
			'label'      => __( 'Team', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_team' ),
				array(
					'key'        => 'field_' . $key . '_team_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_team_content',
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'        => 'field_' . $key . '_team_content_members',
							'label'      => __( 'Members', 'collective-la-cabane' ),
							'name'       => 'members',
							'aria-label' => __( 'Members', 'collective-la-cabane' ),
							'type'       => 'repeater',
							'layout'     => 'block',
							'sub_fields' => array(
								array(
									'key'             => 'field_' . $key . '_team_content_members_name',
									'label'           => __( 'Name', 'collective-la-cabane' ),
									'name'            => 'name',
									'aria-label'      => __( 'Name', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the name of the member', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_team_content_members',
								),
								array(
									'key'             => 'field_' . $key . '_team_content_members_position',
									'label'           => __( 'Position', 'collective-la-cabane' ),
									'name'            => 'position',
									'aria-label'      => __( 'Position', 'collective-la-cabane' ),
									'type'            => 'text',
									'placeholder'     => __( 'Enter the position of the member', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_team_content_members',
								),
								array(
									'key'               => 'field_' . $key . '_team_content_members_image',
									'label'             => __( 'Image', 'collective-la-cabane' ),
									'name'              => 'image',
									'aria-label'        => __( 'Image', 'collective-la-cabane' ),
									'type'              => 'image',
									'return_format'     => 'id',
									'library'           => 'all',
									'allow_in_bindings' => 0,
									'preview_size'      => 'medium',
									'parent_repeater'   => 'field_' . $key . '_team_content_members',
								),
								array(
									'key'             => 'field_' . $key . '_team_content_members_linkedin',
									'label'           => __( 'LinkedIn', 'collective-la-cabane' ),
									'name'            => 'linkedin',
									'aria-label'      => __( 'LinkedIn', 'collective-la-cabane' ),
									'type'            => 'url',
									'placeholder'     => __( 'Enter the LinkedIn URL of the member', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_team_content_members',
								),
							),
						),
					),
				),
			),
		);
	}
}
