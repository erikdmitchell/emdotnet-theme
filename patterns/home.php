<?php
/**
 * Title: Homepage
 * Slug: emdotnet/home
 * Categories: emdotnet
 * Block Types: core/post-content
 * Post Types: page
 * Description: The full single-page layout: hero, about, skills and contact.
 * Keywords: home, homepage, landing, one page
 *
 * @package emdotnet
 */

foreach ( array( 'hero', 'about', 'skills', 'contact' ) as $emdotnet_section ) {
	include __DIR__ . '/' . $emdotnet_section . '.php';
	echo "\n\n";
}
