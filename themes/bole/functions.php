<?php
/**
 * Bole: its own header styling, footer, page layouts (patterns/) and look,
 * built on Lekki. Pages, T-Hub blocks, Customizer and T-Hub settings come
 * from the parent theme, so fixes there reach Bole too.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Starting values for the Customizer. Each site can still change them. */
function bole_design_defaults( $defaults ) {
	return array_merge(
		$defaults,
		array(
			'forma_ink'           => '#0f1b27',
			'forma_paper'         => '#ffffff',
			'forma_muted'         => '#5b6b7a',
			'forma_line'          => '#e4e7ec',
			'forma_lime'          => '#ef5f23',
			'forma_surface'       => '#f4f5f7',
			'forma_btn_bg'        => '#ef5f23',
			'forma_btn_text'      => '#ffffff',
			'forma_btn_outline'   => '#0f1b27',
			'forma_body_font'     => 'inter',
			'forma_heading_font'  => 'jakarta',
			'forma_button_radius' => 8,
			'forma_card_radius'   => 16,
			'forma_header_style'  => 'light',
			'forma_footer_style'  => 'dark',
		)
	);
}
add_filter( 'lekki_design_defaults', 'bole_design_defaults' );

/** Bole's own touches, loaded after Lekki's styles. */
function bole_assets() {
	wp_enqueue_style( 'bole', get_stylesheet_directory_uri() . '/assets/bole.css', array( 'thub-lekki' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'bole_assets', 60 );

function bole_editor_styles() {
	add_editor_style( 'assets/bole.css' );
}
add_action( 'after_setup_theme', 'bole_editor_styles', 30 );

require_once __DIR__ . '/inc/home-sections.php';
require_once __DIR__ . '/inc/photos.php';

/** Bole's sections in the editor's pattern list: title, layout file, and text found only in that section. */
function bole_sections() {
	return array(
		'hero'            => array( __( 'Hero', 'forma-studio' ), 'landing-thub', '"bole-hero"' ),
		'page-title'      => array( __( 'Page title', 'forma-studio' ), 'page-about', '"bole-banner"' ),
		'about-us'        => array( __( 'About us', 'forma-studio' ), 'landing-thub', 'bole-dark-card' ),
		'our-story'       => array( __( 'Our story', 'forma-studio' ), 'page-about', 'bole-dark-card' ),
		'services'        => array( __( 'Services', 'forma-studio' ), 'landing-thub', 'wp:thub/services' ),
		'services-full'   => array( __( 'Services (full list)', 'forma-studio' ), 'page-services', 'wp:thub/services' ),
		'how-it-works'    => array( __( 'How it works', 'forma-studio' ), 'landing-thub', 'bole-steps' ),
		'why-choose-us'   => array( __( 'Why choose us', 'forma-studio' ), 'landing-thub', 'bole-why"' ),
		'testimonials'    => array( __( 'Testimonials', 'forma-studio' ), 'landing-thub', 'bole-feature__name' ),
		'questions'       => array( __( 'Questions', 'forma-studio' ), 'landing-thub', 'bole-faq__list' ),
		'questions-topic' => array( __( 'Questions on one topic', 'forma-studio' ), 'page-faq', 'bole-faq__list' ),
		'contact'         => array( __( 'Contact', 'forma-studio' ), 'page-contact', 'wp:thub/contact' ),
		'call-to-action'  => array( __( 'Call to action', 'forma-studio' ), 'page-about', 'bole-cta wrap' ),
	);
}
add_filter( 'thub_lekki_section_patterns', 'bole_sections' );
