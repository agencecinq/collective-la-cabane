<?php
/**
 * Resource archive template file
 *
 * @package CollectiveLaCabane
 */

use CollectiveLaCabane\Models\ResourceArchive;
use Timber\Timber;

$templates = array( 'pages/resources-archive.html.twig' );
$data      = Timber::context();

$data['post'] = new ResourceArchive();

Timber::render( $templates, $data );
