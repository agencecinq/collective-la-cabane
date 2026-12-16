<?php
/**
 * Shared helpers for theme seed scripts.
 *
 * @package CollectiveLaCabane
 */

/**
 * Imports a Lorem Picsum image and sets it as the post thumbnail.
 *
 * @param int    $post_id Post ID.
 * @param string $seed    Deterministic Picsum seed (usually the post slug).
 * @param int    $width   Image width.
 * @param int    $height  Image height.
 * @return bool
 */
function cabane_seed_post_picsum_thumbnail( int $post_id, string $seed, int $width = 1200, int $height = 750 ): bool {
	if ( $post_id <= 0 || '' === $seed ) {
		return false;
	}

	$meta_key   = '_cabane_seed_picsum_key';
	$picsum_key = $seed . "-{$width}x{$height}";

	if ( has_post_thumbnail( $post_id ) && get_post_meta( $post_id, $meta_key, true ) === $picsum_key ) {
		return true;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$url = sprintf(
		'https://picsum.photos/seed/%s/%d/%d.jpg',
		rawurlencode( $seed ),
		$width,
		$height
	);

	$tmp = download_url( $url, 30 );

	if ( is_wp_error( $tmp ) ) {
		echo esc_html(
			sprintf(
				'Picsum download failed for post #%d: %s',
				$post_id,
				$tmp->get_error_message()
			)
		) . "\n";

		return false;
	}

	$file_array = array(
		'name'     => sanitize_file_name( $seed . '.jpg' ),
		'tmp_name' => $tmp,
	);

	$attachment_id = media_handle_sideload( $file_array, $post_id );

	if ( is_wp_error( $attachment_id ) ) {
		if ( is_string( $tmp ) && file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}

		echo esc_html(
			sprintf(
				'Picsum import failed for post #%d: %s',
				$post_id,
				$attachment_id->get_error_message()
			)
		) . "\n";

		return false;
	}

	set_post_thumbnail( $post_id, (int) $attachment_id );
	update_post_meta( $post_id, $meta_key, $picsum_key );

	echo esc_html( sprintf( 'Picsum thumbnail set for post #%d', $post_id ) ) . "\n";

	return true;
}
