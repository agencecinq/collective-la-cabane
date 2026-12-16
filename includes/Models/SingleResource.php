<?php
/**
 * Single Resource model
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Models
 */

namespace CollectiveLaCabane\Models;

use Timber\Post;

/**
 * Custom Timber model for resource posts.
 */
class SingleResource extends Post {

	/**
	 * Returns the resource icon (emoji).
	 *
	 * @return string
	 */
	public function icon(): string {
		$icon = (string) $this->meta( 'icon' );

		return '' !== $icon ? $icon : '📄';
	}

	/**
	 * Returns the resource file URL.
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

	/**
	 * Returns the external URL when the resource is a link.
	 *
	 * @return string
	 */
	public function external_url(): string {
		return (string) $this->meta( 'external_url' );
	}

	/**
	 * Returns the primary action URL (external link or file download).
	 *
	 * @return string
	 */
	public function resource_url(): string {
		$external = $this->external_url();

		if ( '' !== $external ) {
			return $external;
		}

		return $this->file_url();
	}

	/**
	 * Returns whether the resource opens an external link.
	 *
	 * @return bool
	 */
	public function is_external(): bool {
		return '' !== $this->external_url();
	}

	/**
	 * Returns the primary resource category name.
	 *
	 * @return string
	 */
	public function category_name(): string {
		$terms = $this->terms(
			array(
				'taxonomy' => 'resource_category',
				'orderby'  => 'term_order',
			)
		);

		if ( empty( $terms ) ) {
			return '';
		}

		return (string) $terms[0]->name;
	}
}
