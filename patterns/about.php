<?php
/**
 * Title: About
 * Slug: emdotnet/about
 * Categories: emdotnet
 * Description: Bio, proof-point stats and six capability cards.
 * Keywords: about, bio, services, stats
 *
 * @package emdotnet
 */

// Proof points, verified against Erik's GitHub repos (Dec 2026). Floors, not estimates.
$emdotnet_stats = array(
	array( '19k+', __( 'commits across active projects', 'emdotnet' ) ),
	array( '125+', __( 'custom REST API routes', 'emdotnet' ) ),
	array( '450+', __( 'PHPUnit test classes', 'emdotnet' ) ),
	array( '70+', __( 'CI/CD workflows', 'emdotnet' ) ),
);

$emdotnet_cards = array(
	array(
		'&lt;?',
		__( 'PHP &amp; WordPress architecture', 'emdotnet' ),
		__( 'Modern PHP 8 plugins and must-use plugins built from namespaced Composer packages, including a monorepo of reusable libraries served from a private Composer registry.', 'emdotnet' ),
	),
	array(
		'{ }',
		__( 'APIs, CLI &amp; auth', 'emdotnet' ),
		__( 'Custom REST endpoints and WP-CLI commands, a toolkit for auditing endpoint security, and an OAuth 2.1 server with Google sign-in and rotating refresh tokens.', 'emdotnet' ),
	),
	array(
		'&lt;/&gt;',
		__( 'TypeScript &amp; React apps', 'emdotnet' ),
		__( 'React and TypeScript apps built with Vite and Tailwind and embedded in WordPress: interactive assessments, Zod-validated forms, data visualizations and maps.', 'emdotnet' ),
	),
	array(
		'✓',
		__( 'Testing &amp; code quality', 'emdotnet' ),
		__( 'PHPUnit, Playwright and Vitest suites, PHPStan static analysis, and Biome, ESLint and WordPress Coding Standards, all enforced in CI.', 'emdotnet' ),
	),
	array(
		'~/',
		__( 'CI/CD &amp; DevOps', 'emdotnet' ),
		__( 'GitHub Actions pipelines for tests, automated releases and deploys, plus ops tooling for database, slow-query and New Relic audits on managed WordPress hosting.', 'emdotnet' ),
	),
	array(
		'AI',
		__( 'AI-powered development', 'emdotnet' ),
		__( 'I build with AI and for it: a Claude-powered coaching agent inside a WordPress plugin, and a team of AI review agents (security, QA, performance) in my daily workflow.', 'emdotnet' ),
	),
);
?>
<!-- wp:group {"tagName":"section","anchor":"about","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" id="about" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"className":"em-eyebrow"} -->
<p class="em-eyebrow">// about</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">WordPress, built like real software.</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:paragraph {"className":"em-lead"} -->
<p class="em-lead">I’ve been building on WordPress for well over a decade, and today I treat it like any serious software platform: typed, tested, versioned and deployed automatically.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>By day I’m a senior web developer at Boomi, where I architect the custom plugins, APIs and tooling that power the company’s WordPress sites, along with the React apps embedded in them. On my own time I build cycling and data tools: GPX route mapping and analysis, training dashboards, and an AI ride coach. If something here sounds like a fit, <a href="#contact">let’s chat</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"em-stats","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group alignwide em-stats"><?php foreach ( $emdotnet_stats as $emdotnet_stat ) : ?><!-- wp:group {"className":"em-stat","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group em-stat"><!-- wp:paragraph {"className":"em-stat__value"} -->
<p class="em-stat__value"><?php echo esc_html( $emdotnet_stat[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"em-stat__label"} -->
<p class="em-stat__label"><?php echo esc_html( $emdotnet_stat[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group alignwide"><?php foreach ( $emdotnet_cards as $emdotnet_card ) : ?><!-- wp:group {"className":"em-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group em-card" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"em-card__icon"} -->
<p class="em-card__icon"><?php echo $emdotnet_card[0]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static entity-encoded glyphs. ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo wp_kses_post( $emdotnet_card[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $emdotnet_card[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
