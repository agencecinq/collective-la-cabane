<?php
/**
 * Resource category archive model
 *
 * @package CollectiveLaCabane
 * @subpackage CollectiveLaCabane/Models
 */

namespace CollectiveLaCabane\Models;

use CollectiveLaCabane\Taxonomy\ResourceCategory;
use CollectiveLaCabane\Traits\ArchiveResource;
use Timber\Term;

/**
 * Custom Timber model for resource category term archives.
 */
class ResourceCategoryArchive extends Term {
	use ArchiveResource;

	/**
	 * Returns the category icon (emoji).
	 *
	 * @return string
	 */
	public function icon(): string {
		$icon = (string) get_term_meta( $this->term_id, ResourceCategory::META_ICON, true );

		return '' !== $icon ? $icon : '📁';
	}

	/**
	 * Returns the active category on resource category archives.
	 *
	 * @return Term|null
	 */
	public function active_category(): ?Term {
		if ( ! is_tax( ResourceCategory::TAXONOMY ) ) {
			return null;
		}

		$queried = get_queried_object();

		if ( ! $queried instanceof \WP_Term || ResourceCategory::TAXONOMY !== $queried->taxonomy ) {
			return null;
		}

		if ( (int) $queried->term_id !== (int) $this->term_id ) {
			return null;
		}

		return $this;
	}
}
