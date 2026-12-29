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
