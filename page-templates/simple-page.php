<?php
/**
 * Template Name: Simple
 *
 * Page header, then the page content as rich text (legal pages, privacy policy).
 *
 * @package CollectiveLaCabane
 */

use Timber\Timber;

$templates = array( 'pages/simple-page.html.twig' );
$data      = Timber::context();

Timber::render( $templates, $data );
