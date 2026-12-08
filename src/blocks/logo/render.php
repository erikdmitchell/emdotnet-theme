<?php
/**
 * Front-end render for emdotnet/logo.
 *
 * @package emdotnet
 *
 * @var array $attributes Block attributes.
 */

$emdotnet_wordmark = trim( (string) ( $attributes['wordmark'] ?? '' ) );
if ( '' === $emdotnet_wordmark ) {
	$emdotnet_wordmark = get_bloginfo( 'name' );
}

$emdotnet_show_wordmark = ! empty( $attributes['showWordmark'] );
$emdotnet_height        = preg_match( '/^\d*\.?\d+(rem|px|em)$/', (string) ( $attributes['markHeight'] ?? '' ) ) ? $attributes['markHeight'] : '1.5rem';

$emdotnet_wrapper = get_block_wrapper_attributes(
	array( 'style' => '--em-logo-height:' . $emdotnet_height . ';' )
);
?>
<div <?php echo $emdotnet_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<a class="wp-block-emdotnet-logo__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"<?php echo $emdotnet_show_wordmark ? '' : ' aria-label="' . esc_attr( $emdotnet_wordmark ) . '"'; ?>>
		<?php echo emdotnet_get_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme-bundled SVG. ?>
		<?php if ( $emdotnet_show_wordmark ) : ?>
			<span class="wp-block-emdotnet-logo__wordmark"><?php echo esc_html( $emdotnet_wordmark ); ?></span>
		<?php endif; ?>
	</a>
</div>
