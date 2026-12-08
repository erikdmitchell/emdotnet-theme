<?php
/**
 * Title: Footer
 * Slug: emdotnet/footer
 * Categories: emdotnet
 * Inserter: no
 * Description: Site footer with logo, copyright and social links.
 *
 * @package emdotnet
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:emdotnet/logo {"showWordmark":false,"markHeight":"1.1rem"} /-->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Erik Mitchell. Built with WordPress, naturally.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:social-links {"size":"has-normal-icon-size","className":"is-style-logos-only"} -->
<ul class="wp-block-social-links has-normal-icon-size is-style-logos-only"><!-- wp:social-link {"url":"https://github.com/erikdmitchell","service":"github"} /-->

<!-- wp:social-link {"url":"https://www.linkedin.com/in/erikdmitchell","service":"linkedin"} /-->

<!-- wp:social-link {"url":"https://instagram.com/erikdmitchell","service":"instagram"} /-->

<!-- wp:social-link {"url":"https://x.com/erikdmitchell","service":"x"} /-->

<!-- wp:social-link {"url":"https://www.facebook.com/erikdmitchell","service":"facebook"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
