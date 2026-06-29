<?php
/**
 * Page template file
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Page
 */

use Timber\{ Timber };

$data      = Timber::context();
$templates = array( 'index.html.twig' );

Timber::render( $templates, $data );
