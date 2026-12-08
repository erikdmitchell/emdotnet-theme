<?php
/**
 * Title: Skills
 * Slug: emdotnet/skills
 * Categories: emdotnet
 * Description: Section heading with grouped Skills logo grids.
 * Keywords: skills, stack, tools, logos
 *
 * @package emdotnet
 */

// Wrapper groups use flow layout on purpose: core gives grid layouts
// container-type: inline-size, which inflates row heights inside a vertical flex parent.
// Slugs come from assets/skill-icons.json (see bin/build-skill-icons.mjs).
$emdotnet_skill_groups = array(
	__( 'Languages', 'emdotnet' )             => array( 'php', 'typescript', 'javascript', 'html5', 'css', 'gnubash' ),
	__( 'Frameworks &amp; build', 'emdotnet' ) => array( 'wordpress', 'gutenberg', 'react', 'vuedotjs', 'tailwindcss', 'vite' ),
	__( 'Testing &amp; quality', 'emdotnet' )  => array( 'vitest', 'jest', 'zod', 'eslint', 'prettier', 'biome' ),
	__( 'DevOps, tooling &amp; AI', 'emdotnet' ) => array( 'githubactions', 'composer', 'pnpm', 'pantheon', 'newrelic', 'claude' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"skills","align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-surface-background-color has-background" id="skills" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"em-eyebrow"} -->
<p class="em-eyebrow">// skills</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Languages, frameworks &amp; tools</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"em-lead"} -->
<p class="em-lead">The stack I ship with every day, from the server to the browser to the pipeline.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><?php foreach ( $emdotnet_skill_groups as $emdotnet_group_label => $emdotnet_group_icons ) : ?><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"className":"em-group-title"} -->
<h3 class="wp-block-heading em-group-title"><?php echo wp_kses_post( $emdotnet_group_label ); ?></h3>
<!-- /wp:heading -->

<!-- wp:emdotnet/skills -->
<div role="list" class="wp-block-emdotnet-skills"><?php foreach ( $emdotnet_group_icons as $emdotnet_i => $emdotnet_icon ) : ?><?php echo $emdotnet_i ? "\n\n" : ''; ?><!-- wp:emdotnet/skill {"icon":"<?php echo esc_attr( $emdotnet_icon ); ?>"} /--><?php endforeach; ?></div>
<!-- /wp:emdotnet/skills --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
