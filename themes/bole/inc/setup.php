<?php
/**
 * Core theme supports. Keep brand-neutral: nothing site-specific here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', [
		'height'      => 64,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_editor_style( 'assets/css/theme.css' );
} );

/**
 * Every section of a page on these sites is one of our ACF blocks, so the
 * only thing a site editor should be able to drop in is: our blocks, core
 * group/columns for arranging them, and core paragraph/heading for odd
 * one-off copy. This keeps every client site visually consistent without
 * locking the page down to a fixed template.
 */
add_filter( 'allowed_block_types_all', function ( $allowed, $editor_context ) {
	if ( empty( $editor_context->post ) ) {
		return $allowed;
	}
	return [
		// ACF always registers blocks under the "acf/" namespace — the
		// "category" passed to acf_register_block_type (inc/blocks.php)
		// only controls inserter grouping, it is not part of the name.
		'acf/announcement-bar',
		'acf/hero',
		'acf/stats-bar',
		'acf/trusted-couriers',
		'acf/services-list',
		'acf/how-it-works',
		'acf/testimonial',
		'acf/faq',
		'acf/cta',
		'acf/contact-info',
		'acf/site-footer',
		'acf/header-actions',
		'acf/services-teaser',
		'acf/privacy-policy',
		'acf/terms-of-use',
		'core/group',
		'core/columns',
		'core/column',
		'core/paragraph',
		'core/heading',
		'core/image',
		'core/list',
		'core/separator',
		'core/spacer',
		// Needed to edit the header/footer template parts (logo, menu, CTA button).
		'core/site-logo',
		'core/site-title',
		'core/navigation',
		'core/buttons',
		'core/button',
		'core/html',
		'core/template-part',
		'core/post-title',
		'core/post-content',
	];
}, 10, 2 );
