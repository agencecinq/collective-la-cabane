<?php
/**
 * Migrate post meta from general_day_color to general_color.
 *
 * Usage: wp eval-file bin/migrate-day-color-to-color.php
 *
 * @package CollectiveLaCabane
 */

global $wpdb;

$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- One-off WP-CLI migration.
	$wpdb->prepare(
		"SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s",
		'general_day_color'
	)
);

if ( ! $rows ) {
	echo "No general_day_color meta found.\n";
	return;
}

$migrated = 0;

foreach ( $rows as $row ) {
	$meta_post_id = (int) $row->post_id;
	$value        = $row->meta_value;

	if ( '' === $value ) {
		continue;
	}

	update_post_meta( $meta_post_id, 'general_color', $value );
	delete_post_meta( $meta_post_id, 'general_day_color' );

	++$migrated;
	echo esc_html( sprintf( 'Migrated post #%d: %s', $meta_post_id, $value ) ) . "\n";
}

echo esc_html( sprintf( 'Done. %d post(s) migrated.', $migrated ) ) . "\n";
