<?php
/**
 * Converts WYSIWYG inline color styles to theme CSS classes on output.
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Plugins/ACF/Wysiwyg
 */

namespace CollectiveLaCabane\Plugins\ACF\Wysiwyg;

use CollectiveLaCabane\Service;

/**
 * Formats ACF WYSIWYG values for front-end rendering.
 */
class InlineColorFormatter implements Service {

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_filter( 'acf/format_value/type=wysiwyg', array( $this, 'format_value' ), 10, 3 );
	}

	/**
	 * Replaces inline color spans with theme utility classes.
	 *
	 * @param string|null          $value   Field value.
	 * @param int|string           $post_id Post ID.
	 * @param array<string, mixed> $field   ACF field array.
	 * @return string|null
	 */
	public function format_value( $value, $post_id, $field ) {
		if ( ! is_string( $value ) || '' === $value ) {
			return $value;
		}

		$value = ThemeColors::convert_inline_colors_to_classes( $value );

		if ( isset( $field['key'] ) && str_ends_with( (string) $field['key'], '_hero_content_title' ) ) {
			return self::unwrap_single_paragraph( $value );
		}

		return $value;
	}

	/**
	 * Removes a single wrapping paragraph added by TinyMCE.
	 *
	 * @param string $html WYSIWYG HTML.
	 * @return string
	 */
	private static function unwrap_single_paragraph( string $html ): string {
		if ( preg_match( '/^<p>(.*)<\/p>$/is', trim( $html ), $matches ) ) {
			return $matches[1];
		}

		return $html;
	}
}
