<?php
/**
 * Skill icon manifest helpers for the emdotnet/skill block.
 *
 * The manifest (assets/skill-icons.json) is generated from the CC0
 * simple-icons package by `npm run icons`.
 *
 * @package emdotnet
 */

defined( 'ABSPATH' ) || exit;

/**
 * All bundled skill icons, keyed by slug.
 *
 * @return array<string, array{title: string, hex: string, path: string, dark: bool}>
 */
function emdotnet_get_skill_icons() {
	static $icons = null;

	if ( null === $icons ) {
		$file  = get_theme_file_path( 'assets/skill-icons.json' );
		$json  = is_readable( $file ) ? file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
		$icons = json_decode( (string) $json, true );
		$icons = is_array( $icons ) ? $icons : array();

		/**
		 * Filter the available skill icons.
		 *
		 * @param array $icons Icons keyed by slug: title, hex (no #), path (24x24 SVG path), dark.
		 */
		$icons = apply_filters( 'emdotnet_skill_icons', $icons );
	}

	return $icons;
}

/**
 * A single skill icon, or null if the slug is unknown.
 *
 * @param string $slug Icon slug, e.g. "php".
 * @return array|null
 */
function emdotnet_get_skill_icon( $slug ) {
	$icons = emdotnet_get_skill_icons();

	return isset( $icons[ $slug ] ) ? $icons[ $slug ] : null;
}

/**
 * Hand the manifest to the Skill block's editor script.
 */
function emdotnet_skill_icons_editor_data() {
	$handle = generate_block_asset_handle( 'emdotnet/skill', 'editorScript' );

	if ( ! wp_script_is( $handle, 'registered' ) ) {
		return;
	}

	wp_add_inline_script(
		$handle,
		'window.emdotnetSkillIcons = ' . wp_json_encode( emdotnet_get_skill_icons() ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'emdotnet_skill_icons_editor_data' );
