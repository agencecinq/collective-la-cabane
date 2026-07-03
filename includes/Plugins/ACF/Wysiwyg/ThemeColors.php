<?php
/**
 * Theme color palette for WYSIWYG editors.
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/Wysiwyg
 */

namespace CollectiveLaCabane\Plugins\ACF\Wysiwyg;

/**
 * Maps theme accent colors between TinyMCE, CSS classes and labels.
 */
class ThemeColors {

	/**
	 * Returns the theme accent palette.
	 *
	 * @return array<int, array{hex: string, slug: string, class: string, label: string}>
	 */
	public static function palette(): array {
		return array(
			array(
				'hex'   => '2E8AD6',
				'slug'  => 'sky',
				'class' => 'text-sky',
				'label' => __( 'Sky', 'collective-la-cabane' ),
			),
			array(
				'hex'   => '15776B',
				'slug'  => 'teal',
				'class' => 'text-teal',
				'label' => __( 'Teal', 'collective-la-cabane' ),
			),
			array(
				'hex'   => 'F2C21A',
				'slug'  => 'gold',
				'class' => 'text-gold',
				'label' => __( 'Gold', 'collective-la-cabane' ),
			),
		);
	}

	/**
	 * Builds the TinyMCE textcolor_map value.
	 *
	 * @return string JSON array of hex/label pairs.
	 */
	public static function tiny_mce_textcolor_map(): string {
		$entries = array();

		foreach ( self::palette() as $color ) {
			$entries[] = $color['hex'];
			$entries[] = $color['label'];
		}

		$json = wp_json_encode( $entries );

		return false !== $json ? $json : '[]';
	}
}
