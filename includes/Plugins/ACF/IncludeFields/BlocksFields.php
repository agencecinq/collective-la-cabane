<?php
/**
 * Blocks Fields
 *
 * Registers ACF field group includes for blocks.
 *
 * @package WordPress
 * @subpackage CollectiveLaCabane/Plugins/ACF/IncludeFields
 */

namespace CollectiveLaCabane\Plugins\ACF\IncludeFields;

use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\AccordionGroup;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Columns;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Contact;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Form;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Gallery;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Grid;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Hero;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\ColoredTags;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\CtaBanner;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\CategoryPosts;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\FeatureCards;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\QuickLinks;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\SplitSection;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\TagGrid;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\KeyFigures;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\LatestPosts;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Marquee;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\MediaText;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\MultiColumn;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\NumberedSection;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\PageIntroduction;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Presentation;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Process;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\ProjectCards;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Push;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Styleguide;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Support;
use CollectiveLaCabane\Plugins\ACF\IncludeFields\Layouts\Team;
use CollectiveLaCabane\Service;

/**
 * Blocks Fields
 *
 * Loads advanced custom fields for blocks.
 */
class BlocksFields implements Service {

	/**
	 * Layout classes used for the blocks field (pages). Order = display order.
	 *
	 * @var array<int, class-string>
	 */
	private static $layouts = array(
		Hero::class,
		QuickLinks::class,
		TagGrid::class,
		SplitSection::class,
		NumberedSection::class,
		ProjectCards::class,
		FeatureCards::class,
		ColoredTags::class,
		CategoryPosts::class,
		CtaBanner::class,
		AccordionGroup::class,
		Columns::class,
		Contact::class,
		Form::class,
		Gallery::class,
		Grid::class,
		KeyFigures::class,
		LatestPosts::class,
		Marquee::class,
		MediaText::class,
		MultiColumn::class,
		PageIntroduction::class,
		Presentation::class,
		Process::class,
		Push::class,
		Styleguide::class,
		Support::class,
		Team::class,
	);

	/**
	 * Runs initialization tasks.
	 *
	 * @return void
	 */
	public function run(): void {
		add_action( 'acf/include_fields', array( $this, 'fields' ) );
	}

	/**
	 * Registers the field group.
	 *
	 * @return void
	 */
	public function fields() {
		$key            = 'blocks';
		$hide_on_screen = array();

		$location = array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'page',
				),
			),
		);

		$fields = array(
			array(
				'key'          => 'field_' . $key,
				'label'        => __( 'Blocks', 'collective-la-cabane' ),
				'name'         => 'blocks',
				'aria-label'   => __( 'Blocks', 'collective-la-cabane' ),
				'type'         => 'flexible_content',
				'instructions' => __( 'Add and arrange blocks to build the page content.', 'collective-la-cabane' ),
				'layouts'      => AcfFieldHelpers::get_layouts_from( $key, self::$layouts ),
				'button_label' => __( 'Add Block', 'collective-la-cabane' ),
			),
		);

		if ( function_exists( 'acf_add_local_field_group' ) ) {
			acf_add_local_field_group(
				array(
					'key'        => 'group_' . $key,
					'title'      => __( 'Blocks Fields', 'collective-la-cabane' ),
					'fields'     => $fields,
					'location'   => $location,
					'menu_order' => 1,
				)
			);
		}
	}
}
