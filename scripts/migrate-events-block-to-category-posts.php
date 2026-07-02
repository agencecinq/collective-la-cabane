<?php
/**
 * Migrate the legacy events block layout to category_posts.
 *
 * Usage: wp eval-file scripts/migrate-events-block-to-category-posts.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'get_field' ) ) {
	echo "ACF is required.\n";
	return;
}

require_once __DIR__ . '/seed-category-posts.php';

/**
 * Post types that may use the blocks flexible content field.
 *
 * @return array<int, string>
 */
function cabane_blocks_post_types(): array {
	return array( 'page' );
}

$category_id     = cabane_events_category_id();
$migrated_posts  = 0;
$migrated_blocks = 0;

foreach ( cabane_blocks_post_types() as $blocks_post_type ) {
	$post_ids = get_posts(
		array(
			'post_type'      => $blocks_post_type,
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $post_ids as $blocks_post_id ) {
		$blocks = get_field( 'blocks', $blocks_post_id );

		if ( ! is_array( $blocks ) || array() === $blocks ) {
			continue;
		}

		$changed = false;

		foreach ( $blocks as $index => $block ) {
			if ( ! is_array( $block ) || ( $block['acf_fc_layout'] ?? '' ) !== 'events' ) {
				continue;
			}

			$content = $block['content'] ?? array();

			$blocks[ $index ]['acf_fc_layout'] = 'category_posts';
			$blocks[ $index ]['content']       = array(
				'title'    => $content['title'] ?? '',
				'intro'    => $content['intro'] ?? '',
				'link'     => $content['link'] ?? array(),
				'category' => $category_id,
				'posts'    => array(),
			);

			++$migrated_blocks;
			$changed = true;
		}

		if ( $changed ) {
			update_field( 'blocks', $blocks, $blocks_post_id );
			++$migrated_posts;
			echo esc_html( sprintf( 'Migrated post #%d', $blocks_post_id ) ) . "\n";
		}
	}
}

echo esc_html(
	sprintf(
		'Done. %d block(s) migrated across %d post(s).',
		$migrated_blocks,
		$migrated_posts
	)
) . "\n";
