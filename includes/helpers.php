<?php
/**
 * WordPress helpers function
 *
 * Helpers are auto-loaded via composer.json "files" directive.
 *
 * @package CollectiveLaCabane
 * @author CINQ <contact@agencecinq.com> (https://agencecinq.com)
 */

/**
 * Retrieve the classes for the html element as an array.
 *
 * @param  string|array $c One or more classes to add to the class list.
 * @return array Array of classes.
 * @access public
 */
function get_html_class( $c = '' ): array {
	$classes = array();

	if ( ! empty( $c ) ) {
		if ( ! is_array( $c ) ) {
			$c = preg_split( '#\s+#', $c );
		}
		$classes = array_merge( $classes, $c );
	} else {
		// Ensure that we always coerce class to being an array.
		$c = array();
	}
	$classes = array_map( 'esc_attr', $classes );
	/**
	 * Filter the list of CSS html classes for the current post or page.
	 *
	 * @param array  $classes An array of html classes.
	 * @param string $c   A comma-separated list of additional classes added to the html.
	 */
	$classes = apply_filters( 'html_class', $classes, $c );

	return array_unique( $classes );
}


/**
 * Display the classes for the html element.
 *
 * @param string|array $c One or more classes to add to the class list.
 * @return string
 */
function html_class( string $c = '' ): string {
	// Separates classes with a single space, collates classes for html element.
	return 'class="' . join( ' ', get_html_class( $c ) ) . '"';
}


/**
 * List webfonts used by the theme.
 *
 * Returns an associative array of handle suffix => stylesheet URL.
 * Empty by default in the starter; fill per project (Google Fonts, Typekit, etc.).
 *
 * @return array<string, string>
 */
function get_webfonts(): array {
	$webfonts = array(
		'google-fonts' => 'https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400;1,700&family=Shantell+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
	);

	/**
	 * Filter theme webfont stylesheets.
	 *
	 * @param array<string, string> $webfonts Handle suffix => URL.
	 */
	return apply_filters( 'cinq_webfonts', $webfonts );
}


/**
 * Return the Vite build manifest.
 *
 * @return array<string, array<string, mixed>>
 */
function get_theme_manifest(): array {
	if ( ! class_exists( '\CollectiveLaCabane\Vite' ) ) {
		return array();
	}

	return \CollectiveLaCabane\Vite::get_manifest();
}
