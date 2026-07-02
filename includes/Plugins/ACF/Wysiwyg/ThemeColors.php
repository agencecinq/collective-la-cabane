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
	 * Returns palette entries indexed by normalized hex (without #).
	 *
	 * @return array<string, array{hex: string, slug: string, class: string, label: string}>
	 */
	public static function palette_by_hex(): array {
		$indexed = array();

		foreach ( self::palette() as $color ) {
			$indexed[ self::normalize_hex( $color['hex'] ) ] = $color;
		}

		return $indexed;
	}

	/**
	 * Returns palette entries indexed by slug.
	 *
	 * @return array<string, array{hex: string, slug: string, class: string, label: string}>
	 */
	public static function palette_by_slug(): array {
		$indexed = array();

		foreach ( self::palette() as $color ) {
			$indexed[ $color['slug'] ] = $color;
		}

		return $indexed;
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

	/**
	 * Normalizes a hex color to uppercase 6-digit format without #.
	 *
	 * @param string $hex Hex color with or without #.
	 * @return string
	 */
	public static function normalize_hex( string $hex ): string {
		$hex = strtoupper( ltrim( $hex, '#' ) );

		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		return $hex;
	}

	/**
	 * Replaces inline color spans with theme CSS classes.
	 *
	 * @param string $html WYSIWYG HTML output.
	 * @return string
	 */
	public static function convert_inline_colors_to_classes( string $html ): string {
		if ( '' === $html || ! str_contains( $html, 'color' ) ) {
			return $html;
		}

		$palette = self::palette_by_hex();

		return (string) preg_replace_callback(
			'/<span\s+style="([^"]*)"([^>]*)>(.*?)<\/span>/is',
			static function ( array $matches ) use ( $palette ): string {
				if ( ! preg_match( '/color:\s*#?([a-fA-F0-9]{3,6})/i', $matches[1], $color_match ) ) {
					return $matches[0];
				}

				$hex = self::normalize_hex( $color_match[1] );

				if ( ! isset( $palette[ $hex ] ) ) {
					return $matches[0];
				}

				return sprintf(
					'<span class="%s">%s</span>',
					esc_attr( $palette[ $hex ]['class'] ),
					$matches[3]
				);
			},
			$html
		);
	}
}
