<?php
/**
 * Collective La Cabane functions and definitions
 *
 * @package CollectiveLaCabane
 * @author CINQ <contact@agencecinq.com> (https://agencecinq.com)
 */

// Autoloader.
require_once get_template_directory() . '/vendor/autoload.php';

use Timber\{ Timber };

Timber::init();
// Set Timber template locations.
Timber::$locations = array( 'views', 'public' );

// Run the setup.
CollectiveLaCabane\Init::run_services();
