<?php
/**
 * Title: Hero
 * Slug: emdotnet/hero
 * Categories: emdotnet
 * Description: Intro with headline, short bio, calls to action and portrait.
 * Keywords: hero, intro, banner
 *
 * @package emdotnet
 */

// Portrait: find profile-pic.png in the media library by filename, since its
// attachment ID differs between environments.
$emdotnet_portrait_id = 0;
$emdotnet_portrait_q  = get_posts(
	array(
		'post_type'              => 'attachment',
		'post_status'            => 'inherit',
		'posts_per_page'         => 1,
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
		'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Runs only when patterns register.
			array(
				'key'     => '_wp_attached_file',
				'value'   => '/profile-pic.png',
				'compare' => 'LIKE',
			),
		),
	)
);
if ( $emdotnet_portrait_q ) {
	$emdotnet_portrait_id = (int) $emdotnet_portrait_q[0];
}

$emdotnet_portrait = $emdotnet_portrait_id ? wp_get_attachment_image_url( $emdotnet_portrait_id, 'large' ) : '';
if ( ! $emdotnet_portrait ) {
	$emdotnet_portrait_id = 0;
	$emdotnet_portrait    = get_theme_file_uri( 'assets/images/favicon.svg' );
}

$emdotnet_image_attrs = array(
	'width'           => '360px',
	'aspectRatio'     => '1',
	'scale'           => 'cover',
	'sizeSlug'        => 'large',
	'linkDestination' => 'none',
	'align'           => 'center',
	'className'       => 'em-portrait',
);
if ( $emdotnet_portrait_id ) {
	$emdotnet_image_attrs = array( 'id' => $emdotnet_portrait_id ) + $emdotnet_image_attrs;
}
?>
<!-- wp:group {"tagName":"section","anchor":"top","align":"full","className":"em-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull em-hero" id="top" style="padding-top:var(--wp--preset--spacing--90);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"60%","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:paragraph {"className":"em-eyebrow"} -->
<p class="em-eyebrow">// WordPress platform engineer</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Hi, I’m Erik. I build <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">modern WordPress</mark>.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"em-lead"} -->
<p class="em-lead">Senior web developer specializing in WordPress platform engineering: PHP 8 plugin architecture, REST APIs and auth, and TypeScript + React apps, end to end: typed, tested and shipped through CI. Also a father, cyclist and all around rugged man.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Get in touch</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","linkTarget":"_blank","rel":"noreferrer noopener"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://github.com/erikdmitchell" target="_blank" rel="noreferrer noopener">View my GitHub</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:image <?php echo wp_json_encode( $emdotnet_image_attrs ); ?> -->
<figure class="wp-block-image aligncenter size-large is-resized em-portrait"><img src="<?php echo esc_url( $emdotnet_portrait ); ?>" alt="<?php esc_attr_e( 'Erik Mitchell', 'emdotnet' ); ?>" <?php echo $emdotnet_portrait_id ? 'class="wp-image-' . (int) $emdotnet_portrait_id . '" ' : ''; ?>style="aspect-ratio:1;object-fit:cover;width:360px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
