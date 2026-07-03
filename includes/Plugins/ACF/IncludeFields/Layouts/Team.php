<?php
/**
 * ACF layout: Team
 *
 * @package CollectiveLaCabane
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
				array(
					'key'        => 'field_' . $key . '_team_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Numbered section with team members and an optional partners logo grid.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_team' ),
				array(
					'key'          => 'field_' . $key . '_team_index',
					'label'        => __( 'Index number', 'collective-la-cabane' ),
					'name'         => 'index_number',
					'aria-label'   => __( 'Index number', 'collective-la-cabane' ),
					'type'         => 'text',
					'instructions' => __( 'Displayed before the title (e.g. 05).', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
					'placeholder'  => '05',
				),
				array(
					'key'        => 'field_' . $key . '_team_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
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
							'key'          => 'field_' . $key . '_team_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading (H2).', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_team_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Lead paragraph below the heading.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 3,
						),
						array(
							'key'          => 'field_' . $key . '_team_content_partners_heading',
							'label'        => __( 'Partners heading', 'collective-la-cabane' ),
							'name'         => 'partners_heading',
							'aria-label'   => __( 'Partners heading', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Heading displayed above the partners grid.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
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
						array(
							'key'          => 'field_' . $key . '_team_content_partners',
							'label'        => __( 'Partners', 'collective-la-cabane' ),
							'name'         => 'partners',
							'aria-label'   => __( 'Partners', 'collective-la-cabane' ),
							'type'         => 'repeater',
							'instructions' => __( 'Partner logos displayed in a grid below the team.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'layout'       => 'block',
							'button_label' => __( 'Add partner', 'collective-la-cabane' ),
							'sub_fields'   => array(
								array(
									'key'             => 'field_' . $key . '_team_content_partners_logo',
									'label'           => __( 'Logo', 'collective-la-cabane' ),
									'name'            => 'logo',
									'aria-label'      => __( 'Logo', 'collective-la-cabane' ),
									'type'            => 'image',
									'return_format'   => 'id',
									'preview_size'    => 'medium',
									'parent_repeater' => 'field_' . $key . '_team_content_partners',
								),
								array(
									'key'             => 'field_' . $key . '_team_content_partners_link',
									'label'           => __( 'Link', 'collective-la-cabane' ),
									'name'            => 'link',
									'aria-label'      => __( 'Link', 'collective-la-cabane' ),
									'type'            => 'url',
									'instructions'    => __( 'Optional link to the partner website.', 'collective-la-cabane' ),
									'parent_repeater' => 'field_' . $key . '_team_content_partners',
								),
							),
						),
					),
				),
			),
		);
	}
}
