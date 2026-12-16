<?php
/**
 * Color configuration
 *
 * Single source of the theme colors: the La Cabane primitives, the roles
 * templates paint with, and the color schemes that assign a primitive to
 * each role. Feeds the front through `cinq_colors_css()`, printed in the
 * head. Tailwind only knows the role names (`@theme reference` in
 * theme.css), never their values.
 * Auto-loaded via composer.json "files".
 *
 * @package CollectiveLaCabane
 * @author CINQ <contact@agencecinq.com> (https://agencecinq.com)
 */

/**
 * Primitives (slug => label + value), printed as `--palette-{slug}`.
 *
 * Templates never use primitives: they paint with roles. The only exception
 * is the swatch set declared in theme.css (teal, sky, gold, amber…), whose
 * class names editors save in the database through ACF choices.
 *
 * @return array<string, array{label: string, value: string}>
 */
function cinq_palette(): array {
	return array(
		'ink'          => array(
			'label' => __( 'Ink', 'collective-la-cabane' ),
			'value' => '#1b1b1a',
		),
		'charcoal'     => array(
			'label' => __( 'Charcoal', 'collective-la-cabane' ),
			'value' => '#2c2b28',
		),
		'muted'        => array(
			'label' => __( 'Muted', 'collective-la-cabane' ),
			'value' => '#6b6a64',
		),
		'cream'        => array(
			'label' => __( 'Cream', 'collective-la-cabane' ),
			'value' => '#fbf9f3',
		),
		'cream-light'  => array(
			'label' => __( 'Light cream', 'collective-la-cabane' ),
			'value' => '#fffdf7',
		),
		'cream-border' => array(
			'label' => __( 'Cream border', 'collective-la-cabane' ),
			'value' => '#e4e0d4',
		),
		'white'        => array(
			'label' => __( 'White', 'collective-la-cabane' ),
			'value' => '#ffffff',
		),
		'teal'         => array(
			'label' => __( 'Teal', 'collective-la-cabane' ),
			'value' => '#15776b',
		),
		'sky'          => array(
			'label' => __( 'Sky', 'collective-la-cabane' ),
			'value' => '#2e8ad6',
		),
		'gold'         => array(
			'label' => __( 'Gold', 'collective-la-cabane' ),
			'value' => '#f2c21a',
		),
		'amber'        => array(
			'label' => __( 'Amber', 'collective-la-cabane' ),
			'value' => '#c99a06',
		),
		'discord'      => array(
			'label' => __( 'Discord', 'collective-la-cabane' ),
			'value' => '#5865f2',
		),
		'red'          => array(
			'label' => __( 'Red', 'collective-la-cabane' ),
			'value' => '#ff0000',
		),
	);
}

/**
 * Color roles (CSS custom property => label).
 *
 * The property picks the Tailwind namespace: `--text-color-primary` makes
 * `text-primary`, `--background-color-page` makes `bg-page`,
 * `--border-color-default` makes `border-default`, `--color-*` makes every
 * color utility. Names follow the starter roles, plus the La Cabane ones
 * (muted text, accents, highlight, Discord button, shadow).
 *
 * @return array<string, string>
 */
function cinq_scheme_roles(): array {
	return array(
		'text-color-primary'                => __( 'Text', 'collective-la-cabane' ),
		'text-color-secondary'              => __( 'Secondary text', 'collective-la-cabane' ),
		'text-color-muted'                  => __( 'Muted text', 'collective-la-cabane' ),
		'text-color-inverse'                => __( 'Text on an inverted or accent fill', 'collective-la-cabane' ),
		'text-color-accent'                 => __( 'Accent text (overlines, links)', 'collective-la-cabane' ),
		'text-color-highlight'              => __( 'Highlight text', 'collective-la-cabane' ),
		'text-color-error'                  => __( 'Error text', 'collective-la-cabane' ),
		'background-color-page'             => __( 'Page background', 'collective-la-cabane' ),
		'background-color-surface'          => __( 'Surface background', 'collective-la-cabane' ),
		'background-color-white'            => __( 'White background (cards, fields)', 'collective-la-cabane' ),
		'background-color-inverse'          => __( 'Inverted background', 'collective-la-cabane' ),
		'background-color-accent'           => __( 'Accent background', 'collective-la-cabane' ),
		'background-color-accent-secondary' => __( 'Secondary accent background', 'collective-la-cabane' ),
		'background-color-highlight'        => __( 'Highlight background', 'collective-la-cabane' ),
		'border-color-default'              => __( 'Border', 'collective-la-cabane' ),
		'border-color-subtle'               => __( 'Subtle border', 'collective-la-cabane' ),
		'border-color-inverse'              => __( 'Border on an inverted or accent fill', 'collective-la-cabane' ),
		'border-color-accent'               => __( 'Accent border', 'collective-la-cabane' ),
		'border-color-highlight'            => __( 'Highlight border', 'collective-la-cabane' ),
		'border-color-error'                => __( 'Error border', 'collective-la-cabane' ),
		'background-color-button-primary'   => __( 'Primary button', 'collective-la-cabane' ),
		'text-color-button-primary'         => __( 'Primary button label', 'collective-la-cabane' ),
		'background-color-button-secondary' => __( 'Secondary button', 'collective-la-cabane' ),
		'text-color-button-secondary'       => __( 'Secondary button label', 'collective-la-cabane' ),
		'background-color-button-discord'   => __( 'Discord button', 'collective-la-cabane' ),
		'text-color-button-discord'         => __( 'Discord button label', 'collective-la-cabane' ),
		'color-accent'                      => __( 'Accent (form controls)', 'collective-la-cabane' ),
		'color-focus-ring'                  => __( 'Focus ring', 'collective-la-cabane' ),
		'color-shadow'                      => __( 'Shadow', 'collective-la-cabane' ),
	);
}

