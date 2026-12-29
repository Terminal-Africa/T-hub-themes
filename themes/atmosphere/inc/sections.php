<?php
/**
 * Every section as a pattern, so it can be added to any page: in the page
 * editor, + > Patterns > T-Hub sections. Each one lives in patterns/sections/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** File name => [ title, description ]. Titles match the other T-Hub themes. */
function atmosphere_sections() {
	return array(
		'hero'          => array( __( 'Hero', 'forma-studio' ), __( 'Full-height photo with a very large headline and two buttons. Best at the top of a page.', 'forma-studio' ) ),
		'page-title'    => array( __( 'Page title', 'forma-studio' ), __( 'Large title with a short introduction. Best at the top of a page.', 'forma-studio' ) ),
		'photo-tiles'   => array( __( 'Two photo tiles', 'forma-studio' ), __( 'Two photos side by side, each with a headline and a button.', 'forma-studio' ) ),
		'services'      => array( __( 'Services', 'forma-studio' ), __( 'Your services in a row that scrolls sideways.', 'forma-studio' ) ),
		'services-list' => array( __( 'Services (full list)', 'forma-studio' ), __( 'All your services with their descriptions and what is included.', 'forma-studio' ) ),
		'track'         => array( __( 'Track a package', 'forma-studio' ), __( 'Full-width photo with a tracking button.', 'forma-studio' ) ),
		'steps'         => array( __( 'How it works', 'forma-studio' ), __( 'A photo next to three steps and a button.', 'forma-studio' ) ),
		'about'         => array( __( 'About us', 'forma-studio' ), __( 'A heading next to your story, with two buttons.', 'forma-studio' ) ),
		'photo'         => array( __( 'Full-width photo', 'forma-studio' ), __( 'One photo from edge to edge.', 'forma-studio' ) ),
		'values'        => array( __( 'Our values', 'forma-studio' ), __( 'Three large statements, each with a short explanation.', 'forma-studio' ) ),
		'testimonial'   => array( __( 'Testimonial', 'forma-studio' ), __( 'A customer quote in large type.', 'forma-studio' ) ),
		'questions'     => array( __( 'Questions', 'forma-studio' ), __( 'Questions that open to show their answer.', 'forma-studio' ) ),
		'contact'       => array( __( 'Contact', 'forma-studio' ), __( 'A photo next to your contact details and form from Site Settings.', 'forma-studio' ) ),
		'cta'           => array( __( 'Call to action', 'forma-studio' ), __( 'Full-width photo with a centred headline and two buttons.', 'forma-studio' ) ),
	);
}

function atmosphere_register_sections() {
	register_block_pattern_category( 'thub-sections', array( 'label' => __( 'T-Hub sections', 'forma-studio' ) ) );
	foreach ( atmosphere_sections() as $name => $text ) {
		register_block_pattern(
			'atmosphere/section-' . $name,
			array(
				'title'         => $text[0],
				'description'   => $text[1],
				'categories'    => array( 'thub-sections' ),
				'viewportWidth' => 1440,
				'content'       => thub_lekki_pattern_file( 'sections/' . $name ),
			)
		);
	}
}
add_action( 'init', 'atmosphere_register_sections' );

/** Lekki's own sections are styled for Lekki, so only Atmosphere's are offered here. */
add_filter( 'thub_lekki_section_patterns', '__return_empty_array' );

/** The class names of the first block on this page, or ''. */
function atmosphere_first_section() {
	if ( ! is_page() || post_password_required() ) {
		return '';
	}
	$content = ltrim( (string) get_post_field( 'post_content', get_queried_object_id() ) );
	return preg_match( '/^<!-- wp:(?:cover|group) (\{.*?\}) -->/s', $content, $m ) ? (string) ( json_decode( $m[1], true )['className'] ?? '' ) : '';
}

/** A page that opens with a Hero or Page title section doesn't also need WordPress's own title above it. */
function atmosphere_section_body_class( $classes ) {
	if ( ! is_page_template() && preg_match( '/\batmo-(hero|title)\b/', atmosphere_first_section() ) ) {
		$classes[] = 'atmo-titled';
	}
	return $classes;
}
add_filter( 'body_class', 'atmosphere_section_body_class' );
