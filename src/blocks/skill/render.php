<?php
/**
 * Front-end render for emdotnet/skill.
 *
 * @package emdotnet
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

$emdotnet_slug   = isset( $attributes['icon'] ) ? (string) $attributes['icon'] : '';
$emdotnet_icon   = emdotnet_get_skill_icon( $emdotnet_slug );
$emdotnet_custom = isset( $attributes['customIconUrl'] ) ? (string) $attributes['customIconUrl'] : '';
$emdotnet_label  = isset( $attributes['label'] ) ? trim( wp_strip_all_tags( (string) $attributes['label'] ) ) : '';

if ( '' === $emdotnet_label && $emdotnet_icon ) {
	$emdotnet_label = $emdotnet_icon['title'];
}

// Nothing meaningful to show.
if ( ! $emdotnet_icon && '' === $emdotnet_custom ) {
	return;
}

$emdotnet_show_labels = $block->context['emdotnet/showLabels'] ?? true;

$emdotnet_wrapper = array( 'role' => 'listitem' );
if ( $emdotnet_icon ) {
	$emdotnet_wrapper['style'] = '--em-skill-brand:#' . $emdotnet_icon['hex'] . ';';
	if ( ! empty( $emdotnet_icon['dark'] ) ) {
		$emdotnet_wrapper['class'] = 'is-dark-brand';
	}
}
?>
<div <?php echo get_block_wrapper_attributes( $emdotnet_wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<span class="wp-block-emdotnet-skill__icon">
		<?php if ( '' !== $emdotnet_custom ) : ?>
			<img class="wp-block-emdotnet-skill__image" src="<?php echo esc_url( $emdotnet_custom ); ?>" alt="" loading="lazy" decoding="async" />
		<?php else : ?>
			<svg class="wp-block-emdotnet-skill__svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="<?php echo esc_attr( $emdotnet_icon['path'] ); ?>"/></svg>
		<?php endif; ?>
	</span>
	<span class="wp-block-emdotnet-skill__label<?php echo $emdotnet_show_labels ? '' : ' screen-reader-text'; ?>"><?php echo esc_html( $emdotnet_label ); ?></span>
</div>
