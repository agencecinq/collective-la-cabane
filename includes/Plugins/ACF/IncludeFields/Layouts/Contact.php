<?php
/**
 * ACF layout: Contact
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields/Layouts
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\AcfFieldHelpers;

/**
 * Contact page section with form and sidebar info cards.
 */
class Contact {

	/**
	 * Returns the layout array for the Contact block.
	 *
	 * @param string $key The field key prefix (e.g. 'blocks' or 'archive_posts').
	 * @return array<string, mixed>
	 */
	public static function get_layout( string $key ): array {
		return array(
			'key'        => 'layout_' . $key . '_contact',
			'name'       => 'contact',
			'label'      => __( 'Contact', 'collective-la-cabane' ),
			'display'    => 'block',
			'max'        => 1,
			'sub_fields' => array(
				...AcfFieldHelpers::settings( $key . '_contact' ),
				array(
					'key'        => 'field_' . $key . '_contact_content_tab',
					'label'      => __( 'Content', 'collective-la-cabane' ),
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'tab',
				),
				array(
					'key'        => 'field_' . $key . '_contact_content',
					'name'       => 'content',
					'aria-label' => __( 'Content', 'collective-la-cabane' ),
					'type'       => 'group',
					'layout'     => 'block',
					'sub_fields' => array(
						array(
							'key'           => 'field_' . $key . '_contact_content_form',
							'label'         => __( 'Form', 'collective-la-cabane' ),
							'name'          => 'form',
							'aria-label'    => __( 'Form', 'collective-la-cabane' ),
							'type'          => 'post_object',
							'post_type'     => 'wpcf7_contact_form',
							'return_format' => 'id',
							'multiple'      => 0,
							'allow_null'    => 0,
							'instructions'  => __( 'Contact Form 7 form displayed on the left.', 'collective-la-cabane' ),
						),
						array(
							'key'        => 'field_' . $key . '_contact_content_info',
							'label'      => __( 'Contact details card', 'collective-la-cabane' ),
							'name'       => 'info',
							'aria-label' => __( 'Contact details card', 'collective-la-cabane' ),
							'type'       => 'group',
							'layout'     => 'block',
							'sub_fields' => array(
								array(
									'key'           => 'field_' . $key . '_contact_content_info_title',
									'label'         => __( 'Title', 'collective-la-cabane' ),
									'name'          => 'title',
									'aria-label'    => __( 'Title', 'collective-la-cabane' ),
									'type'          => 'text',
									'default_value' => __( 'Get in touch', 'collective-la-cabane' ),
								),
								array(
									'key'          => 'field_' . $key . '_contact_content_info_email',
									'label'        => __( 'Email', 'collective-la-cabane' ),
									'name'         => 'email',
									'aria-label'   => __( 'Email', 'collective-la-cabane' ),
									'type'         => 'email',
									'instructions' => __( 'Optional. Falls back to the theme footer email when empty.', 'collective-la-cabane' ),
								),
								array(
									'key'           => 'field_' . $key . '_contact_content_info_location',
									'label'         => __( 'Location', 'collective-la-cabane' ),
									'name'          => 'location',
									'aria-label'    => __( 'Location', 'collective-la-cabane' ),
									'type'          => 'text',
									'default_value' => __( 'Marseille & its territory', 'collective-la-cabane' ),
								),
							),
						),
						array(
							'key'        => 'field_' . $key . '_contact_content_discord',
							'label'      => __( 'Discord card', 'collective-la-cabane' ),
							'name'       => 'discord',
							'aria-label' => __( 'Discord card', 'collective-la-cabane' ),
							'type'       => 'group',
							'layout'     => 'block',
							'sub_fields' => array(
								array(
									'key'           => 'field_' . $key . '_contact_content_discord_title',
									'label'         => __( 'Title', 'collective-la-cabane' ),
									'name'          => 'title',
									'aria-label'    => __( 'Title', 'collective-la-cabane' ),
									'type'          => 'text',
									'default_value' => __( 'Prefer a direct chat?', 'collective-la-cabane' ),
								),
								array(
									'key'           => 'field_' . $key . '_contact_content_discord_text',
									'label'         => __( 'Text', 'collective-la-cabane' ),
									'name'          => 'text',
									'aria-label'    => __( 'Text', 'collective-la-cabane' ),
									'type'          => 'textarea',
									'rows'          => 2,
									'default_value' => __( 'Join the conversation on our Discord server.', 'collective-la-cabane' ),
								),
								array(
									'key'          => 'field_' . $key . '_contact_content_discord_link',
									'label'        => __( 'Discord link', 'collective-la-cabane' ),
									'name'         => 'link',
									'aria-label'   => __( 'Discord link', 'collective-la-cabane' ),
									'type'         => 'link',
									'instructions' => __( 'Optional. Button is hidden when the URL is empty.', 'collective-la-cabane' ),
								),
							),
						),
					),
				),
			),
		);
	}
}
