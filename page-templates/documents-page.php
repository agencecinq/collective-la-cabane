<?php
/**
 * Template Name: Documents
 *
 * @package CollectiveLaCabane
 */

use Timber\Timber;

$templates         = array( 'pages/documents-page.html.twig' );
$data              = Timber::context();
$data['documents'] = Timber::get_posts(
	array(
		'post_type'      => 'document',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	)
);

Timber::render( $templates, $data );
