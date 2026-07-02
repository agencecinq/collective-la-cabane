<?php
/**
 * TinyMCE configuration for ACF WYSIWYG fields.
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/Wysiwyg
 */

namespace CollectiveLaCabane\Plugins\ACF\Wysiwyg;

use CollectiveLaCabane\Service;

/**
 * Restricts the TinyMCE color picker to theme accent colors.
 */
class TinyMce implements Service {

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_filter( 'tiny_mce_before_init', array( $this, 'configure_color_palette' ) );
	}

	/**
	 * Restricts the TinyMCE color picker to theme accent colors.
	 *
	 * @param array<string, mixed> $init TinyMCE init array.
	 * @return array<string, mixed>
	 */
	public function configure_color_palette( array $init ): array {
		$init['textcolor_map']  = ThemeColors::tiny_mce_textcolor_map();
		$init['textcolor_rows'] = 1;

		return $init;
	}
}
