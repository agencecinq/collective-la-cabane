<?php
/**
 * Migrate hero_intro flexible layouts to hero and add default paddings.
 *
 * Usage: wp eval-file scripts/migrate-hero-intro-to-hero.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'get_field' ) ) {
	echo "ACF is required.\n";
	return;
}

/**
 * Post types that may use the blocks flexible content field.
 *
 * @return array<int, string>
 */
function cabane_blocks_post_types(): array {
	return array( 'page' );
}

/**
 * Default paddings matching the previous py-12 / lg:py-18 spacing.
 *
 * @return array<string, int>
 */
function cabane_hero_default_paddings(): array {
	return array(
		'top'    => 72,
		'bottom' => 72,
	);
}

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
			if ( ! is_array( $block ) ) {
				continue;
			}

			if ( ( $block['acf_fc_layout'] ?? '' ) !== 'hero_intro' ) {
				continue;
			}

			$blocks[ $index ]['acf_fc_layout'] = 'hero';

			if ( empty( $blocks[ $index ]['layout']['paddings'] ) ) {
				$blocks[ $index ]['layout'] = array(
					'paddings' => cabane_hero_default_paddings(),
				);
			}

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
