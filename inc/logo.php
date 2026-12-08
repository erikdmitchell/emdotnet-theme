<?php
/**
 * Logo helpers.
 *
 * @package emdotnet
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline <em/> logo mark SVG (decorative; the link carries the label).
 *
 * @return string
 */
function emdotnet_get_logo_svg() {
	static $svg = null;

	if ( null === $svg ) {
		$file = get_theme_file_path( 'assets/images/logo-mark.svg' );
		$svg  = is_readable( $file ) ? trim( (string) file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.

		// Decorative inline use: swap the standalone a11y attributes.
		$svg = str_replace(
			array( 'role="img" aria-label="&lt;em/&gt;"', '<svg ' ),
			array( 'aria-hidden="true" focusable="false"', '<svg class="wp-block-emdotnet-logo__mark" ' ),
			$svg
		);
	}

	return $svg;
}
