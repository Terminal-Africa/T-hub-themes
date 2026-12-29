<?php
/**
 * Every section of the page layouts as its own pattern, so it can be added to
 * any page: in the editor, + > Patterns > T-Hub sections. The markup is cut
 * out of the layouts in patterns/, so there is only one copy of each section.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The active theme's sections: name => title, layout file, and a piece of text
 * found only in that section of the file. A child theme lists its own through
 * the filter; Lekki's are left out when the child ships its own layouts.
 */
function thub_lekki_sections() {
	$sections = array();
	if ( 'lekki' === thub_lekki_current_layout() ) {
		$sections = array(
			'hero'            => array( __( 'Hero', 'forma-studio' ), 'landing-thub', '"thub-hero wrap"' ),
			'page-title'      => array( __( 'Page title', 'forma-studio' ), 'page-about', '"thub-page-hero"' ),
			'ticker'          => array( __( 'Scrolling ticker', 'forma-studio' ), 'landing-thub', 'wp:thub/ticker' ),
			'about-us'        => array( __( 'About us', 'forma-studio' ), 'landing-thub', '"thub-about"' ),
			'our-story'       => array( __( 'Our story', 'forma-studio' ), 'page-about', 'thub-story' ),
			'numbers'         => array( __( 'Numbers', 'forma-studio' ), 'page-about', '"thub-about"' ),
			'our-values'      => array( __( 'Our values', 'forma-studio' ), 'page-about', '"thub-values"' ),
			'services'        => array( __( 'Services', 'forma-studio' ), 'landing-thub', 'wp:thub/services' ),
			'services-full'   => array( __( 'Services (full list)', 'forma-studio' ), 'page-services', 'wp:thub/services' ),
			'how-it-works'    => array( __( 'How it works', 'forma-studio' ), 'landing-thub', '"thub-steps"' ),
			'testimonial'     => array( __( 'Testimonial', 'forma-studio' ), 'landing-thub', 'thub-quote' ),
			'track-a-package' => array( __( 'Track a package', 'forma-studio' ), 'landing-thub', '"thub-track-band"' ),
			'questions'       => array( __( 'Questions', 'forma-studio' ), 'landing-thub', 'thub-faq"' ),
			'questions-topic' => array( __( 'Questions on one topic', 'forma-studio' ), 'page-faq', 'thub-faq"' ),
			'contact'         => array( __( 'Contact', 'forma-studio' ), 'page-contact', 'wp:thub/contact' ),
			'call-to-action'  => array( __( 'Call to action', 'forma-studio' ), 'page-about', 'thub-page-cta' ),
		);
	}
	return (array) apply_filters( 'thub_lekki_section_patterns', $sections );
}

/** The top-level blocks of saved block markup, as raw text. */
function thub_lekki_split_blocks( $content ) {
	preg_match_all( '#<!-- (/)?wp:.*?(/)?-->#s', $content, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
	$out   = array();
	$depth = 0;
	$start = 0;
	foreach ( $m as $tag ) {
		if ( 0 === $depth ) {
			$start = $tag[0][1];
		}
		if ( isset( $tag[1] ) && '/' === $tag[1][0] ) {
			$depth--;
		} elseif ( empty( $tag[2][0] ) ) {
			$depth++;
		}
		if ( $depth <= 0 ) {
			$depth = 0;
			$out[] = substr( $content, $start, $tag[0][1] + strlen( $tag[0][0] ) - $start );
		}
	}
	return $out;
}

function thub_lekki_register_sections() {
	register_block_pattern_category( 'thub-sections', array( 'label' => __( 'T-Hub sections', 'forma-studio' ) ) );
	register_block_pattern_category( 'thub-pages', array( 'label' => __( 'T-Hub full pages', 'forma-studio' ) ) );
	$files = array();
	foreach ( thub_lekki_sections() as $name => $section ) {
		list( $title, $file, $needle ) = $section;
		if ( ! isset( $files[ $file ] ) ) {
			$files[ $file ] = thub_lekki_split_blocks( thub_lekki_pattern_file( $file ) );
		}
		foreach ( $files[ $file ] as $block ) {
			if ( false !== strpos( $block, $needle ) ) {
				register_block_pattern(
					get_stylesheet() . '/section-' . $name,
					array( 'title' => $title, 'categories' => array( 'thub-sections' ), 'content' => $block )
				);
				break;
			}
		}
	}
}
add_action( 'init', 'thub_lekki_register_sections' );

/** Whether a block is one of the themes' full-width sections, by its class. */
function thub_lekki_is_section( $block ) {
	return (bool) preg_match( '/(^|\s)(wrap|(bole|thub|forma)-|atmo(\s|$))/', isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '' );
}

/**
 * For pages on the default template: array( has sections, starts with its own
 * page title ). Such pages are shown at full width instead of in the text column.
 */
function thub_lekki_page_sections( $post ) {
	$blocks = array_values( array_filter( parse_blocks( $post->post_content ), static function ( $b ) { return ! empty( $b['blockName'] ); } ) );
	$has    = (bool) array_filter( $blocks, 'thub_lekki_is_section' );
	$has    = (bool) apply_filters( 'thub_lekki_page_has_sections', $has, $post );
	return array( $has, $has && thub_lekki_is_section( $blocks[0] ) && false !== strpos( serialize_block( $blocks[0] ), '<h1' ) );
}
