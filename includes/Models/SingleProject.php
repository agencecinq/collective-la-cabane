<?php
/**
 * Single Project model
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Models
 */

namespace CollectiveLaCabane\Models;

use CollectiveLaCabane\Taxonomy\ProjectType;
use Timber\Post;
use Timber\Term;

/**
 * Custom Timber model for project posts.
 */
class SingleProject extends Post {

	/**
	 * Returns the primary project type term.
	 *
	 * @return Term|null
	 */
	public function project_type(): ?Term {
		$terms = $this->terms(
			array(
				'taxonomy' => ProjectType::TAXONOMY,
				'orderby'  => 'term_order',
			)
		);

		if ( empty( $terms ) ) {
			return null;
		}

		$term = $terms[0];

		return $term instanceof Term ? $term : null;
	}

	/**
	 * Returns the badge label from the project type taxonomy.
	 *
	 * @return string
	 */
	public function badge_label(): string {
		$term = $this->project_type();

		return $term instanceof Term ? (string) $term->name : '';
	}

	/**
	 * Returns the Tailwind text color class for the project type badge.
	 *
	 * @return string
	 */
	public function badge_color_class(): string {
		$term = $this->project_type();

		if ( ! $term instanceof Term ) {
			return 'text-teal';
		}

		return ProjectType::CARRIED === $term->slug ? 'text-sky' : 'text-teal';
	}
}
