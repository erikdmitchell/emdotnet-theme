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

// Portrait from the media library (attachment 527 on erikmitchell.net).
$emdotnet_portrait = wp_get_attachment_image_url( 527, 'large' );
if ( ! $emdotnet_portrait ) {
	$emdotnet_portrait = get_theme_file_uri( 'assets/images/favicon.svg' );
}
?>
<!-- wp:group {"tagName":"section","anchor":"top","align":"full","className":"em-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull em-hero" id="top" style="padding-top:var(--wp--preset--spacing--90);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"60%","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:paragraph {"className":"em-eyebrow"} -->
<p class="em-eyebrow">// WordPress &amp; web developer</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Hi, I’m Erik. I build things for the <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">web</mark>.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"em-lead"} -->
<p class="em-lead">A senior web developer specializing in WordPress: block themes, custom blocks, plugins, and the PHP and JavaScript that hold it all together. Also a father, cyclist and all around rugged man.</p>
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
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:image {"id":527,"width":"360px","aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none","align":"center","className":"em-portrait"} -->
<figure class="wp-block-image aligncenter size-large is-resized em-portrait"><img src="<?php echo esc_url( $emdotnet_portrait ); ?>" alt="<?php esc_attr_e( 'Erik Mitchell', 'emdotnet' ); ?>" class="wp-image-527" style="aspect-ratio:1;object-fit:cover;width:360px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
