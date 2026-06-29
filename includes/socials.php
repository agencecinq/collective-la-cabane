<?php
/**
 * Socials configuration
 *
 * Useful to define social media links and sharing options.
 *
 * @package CollectiveLaCabane
 */

return array(
	array(
		'id'          => 'facebook',
		'title'       => __( 'Facebook', 'collective-la-cabane' ),
		'placeholder' => 'https://facebook.com/artvandelay',
		'description' => __( 'Enter the Facebook URL here.', 'collective-la-cabane' ),
		'url'         => get_option( 'socials' )['facebook'] ?? '',
		'name'        => __( 'Share on Facebook', 'collective-la-cabane' ),
		'color'       => '#1877f2',
		'link'        => 'https://www.facebook.com/sharer.php?u=',
	),
	array(
		'id'          => 'instagram',
		'title'       => __( 'Instagram', 'collective-la-cabane' ),
		'placeholder' => 'https://instagram.com/artvandelay',
		'description' => __( 'Enter the Instagram URL here.', 'collective-la-cabane' ),
		'url'         => get_option( 'socials' )['instagram'] ?? '',
		'color'       => '#405de6',
	),
	array(
		'id'          => 'linkedin',
		'title'       => __( 'LinkedIn', 'collective-la-cabane' ),
		'placeholder' => 'https://linkedin.com/artvandelay',
		'description' => __( 'Enter the LinkedIn URL here.', 'collective-la-cabane' ),
		'url'         => get_option( 'socials' )['linkedin'] ?? '',
		'name'        => __( 'Share on LinkedIn', 'collective-la-cabane' ),
		'color'       => '#0a66c2',
		'link'        => 'https://www.linkedin.com/sharing/share-offsite/?url=',
	),
	array(
		'id'          => 'vimeo',
		'title'       => __( 'Vimeo', 'collective-la-cabane' ),
		'placeholder' => 'https://vimeo.com/artvandelay',
		'description' => __( 'Enter the Vimeo URL here.', 'collective-la-cabane' ),
		'url'         => get_option( 'socials' )['vimeo'] ?? '',
	),
	array(
		'id'          => 'x',
		'title'       => __( 'X (Twitter)', 'collective-la-cabane' ),
		'placeholder' => 'https://x.com/artvandelay',
		'description' => __( 'Enter the X URL here.', 'collective-la-cabane' ),
		'url'         => get_option( 'socials' )['x'] ?? '',
		'link'        => 'http://twitter.com/share?url=',
		'name'        => __( 'Share on X', 'collective-la-cabane' ),
	),
	array(
		'id'          => 'youtube',
		'title'       => __( 'YouTube', 'collective-la-cabane' ),
		'placeholder' => 'https://youtube.com/artvandelay',
		'description' => __( 'Enter the YouTube URL here.', 'collective-la-cabane' ),
		'url'         => get_option( 'socials' )['youtube'] ?? '',
		'color'       => '#ff0000',
	),
);