/**
 * Color schemes (slug => label + role colors), applied with `data-scheme`.
 *
 * La Cabane has a single scheme: no block offers a color scheme choice.
 * A role color is a primitive slug or another role of the same scheme.
 * The empty slug is set on `:root`.
 *
 * @return array<string, array{label: string, colors: array<string, string>}>
 */
function cinq_schemes(): array {
	return array(
		'' => array(
			'label'  => __( 'Default', 'collective-la-cabane' ),
			'colors' => array(
				'text-color-primary'                => 'ink',
				'text-color-secondary'              => 'charcoal',
				'text-color-muted'                  => 'muted',
				'text-color-inverse'                => 'cream',
				'text-color-accent'                 => 'teal',
				'text-color-highlight'              => 'gold',
				'text-color-error'                  => 'red',
				'background-color-page'             => 'cream',
				'background-color-surface'          => 'cream-light',
				'background-color-white'            => 'white',
				'background-color-inverse'          => 'ink',
				'background-color-accent'           => 'teal',
				'background-color-accent-secondary' => 'sky',
				'background-color-highlight'        => 'gold',
				'border-color-default'              => 'ink',
				'border-color-subtle'               => 'cream-border',
				'border-color-inverse'              => 'cream',
				'border-color-accent'               => 'teal',
				'border-color-highlight'            => 'gold',
				'border-color-error'                => 'red',
				'background-color-button-primary'   => 'sky',
				'text-color-button-primary'         => 'white',
				'background-color-button-secondary' => 'gold',
				'text-color-button-secondary'       => 'ink',
				'background-color-button-discord'   => 'discord',
				'text-color-button-discord'         => 'white',
				'color-accent'                      => 'teal',
				'color-focus-ring'                  => 'ink',
				'color-shadow'                      => 'ink',
			),
		),
	);
}

/**
 * Resolved value of a scheme role (follows role references to the palette).
 *
 * @param string $scheme Scheme slug.
 * @param string $role   Role (CSS custom property without the dashes).
 * @return string Hex color or `transparent`.
 */
function cinq_scheme_color( string $scheme, string $role ): string {
	$color = cinq_schemes()[ $scheme ]['colors'][ $role ] ?? 'transparent';

	if ( isset( cinq_scheme_roles()[ $color ] ) ) {
		return cinq_scheme_color( $scheme, $color );
	}

	return cinq_palette()[ $color ]['value'] ?? 'transparent';
}

/**
 * Front color variables: primitives and default roles on `:root`, one rule per scheme.
 *
 * @return string CSS.
 */
function cinq_colors_css(): string {
	$roles = static function ( array $colors ): string {
		$css = '';

		foreach ( $colors as $role => $color ) {
			$value = isset( cinq_scheme_roles()[ $color ] ) ? 'var(--' . $color . ')' : 'var(--palette-' . $color . ')';
			$css  .= '--' . $role . ':' . $value . ';';
		}

		return $css;
	};

	$css = ':root{';

	foreach ( cinq_palette() as $slug => $color ) {
		$css .= '--palette-' . $slug . ':' . $color['value'] . ';';
	}

	$css .= $roles( cinq_schemes()['']['colors'] ) . '}';

	foreach ( cinq_schemes() as $slug => $scheme ) {
		if ( '' === $slug ) {
			continue;
		}

		$css .= '[data-scheme="' . $slug . '"]{' . $roles( $scheme['colors'] ) . '}';
	}

	return $css;
}
