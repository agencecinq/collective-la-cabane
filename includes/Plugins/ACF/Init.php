<?php
/**
 * ACF Init
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF
 * @author CINQ <contact@agencecinq.com> (https://agencecinq.com)
 */

namespace CollectiveLaCabane\Plugins\ACF;

use CollectiveLaCabane\Service;

/**
 * ACF Init
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF
 * @author CINQ <contact@agencecinq.com> (https://agencecinq.com)
 */
class Init implements Service {

	/**
	 * Runs the initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'acf/init', array( $this, 'add_options_pages' ) );
	}


	/**
	 * Adds the options pages.
	 *
	 * @return void
	 */
	public function add_options_pages(): void {
		acf_add_options_page(
			array(
				'page_title'  => __( 'Archive', 'collective-la-cabane' ),
				'menu_slug'   => 'archive-resource',
				'parent_slug' => 'edit.php?post_type=resource',
				'position'    => '',
				'redirect'    => false,
			)
		);

		acf_add_options_page(
			array(
				'page_title'  => __( 'Archive', 'collective-la-cabane' ),
				'menu_slug'   => 'archive-post',
				'parent_slug' => 'edit.php',
				'position'    => '',
				'redirect'    => false,
			)
		);

		acf_add_options_page(
			array(
				'page_title'  => __( 'Theme', 'collective-la-cabane' ),
				'menu_slug'   => 'options-theme',
				'parent_slug' => 'options-general.php',
				'position'    => '',
				'redirect'    => false,
				'autoload'    => true,
			)
		);
	}
}
