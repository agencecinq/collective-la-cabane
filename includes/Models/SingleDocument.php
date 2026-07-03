<?php
/**
 * Single Document model
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Models
 */

namespace CollectiveLaCabane\Models;

use Timber\Post;

/**
 * Custom Timber model for document posts.
 */
class SingleDocument extends Post {

	/**
	 * Returns the document icon (emoji).
	 *
	 * @return string
	 */
	public function icon(): string {
		$icon = (string) $this->meta( 'icon' );

		return '' !== $icon ? $icon : '📄';
	}

	/**
	 * Returns the document file URL.
	 *
	 * @return string
	 */
	public function file_url(): string {
		$file = $this->meta( 'file' );

		if ( is_array( $file ) && ! empty( $file['url'] ) ) {
			return (string) $file['url'];
		}

		if ( is_string( $file ) && '' !== $file ) {
			return $file;
		}

		if ( is_numeric( $file ) ) {
			$url = wp_get_attachment_url( (int) $file );

			return is_string( $url ) ? $url : '';
		}

		return '';
	}
}
