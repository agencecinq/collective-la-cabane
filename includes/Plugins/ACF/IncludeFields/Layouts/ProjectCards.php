<?php
/**
 * ACF layout: Project Cards
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;
use CollectiveLaCabane\Post\Project;
use CollectiveLaCabane\Taxonomy\ProjectType;

/**
 * Project cards grid block (Accompagnement mock section 04).
 */
class ProjectCards {

	/**
	 * Returns the layout array.
	 *
	 * @param string $key Field key prefix.
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_project_cards',
			'name'       => 'project_cards',
			'label'      => __( 'Project cards', 'collective-la-cabane' ),
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'        => 'field_' . $key . '_project_cards_message',
					'label'      => __( 'About this block', 'collective-la-cabane' ),
					'name'       => 'message',
					'aria-label' => __( 'About this block', 'collective-la-cabane' ),
					'type'       => 'message',
					'message'    => __( 'Numbered section with a grid of project cards from the Projects post type. Pick projects manually or leave empty to show the latest ones.', 'collective-la-cabane' ),
				),
				...AcfFieldHelpers::settings( $key . '_project_cards' ),
				array(
					'key'          => 'field_' . $key . '_project_cards_index',
					'label'        => __( 'Index number', 'collective-la-cabane' ),
					'name'         => 'index_number',
					'aria-label'   => __( 'Index number', 'collective-la-cabane' ),
					'type'         => 'text',
					'instructions' => __( 'Displayed before the title (e.g. 04).', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
					'placeholder'  => '04',
				),
				array(
					'key'        => 'field_' . $key . '_project_cards_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_project_cards_content',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'          => 'field_' . $key . '_project_cards_content_title',
							'label'        => __( 'Title', 'collective-la-cabane' ),
							'name'         => 'title',
							'aria-label'   => __( 'Title', 'collective-la-cabane' ),
							'type'         => 'text',
							'instructions' => __( 'Section heading (H2).', 'collective-la-cabane' ),
						),
						array(
							'key'          => 'field_' . $key . '_project_cards_content_intro',
							'label'        => __( 'Intro', 'collective-la-cabane' ),
							'name'         => 'intro',
							'aria-label'   => __( 'Intro', 'collective-la-cabane' ),
							'type'         => 'textarea',
							'instructions' => __( 'Lead paragraph below the heading.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
							'rows'         => 3,
						),
						array(
							'key'          => 'field_' . $key . '_project_cards_content_link',
							'label'        => __( 'Link', 'collective-la-cabane' ),
							'name'         => 'link',
							'aria-label'   => __( 'Link', 'collective-la-cabane' ),
							'type'         => 'link',
							'instructions' => __( 'Button linking to the projects archive.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'           => 'field_' . $key . '_project_cards_content_project_type',
							'label'         => __( 'Project type', 'collective-la-cabane' ),
							'name'          => 'project_type',
							'aria-label'    => __( 'Project type', 'collective-la-cabane' ),
							'type'          => 'taxonomy',
							'taxonomy'      => ProjectType::TAXONOMY,
							'field_type'    => 'select',
							'allow_null'    => 1,
							'return_format' => 'id',
							'instructions'  => __( 'Filter automatic selection by project type. Ignored when projects are picked manually.', 'collective-la-cabane' ) . ' <em>(' . __( 'Optional', 'collective-la-cabane' ) . ')</em>.',
						),
						array(
							'key'           => 'field_' . $key . '_project_cards_content_projects',
							'label'         => __( 'Projects', 'collective-la-cabane' ),
							'name'          => 'projects',
							'aria-label'    => __( 'Projects', 'collective-la-cabane' ),
							'type'          => 'relationship',
							'instructions'  => __( 'Pick up to 12 projects. Leave empty to display the latest projects automatically.', 'collective-la-cabane' ),
							'post_type'     => array( Project::POST_TYPE ),
							'filters'       => array( 'search', 'taxonomy' ),
							'return_format' => 'id',
							'min'           => 0,
							'max'           => 12,
						),
						array(
							'key'           => 'field_' . $key . '_project_cards_content_limit',
							'label'         => __( 'Limit', 'collective-la-cabane' ),
							'name'          => 'limit',
							'aria-label'    => __( 'Limit', 'collective-la-cabane' ),
							'type'          => 'number',
							'instructions'  => __( 'Maximum number of projects when using automatic selection.', 'collective-la-cabane' ),
							'default_value' => 3,
							'min'           => 1,
							'max'           => 12,
							'step'          => 1,
						),
					),
				),
			),
		);
	}
}
