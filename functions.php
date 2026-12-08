<?php
/**
 * EMdotNet block theme.
 *
 * Almost everything visual lives in theme.json, templates/, parts/ and
 * patterns/. This file wires up assets and the custom blocks in build/.
 *
 * @package emdotnet
 */

defined( 'ABSPATH' ) || exit;

define( 'EMDOTNET_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require_once get_template_directory() . '/inc/skill-icons.php';
require_once get_template_directory() . '/inc/logo.php';

/**
 * Theme setup.
 */
function emdotnet_setup() {
	add_editor_style( 'style.css' );

	// The site is a single page; no need for core's pattern directory clutter.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'emdotnet_setup' );

/**
 * Front-end stylesheet (global extras that theme.json can't express).
 */
function emdotnet_enqueue_assets() {
	wp_enqueue_style(
		'emdotnet-style',
		get_stylesheet_uri(),
		array(),
		EMDOTNET_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'emdotnet_enqueue_assets' );

/**
 * Register the custom blocks compiled into build/blocks.
 */
function emdotnet_register_blocks() {
	$blocks_dir = get_template_directory() . '/build/blocks';

	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}

	foreach ( glob( $blocks_dir . '/*/block.json' ) as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
}
add_action( 'init', 'emdotnet_register_blocks' );

/**
 * Pattern category for the homepage sections.
 */
function emdotnet_register_pattern_categories() {
	register_block_pattern_category(
		'emdotnet',
		array(
			'label'       => __( 'EMdotNet', 'emdotnet' ),
			'description' => __( 'Homepage sections for erikmitchell.net.', 'emdotnet' ),
		)
	);
}
add_action( 'init', 'emdotnet_register_pattern_categories' );

/**
 * Use the bundled SVG favicon until a Site Icon is set in Settings > General.
 */
function emdotnet_favicon() {
	if ( has_site_icon() ) {
		return;
	}

	printf(
		'<link rel="icon" href="%s" type="image/svg+xml" />' . "\n",
		esc_url( get_theme_file_uri( 'assets/images/favicon.svg' ) )
	);
}
add_action( 'wp_head', 'emdotnet_favicon' );
add_action( 'admin_head', 'emdotnet_favicon' );
