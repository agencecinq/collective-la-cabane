<?php
/**
 * Front page
 *
 * @package CollectiveLaCabane
 * @author CINQ <contact@agencecinq.com> (https://agencecinq.com)
 */

use Timber\Timber;

$templates = array( 'pages/front-page.html.twig' );
$data      = Timber::context();

Timber::render( $templates, $data );
