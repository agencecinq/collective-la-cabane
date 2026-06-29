<?php // phpcs:ignore
/**
 * Blocks Fields
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Service;

/**
 * Clones Fields
 */
class ClonesFields implements Service {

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
		$key            = 'clones';
		$hide_on_screen = array();
		$location       = array();

		$fields = array(
			array(
				'key'          => 'field_' . $key . '_layout',
				'label'        => __( 'Layout', 'collective-la-cabane' ),
				'name'         => 'layout',
				'aria-label'   => __( 'Layout', 'collective-la-cabane' ),
				'type'         => 'group',
				'instructions' => __( 'Layout settings for the block.', 'collective-la-cabane' ),
				'layout'       => 'block',
				'sub_fields'   => array(
					array(
						'key'          => 'field_' . $key . '_layout_paddings',
						'label'        => __( 'Paddings', 'collective-la-cabane' ),
						'name'         => 'paddings',
						'aria-label'   => __( 'Paddings', 'collective-la-cabane' ),
						'type'         => 'group',
						'instructions' => __( 'Padding settings for the block on desktop. On mobile paddings are multiplied by 0.75.', 'collective-la-cabane' ) . '<br>' . __( "Don't forget to add extra padding on blocks that precede or follow by a rounded block.", 'collective-la-cabane' ),
						'layout'       => 'block',
						'sub_fields'   => array(
							array(
								'key'           => 'field_' . $key . '_layout_paddings_top',
								'label'         => __( 'Top', 'collective-la-cabane' ),
								'name'          => 'top',
								'aria-label'    => __( 'Top', 'collective-la-cabane' ),
								'type'          => 'number',
								'instructions'  => __( 'Top padding in pixels', 'collective-la-cabane' ),
								'default_value' => 80,
								'min'           => 0,
								'step'          => 1,
								'append'        => __( 'px', 'collective-la-cabane' ),
								'wrapper'       => array(
									'width' => 6 * 100 / 12,
								),
							),
							array(
								'key'           => 'field_' . $key . '_layout_paddings_bottom',
								'label'         => __( 'Bottom', 'collective-la-cabane' ),
								'name'          => 'bottom',
								'aria-label'    => __( 'Bottom', 'collective-la-cabane' ),
								'type'          => 'number',
								'instructions'  => __( 'Bottom padding in pixels', 'collective-la-cabane' ),
								'default_value' => 80,
								'min'           => 0,
								'step'          => 1,
								'append'        => __( 'px', 'collective-la-cabane' ),
								'wrapper'       => array(
									'width' => 6 * 100 / 12,
								),
							),
						),
					),
				),
			),
			array(
				'key'          => 'field_' . $key . '_media',
				'label'        => __( 'Media', 'collective-la-cabane' ),
				'name'         => 'media',
				'aria-label'   => __( 'Media', 'collective-la-cabane' ),
				'type'         => 'group',
				'instructions' => __( 'The video will take precedence over the image if both are filled.', 'collective-la-cabane' ),
				'layout'       => 'block',
				'sub_fields'   => array(
					array(
						'key'          => 'field_' . $key . '_media_video',
						'label'        => __( 'Video', 'collective-la-cabane' ),
						'name'         => 'video',
						'aria-label'   => __( 'Video', 'collective-la-cabane' ),
						'type'         => 'group',
						'instructions' => '',
						'layout'       => 'block',
						'wrapper'      => array(
							'width' => 6 * 100 / 12,
						),
						'sub_fields'   => array(
							array(
								'key'           => 'field_' . $key . '_media_video_file',
								'label'         => __( 'File', 'collective-la-cabane' ),
								'name'          => 'file',
								'aria-label'    => __( 'File', 'collective-la-cabane' ),
								'type'          => 'file',
								'instructions'  => __( 'Supported formats: mp4, mpeg, avi, ogv, webm, and 3gp.', 'collective-la-cabane' ),
								'return_format' => 'array',
								'library'       => 'all',
								'mime_types'    => 'mp4,mpeg,avi,ogv,webm,3gp',
							),
							array(
								'key'           => 'field_' . $key . '_media_video_poster',
								'label'         => __( 'Poster', 'collective-la-cabane' ),
								'name'          => 'poster',
								'aria-label'    => __( 'Poster', 'collective-la-cabane' ),
								'type'          => 'image',
								'instructions'  => __( 'Poster image for the video.', 'collective-la-cabane' ),
								'return_format' => 'array',
								'library'       => 'all',
								'preview_size'  => 'medium',
							),
						),
					),
					array(
						'key'          => 'field_' . $key . '_media_images',
						'label'        => __( 'Image', 'collective-la-cabane' ),
						'name'         => 'images',
						'aria-label'   => __( 'Image', 'collective-la-cabane' ),
						'type'         => 'group',
						'instructions' => __( 'If only one image is provided, it will be used for both desktop and mobile whatever the screen size. If both desktop and mobile images are provided, the desktop image will be used for screens larger than 1024px and the mobile image for screens smaller than 1024px.', 'collective-la-cabane' ),
						'layout'       => 'block',
						'wrapper'      => array(
							'width' => 6 * 100 / 12,
						),
						'sub_fields'   => array(
							array(
								'key'           => 'field_' . $key . '_media_images_0',
								'label'         => __( 'Mobile', 'collective-la-cabane' ),
								'name'          => 0,
								'aria-label'    => __( 'Mobile', 'collective-la-cabane' ),
								'type'          => 'image',
								'instructions'  => __( 'Mobile image for the block.', 'collective-la-cabane' ),
								'return_format' => 'id',
								'library'       => 'all',
								'preview_size'  => 'medium',
							),
							array(
								'key'           => 'field_' . $key . '_media_images_1',
								'label'         => __( 'Desktop', 'collective-la-cabane' ),
								'name'          => 1,
								'aria-label'    => __( 'Desktop', 'collective-la-cabane' ),
								'type'          => 'image',
								'instructions'  => __( 'Desktop image for the block.', 'collective-la-cabane' ),
								'return_format' => 'id',
								'library'       => 'all',
								'preview_size'  => 'medium',
							),
						),
					),
				),
			),
			array(
				'key'           => 'field_' . $key . '_heading',
				'label'         => __( 'Heading', 'collective-la-cabane' ),
				'name'          => 'heading',
				'aria-label'    => __( 'Heading', 'collective-la-cabane' ),
				'type'          => 'select',
				'instructions'  => __( 'Choose the heading level for the title of the block. It is important to use heading levels in a hierarchical way for accessibility and SEO reasons.', 'collective-la-cabane' ),
				'choices'       => array(
					'h1' => __( 'H1', 'collective-la-cabane' ),
					'h2' => __( 'H2', 'collective-la-cabane' ),
					'h3' => __( 'H3', 'collective-la-cabane' ),
				),
				'default_value' => 'h2',
				'return_format' => 'value',
			),
			array(
				'key'           => 'field_' . $key . '_style',
				'label'         => __( 'Title Style', 'collective-la-cabane' ),
				'name'          => 'title_style',
				'aria-label'    => __( 'Title Style', 'collective-la-cabane' ),
				'instructions'  => __( 'Visual style only; does not change the heading level.', 'collective-la-cabane' ),
				'type'          => 'select',
				'choices'       => array(
					'h1' => __( 'H1', 'collective-la-cabane' ),
					'h2' => __( 'H2', 'collective-la-cabane' ),
					'h3' => __( 'H3', 'collective-la-cabane' ),
					'h4' => __( 'H4', 'collective-la-cabane' ),
					'h5' => __( 'H5', 'collective-la-cabane' ),
				),
				'default_value' => 'h2',
				'return_format' => 'value',
			),
			array(
				'key'           => 'field_' . $key . '_text_alignment',
				'label'         => __( 'Text Alignment', 'collective-la-cabane' ),
				'name'          => 'text_alignment',
				'aria-label'    => __( 'Text Alignment', 'collective-la-cabane' ),
				'type'          => 'select',
				'instructions'  => __( 'Choose the text alignment for the block.', 'collective-la-cabane' ),
				'choices'       => array(
					'text-left'   => __( 'Left', 'collective-la-cabane' ),
					'text-center' => __( 'Center', 'collective-la-cabane' ),
					'text-right'  => __( 'Right', 'collective-la-cabane' ),
				),
				'default_value' => 'text-left',
				'return_format' => 'value',
			),
		);

		if ( function_exists( 'acf_add_local_field_group' ) ) {

			acf_add_local_field_group(
				array(
					'key'      => 'group_' . $key,
					'title'    => __( 'Clones Fields', 'collective-la-cabane' ),
					'fields'   => $fields,
					'location' => $location,
					'active'   => false,
				)
			);

		}
	}
}
