<?php
/**
 * Bole: Lekki with the Terminal look. Everything else (pages, blocks,
 * Customizer, T-Hub settings) comes from the parent theme, Lekki.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Starting values for the Customizer. Each site can still change them. */
function bole_design_defaults( $defaults ) {
	return array_merge(
		$defaults,
		array(
			'forma_ink'           => '#010101',
			'forma_paper'         => '#fbf9f7',
			'forma_muted'         => '#4a4744',
			'forma_line'          => '#ece3d8',
			'forma_lime'          => '#f47722',
			'forma_surface'       => '#fdeedd',
			'forma_btn_bg'        => '#f47722',
			'forma_btn_text'      => '#ffffff',
			'forma_btn_outline'   => '#010101',
			'forma_body_font'     => 'hind',
			'forma_heading_font'  => 'hind',
			'forma_button_radius' => 30,
			'forma_card_radius'   => 16,
			'forma_header_style'  => 'dark',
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
