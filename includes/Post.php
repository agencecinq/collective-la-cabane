<?php
/**
 * Post
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Post
 */

namespace CollectiveLaCabane;

use CollectiveLaCabane\Post\{ Document, Resource };
use CollectiveLaCabane\Service;
use CollectiveLaCabane\Template\{ ArchivePostsQuery, ResourcesQuery };
use Timber\Timber;

/**
 * Post class
 */
class Post implements Service {

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'init', array( $this, 'add_post_type_supports' ) );
		add_action( 'pre_get_posts', array( $this, 'pre_get_posts' ) );
		add_action( 'wp_ajax_nopriv_load_more_posts', array( $this, 'load_more_posts' ) );
		add_action( 'wp_ajax_load_more_posts', array( $this, 'load_more_posts' ) );
	}

	/**
	 * Adds post type supports.
	 *
	 * @return void
	 */
	public function add_post_type_supports(): void {
		add_post_type_support( 'page', 'excerpt' );
	}

	/**
	 * Sets posts per page on post archives.
	 *
	 * @param \WP_Query $query The WordPress query instance.
	 * @return void
	 */
	public function pre_get_posts( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( $query->is_home() || $query->is_category() ) {
			$query->set( 'posts_per_page', (int) get_option( 'posts_per_page', 9 ) );
		}

		if ( $query->is_home() ) {
			$query->set( 'ignore_sticky_posts', false );
		}
	}

	/**
	 * Handles the AJAX request to load more posts.
	 *
	 * @return void
	 */
	public function load_more_posts(): void {
		if ( ! isset( $_GET['nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET['nonce'] ) ), 'security' ) ) {
			wp_send_json(
				array(
					'html'       => '',
					'foundPosts' => 0,
				)
			);
			wp_die();
		}

		$post_type      = isset( $_GET['postType'] ) ? sanitize_key( wp_unslash( $_GET['postType'] ) ) : 'post';
		$offset         = isset( $_GET['offset'] ) ? absint( wp_unslash( $_GET['offset'] ) ) : 0;
		$posts_per_page = isset( $_GET['postsPerPage'] ) ? absint( wp_unslash( $_GET['postsPerPage'] ) ) : (int) get_option( 'posts_per_page' );

		if ( Document::POST_TYPE === $post_type ) {
			$documents = Timber::get_posts(
				array(
					'post_type'      => Document::POST_TYPE,
					'posts_per_page' => $posts_per_page,
					'offset'         => $offset,
					'post_status'    => 'publish',
					'orderby'        => array(
						'menu_order' => 'ASC',
						'title'      => 'ASC',
					),
				)
			);
			$html      = Timber::compile(
				'components/collection-document.html.twig',
				array(
					'documents' => $documents,
				)
			);

			wp_send_json(
				array(
					'html'       => wp_json_encode( $html ),
					'foundPosts' => (int) $documents->found_posts,
				)
			);

			wp_die();
		}

		$filters = isset( $_GET['filters'] ) ? json_decode( wp_unslash( $_GET['filters'] ), true ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		if ( Resource::POST_TYPE === $post_type ) {
			$search               = '';
			$resource_category_id = 0;

			if ( ! empty( $filters ) && is_array( $filters ) ) {
				foreach ( $filters as $filter ) {
					if ( empty( $filter['key'] ) || ! isset( $filter['value'] ) || '' === (string) $filter['value'] ) {
						continue;
					}

					$key = sanitize_key( $filter['key'] );

					if ( 'search' === $key ) {
						$search = sanitize_text_field( (string) $filter['value'] );
					}

					if ( 'resource_category' === $key ) {
						$resource_category_id = absint( $filter['value'] );
					}
				}
			}

			$resources = Timber::get_posts(
				ResourcesQuery::query_args( $offset, $posts_per_page, $search, $resource_category_id )
			);
			$html      = Timber::compile(
				'components/collection-resource.html.twig',
				array(
					'resources' => $resources,
				)
			);

			wp_send_json(
				array(
					'html'       => wp_json_encode( $html ),
					'foundPosts' => (int) $resources->found_posts,
				)
			);

			wp_die();
		}

		$category_id = null;

		if ( ! empty( $filters ) && is_array( $filters ) ) {
			foreach ( $filters as $filter ) {
				if ( empty( $filter['key'] ) || ! isset( $filter['value'] ) || '' === (string) $filter['value'] ) {
					continue;
				}

				if ( 'category' === sanitize_key( $filter['key'] ) ) {
					$category_id = absint( $filter['value'] );
				}
			}
		}

		$args  = ArchivePostsQuery::query_args( $offset, $posts_per_page, $category_id );
		$posts = Timber::get_posts( $args );
		$html  = Timber::compile(
			'components/collection-post.html.twig',
			array(
				'posts'  => $posts,
				'offset' => $offset,
			)
		);

		wp_send_json(
			array(
				'html'       => wp_json_encode( $html ),
				'foundPosts' => ArchivePostsQuery::found_posts_count( $category_id ),
			)
		);

		wp_die();
	}
}
