<?php
/**
 * Resource category taxonomy archive
 *
 * @package CollectiveLaCabane
 */

use Timber\Timber;

$templates = array( 'pages/resources-archive.html.twig' );
$data      = Timber::context();

$data['post'] = $data['term'];

Timber::render( $templates, $data );
