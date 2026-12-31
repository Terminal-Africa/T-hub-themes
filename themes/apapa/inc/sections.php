<?php
/** Apapa's sections in the editor's pattern list, and sections that hide when there is nothing to show. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Title, layout file, and text found only in that section. Lekki cuts them out of the layouts. */
function apapa_sections() {
	return array(
		'hero'          => array( __( 'Hero', 'forma-studio' ), 'landing-thub', 'apapa-hero"' ),
		'page-title'    => array( __( 'Page title', 'forma-studio' ), 'page-about', 'apapa-banner"' ),
		'page-photo'    => array( __( 'Page title with photo', 'forma-studio' ), 'page-services', 'apapa-banner has-photo"' ),
		'highlights'    => array( __( 'Three highlights', 'forma-studio' ), 'landing-thub', 'apapa-proof"' ),
		'services'      => array( __( 'Services', 'forma-studio' ), 'landing-thub', 'wp:thub/services' ),
		'services-list' => array( __( 'Services (full list)', 'forma-studio' ), 'page-services', 'wp:thub/services' ),
		'who-we-help'   => array( __( 'Who we help', 'forma-studio' ), 'landing-thub', 'apapa-rows' ),
		'how-it-works'  => array( __( 'How it works', 'forma-studio' ), 'landing-thub', 'apapa-feature' ),
		'process'       => array( __( 'Process cards', 'forma-studio' ), 'page-services', 'apapa-process' ),
		'posts'         => array( __( 'Latest posts', 'forma-studio' ), 'landing-thub', 'apapa-guides' ),
		'story'         => array( __( 'Our story', 'forma-studio' ), 'page-about', 'apapa-story' ),
		'mission'       => array( __( 'Mission and vision', 'forma-studio' ), 'page-about', 'apapa-purpose' ),
		'values'        => array( __( 'Our values', 'forma-studio' ), 'page-about', 'apapa-values' ),
		'big-number'    => array( __( 'One big number', 'forma-studio' ), 'page-about', 'apapa-stat' ),
		'checklist'     => array( __( 'Text with checklist', 'forma-studio' ), 'page-about', 'apapa-panel' ),
		'questions'     => array( __( 'Questions', 'forma-studio' ), 'page-contact', 'apapa-faq' ),
		'contact'       => array( __( 'Contact', 'forma-studio' ), 'page-contact', 'wp:thub/contact' ),
		'map'           => array( __( 'Map', 'forma-studio' ), 'page-contact', 'apapa-location' ),
		'cta'           => array( __( 'Call to action', 'forma-studio' ), 'landing-thub', 'apapa-cta"' ),
	);
}
add_filter( 'thub_lekki_section_patterns', 'apapa_sections' );

/** Published posts other than the sample one WordPress makes on every new site. */
function apapa_has_posts() {
	$posts = get_posts( array( 'numberposts' => 2, 'post_status' => 'publish' ) );
	foreach ( $posts as $post ) {
		if ( 'hello-world' !== $post->post_name ) {
			return true;
		}
	}
	return false;
}

function apapa_hide_empty_sections( $html, $block ) {
	$class = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
	if ( false === strpos( $class, ' thub-section ' ) ) {
		return $html;
	}
	if ( false !== strpos( $class, ' apapa-solutions ' ) ) {
		return thub_lekki_services( 1 ) ? $html : '';
	}
	if ( false !== strpos( $class, ' apapa-guides ' ) ) {
		if ( ! apapa_has_posts() ) {
			return '';
		}
		// "View all posts" goes to the page picked under Settings > Reading, and is left out without one.
		$blog = (int) get_option( 'page_for_posts' );
		return $blog ? str_replace( 'href="#blog"', 'href="' . esc_url( get_permalink( $blog ) ) . '"', $html ) : preg_replace( '~<p[^>]*>\s*<a href="#blog">.*?</a>\s*</p>~s', '', $html );
	}
	return $html;
}
add_filter( 'render_block_core/group', 'apapa_hide_empty_sections', 10, 2 );

/** Keep that sample post out of the Latest posts section too. */
function apapa_skip_sample_post( $query, $block ) {
	$sample = empty( $block->context['query']['inherit'] ) ? get_page_by_path( 'hello-world', OBJECT, 'post' ) : null;
	if ( $sample ) {
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), array( $sample->ID ) );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'apapa_skip_sample_post', 10, 2 );
