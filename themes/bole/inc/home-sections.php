<?php
/**
 * Home page sections with an on/off switch in the Customizer. The text lives
 * in the page as normal blocks; a section that is off stays in the editor and
 * is only left out of the public page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Setting => label and starting value. */
function bole_home_sections() {
	return array(
		'bole_show_why'          => array( __( 'Show "Why choose us"', 'forma-studio' ), false ),
		'bole_show_testimonials' => array( __( 'Show Testimonials', 'forma-studio' ), true ),
	);
}

add_action(
	'customize_register',
	static function ( $c ) {
		$c->add_section(
			'bole_home_sections',
			array(
				'title'       => __( 'Bole: home page sections', 'forma-studio' ),
				'description' => __( 'Choose which sections visitors see. Edit their text in Pages > Home; a section that is off still shows in the editor.', 'forma-studio' ),
				'priority'    => 29,
			)
		);
		foreach ( bole_home_sections() as $id => $section ) {
			$c->add_setting( $id, array( 'default' => $section[1], 'sanitize_callback' => 'rest_sanitize_boolean' ) );
			$c->add_control( $id, array( 'section' => 'bole_home_sections', 'label' => $section[0], 'type' => 'checkbox' ) );
		}
	}
);

/** Which switch a block belongs to, or ''. Testimonials has no class of its own on existing pages. */
function bole_home_section_of( $block ) {
	$class = isset( $block['attrs']['className'] ) ? ' ' . $block['attrs']['className'] . ' ' : '';
	if ( false === strpos( $class, ' bole-section ' ) ) {
		return '';
	}
	if ( false !== strpos( $class, ' bole-why ' ) ) {
		return 'bole_show_why';
	}
	foreach ( $block['innerBlocks'] as $inner ) {
		if ( isset( $inner['attrs']['className'] ) && false !== strpos( ' ' . $inner['attrs']['className'] . ' ', ' bole-reviews ' ) ) {
			return 'bole_show_testimonials';
		}
	}
	return '';
}

add_filter(
	'render_block_core/group',
	static function ( $html, $block ) {
		if ( ! is_front_page() ) {
			return $html;
		}
		$id = bole_home_section_of( $block );
		return ( $id && ! get_theme_mod( $id, bole_home_sections()[ $id ][1] ) ) ? '' : $html;
	},
	10,
	2
);

/**
 * Where the section holding $class starts in saved page content, or false.
 * Works on the raw text: rebuilding the page from parsed blocks would rewrite
 * it, and Lekki would no longer recognise an untouched layout.
 */
function bole_section_start( $content, $class ) {
	$pos = strpos( $content, $class );
	if ( false === $pos || ! preg_match_all( '/<!-- wp:group \{[^\n]*"className":"(?:[^"]* )?bole-section[ "]/', substr( $content, 0, $pos + strlen( $class ) ), $m, PREG_OFFSET_CAPTURE ) ) {
		return false;
	}
	return end( $m[0] )[1];
}

/** The "Why choose us" section from Bole's home layout, where it sits right above Testimonials. */
function bole_why_section() {
	$layout = thub_lekki_landing_content();
	$start  = bole_section_start( $layout, 'bole-why' );
	$end    = bole_section_start( $layout, 'bole-feature__name' ); // Only Testimonials has names.
	return ( false === $start || false === $end ) ? '' : substr( $layout, $start, $end - $start );
}

// To put the section back after deleting it from the page.
add_action(
	'init',
	static function () {
		register_block_pattern( 'bole/why-choose-us', array( 'title' => __( 'Why choose us', 'forma-studio' ), 'categories' => array( 'featured' ), 'content' => bole_why_section() ) );
	}
);

/**
 * Home pages made before Bole 2.3 get the section above Testimonials, once.
 * It is switched off by default, so the site looks the same until it's turned on.
 */
function bole_add_why_section() {
	if ( get_theme_mod( 'bole_why_added' ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$home = get_post( (int) get_option( 'page_on_front' ) );
	if ( ! get_option( 'page_on_front' ) || ! $home ) {
		return;
	}
	$found = false !== strpos( $home->post_content, 'bole-why' );
	if ( ! $found ) {
		$at      = bole_section_start( $home->post_content, 'bole-reviews' );
		$content = false === $at ? '' : substr_replace( $home->post_content, bole_why_section(), $at, 0 );
		// Only if both really are sections of the page, side by side.
		$ids = array_filter( array_map( 'bole_home_section_of', parse_blocks( $content ) ) );
		if ( array( 'bole_show_why', 'bole_show_testimonials' ) === array_values( $ids ) ) {
			// Our own markup plus what is already saved, so there is nothing to
			// filter. Without this, the site admin's visit could strip content
			// that a super admin added.
			$kses = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
			if ( $kses ) {
				kses_remove_filters();
			}
			$saved = wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $content ) ) );
			if ( $kses ) {
				kses_init_filters();
			}
			$found = (bool) $saved;
		}
	}
	if ( $found ) {
		set_theme_mod( 'bole_why_added', 1 );
	}
}
// After Lekki's own page setup (priority 10).
add_action( 'admin_init', 'bole_add_why_section', 20 );
