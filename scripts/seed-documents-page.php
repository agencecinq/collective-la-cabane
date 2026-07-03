<?php
/**
 * Seed the Documents fondateurs page and fixture documents.
 *
 * Usage: wp eval-file scripts/seed-documents-page.php
 *
 * @package CollectiveLaCabane
 */

use CollectiveLaCabane\Post\Document;

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

$page_slug = 'documents-fondateurs';

/**
 * Returns the documents page ID, creating the page when missing.
 *
 * @param string $slug Page slug.
 * @return int
 */
function cabane_seed_get_or_create_documents_page( string $slug ): int {
	$page = get_page_by_path( $slug );

	if ( $page instanceof WP_Post ) {
		return (int) $page->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'  => __( 'Documents fondateurs', 'collective-la-cabane' ),
			'post_name'   => $slug,
			'post_type'   => 'page',
			'post_status' => 'publish',
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		echo esc_html( sprintf( 'Failed to create page: %s', $page_id->get_error_message() ) ) . "\n";
		return 0;
	}

	return (int) $page_id;
}

/**
 * Returns the fixture documents definition.
 *
 * @return array<int, array<string, int|string>>
 */
function cabane_document_fixtures(): array {
	return array(
		array(
			'slug'        => 'statuts',
			'title'       => 'Statuts',
			'icon'        => '📄',
			'description' => 'Les statuts de l\'association.',
			'menu_order'  => 1,
		),
		array(
			'slug'        => 'charte',
			'title'       => 'Charte',
			'icon'        => '📜',
			'description' => 'Nos valeurs et nos engagements communs.',
			'menu_order'  => 2,
		),
		array(
			'slug'        => 'reglement-interieur',
			'title'       => 'Règlement intérieur',
			'icon'        => '📑',
			'description' => 'Les règles de vie et d\'organisation du collectif.',
			'menu_order'  => 3,
		),
		array(
			'slug'        => 'documents-de-gouvernance',
			'title'       => 'Documents de gouvernance',
			'icon'        => '🗳️',
			'description' => 'Organisation, rôles et modalités de décision.',
			'menu_order'  => 4,
		),
		array(
			'slug'        => 'comptes-rendus',
			'title'       => 'Comptes-rendus',
			'icon'        => '🗒️',
			'description' => 'Une sélection de comptes-rendus de nos rencontres.',
			'menu_order'  => 5,
		),
		array(
			'slug'        => 'textes-de-reflexion',
			'title'       => 'Textes de réflexion',
			'icon'        => '💭',
			'description' => 'Nos réflexions sur l\'accompagnement et la coopération.',
			'menu_order'  => 6,
		),
	);
}

/**
 * Attaches a seed PDF to a document post.
 *
 * @param int    $post_id Document post ID.
 * @param string $slug    Document slug.
 * @param string $title   Attachment title.
 * @return void
 */
function cabane_seed_attach_document_file( int $post_id, string $slug, string $title ): void {
	$fixture_path = __DIR__ . '/fixtures/document.pdf';

	if ( ! is_readable( $fixture_path ) ) {
		echo esc_html( sprintf( 'Missing fixture PDF: %s', $fixture_path ) ) . "\n";
		return;
	}

	$attachment_id = (int) get_post_meta( $post_id, '_cabane_seed_document_file', true );

	if ( $attachment_id > 0 && get_post( $attachment_id ) instanceof WP_Post ) {
		update_field( 'file', $attachment_id, $post_id );
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$filename = sanitize_file_name( $slug . '.pdf' );
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local fixture file.
	$contents = file_get_contents( $fixture_path );

	if ( false === $contents ) {
		return;
	}

	$upload = wp_upload_bits( $filename, null, $contents );

	if ( ! empty( $upload['error'] ) ) {
		echo esc_html( sprintf( 'Upload failed for %s: %s', $filename, $upload['error'] ) ) . "\n";
		return;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'application/pdf',
			'post_title'     => $title,
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$post_id
	);

	if ( is_wp_error( $attachment_id ) ) {
		echo esc_html( sprintf( 'Failed to create attachment for %s: %s', $slug, $attachment_id->get_error_message() ) ) . "\n";
		return;
	}

	$attachment_id = (int) $attachment_id;

	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $post_id, '_cabane_seed_document_file', $attachment_id );
	update_field( 'file', $attachment_id, $post_id );
}

/**
 * Creates or updates fixture documents.
 *
 * @return array<int, int>
 */
function cabane_seed_documents(): array {
	$document_ids = array();

	foreach ( cabane_document_fixtures() as $fixture ) {
		$existing = get_page_by_path( $fixture['slug'], OBJECT, Document::POST_TYPE );

		if ( $existing instanceof WP_Post ) {
			$post_id = (int) $existing->ID;

			wp_update_post(
				array(
					'ID'           => $post_id,
					'post_title'   => $fixture['title'],
					'post_content' => '<p>' . esc_html( $fixture['description'] ) . '</p>',
					'menu_order'   => $fixture['menu_order'],
				)
			);
		} else {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $fixture['title'],
					'post_name'    => $fixture['slug'],
					'post_type'    => Document::POST_TYPE,
					'post_status'  => 'publish',
					'post_content' => '<p>' . esc_html( $fixture['description'] ) . '</p>',
					'menu_order'   => $fixture['menu_order'],
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				echo esc_html( sprintf( 'Failed to create document: %s', $post_id->get_error_message() ) ) . "\n";
				continue;
			}

			$post_id = (int) $post_id;
		}

		update_field( 'icon', $fixture['icon'], $post_id );
		cabane_seed_attach_document_file( $post_id, $fixture['slug'], $fixture['title'] );
		$document_ids[] = $post_id;
	}

	return $document_ids;
}

$page_id = cabane_seed_get_or_create_documents_page( $page_slug );

if ( ! $page_id ) {
	return;
}

$document_ids = cabane_seed_documents();

$intro = 'Pour rendre lisible notre manière de fonctionner, nous mettons à disposition nos documents cadres. Ils sont consultables et téléchargeables librement.';

wp_update_post(
	array(
		'ID'           => $page_id,
		'post_title'   => 'Documents fondateurs',
		'post_content' => '<p>' . esc_html( $intro ) . '</p>',
	)
);

update_post_meta( $page_id, '_wp_page_template', 'page-templates/documents-page.php' );

update_field(
	'page_header',
	array(
		'overline'  => 'Documents fondateurs',
		'title'     => 'Notre fonctionnement, <span class="text-sky">en transparence</span>',
		'show_star' => 1,
	),
	$page_id
);

update_field(
	'documents_footnote',
	'Documents en cours de finalisation — cette rubrique sera complétée à mesure de la structuration de l\'association.',
	$page_id
);

echo esc_html(
	sprintf(
		'Documents page seeded on post #%d (%d documents: %s)',
		$page_id,
		count( $document_ids ),
		implode( ', ', $document_ids )
	)
) . "\n";
