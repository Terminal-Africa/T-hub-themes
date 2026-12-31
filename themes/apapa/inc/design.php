<?php
/** Apapa: Customizer defaults and options, and styles for the site and the editor. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Starting values for Lekki's Customizer settings. Each site can still change them. */
function apapa_design_defaults( $defaults ) {
	return array_merge(
		$defaults,
		array(
			'forma_ink'           => '#302f2f',
			'forma_paper'         => '#ffffff',
			'forma_muted'         => '#5d695f',
			'forma_line'          => '#dce8db',
			'forma_lime'          => '#bdde4b',
			'forma_surface'       => '#f1f8ee',
			'forma_btn_bg'        => '#2f6f34',
			'forma_btn_text'      => '#ffffff',
			'forma_btn_outline'   => '#2f6f34',
			'forma_body_font'     => 'inter',
			'forma_heading_font'  => 'inter',
			'forma_heading_size'  => 76,
			'forma_site_width'    => 1180,
			'forma_button_radius' => 9,
			'forma_card_radius'   => 16,
			'forma_logo_width'    => 160,
			'forma_header_style'  => 'light',
			'forma_footer_style'  => 'dark',
		)
	);
}
add_filter( 'lekki_design_defaults', 'apapa_design_defaults' );

/** Colours Lekki has no setting for: id => [ label, help, default ]. */
function apapa_colours() {
	return array(
		'apapa_dark'      => array( __( 'Dark sections', 'forma-studio' ), __( 'Hero, call to action and other dark areas. The footer is a shade darker.', 'forma-studio' ), '#173c2b' ),
		'apapa_highlight' => array( __( 'Small headings, icons and links', 'forma-studio' ), __( 'Used on light backgrounds. The accent colour under Lekki: design > Color palette is used on dark ones.', 'forma-studio' ), '#2f6f34' ),
		'apapa_bright'    => array( __( 'Glow and hover borders', 'forma-studio' ), '', '#81d246' ),
	);
}

function apapa_colour( $id ) {
	$default = apapa_colours()[ $id ][2];
	$value   = sanitize_hex_color( (string) get_theme_mod( $id, $default ) );
	return $value ? $value : $default;
}

/** On/off options: id => [ label, help ]. All start on. */
function apapa_options() {
	return array(
		'apapa_topbar'       => array( __( 'Show the bar above the header', 'forma-studio' ), __( 'Shows the announcement and email address from Site Settings. Without an announcement it shows the site tagline.', 'forma-studio' ) ),
		'apapa_search'       => array( __( 'Show the search button in the header', 'forma-studio' ), '' ),
		'apapa_login'        => array( __( 'Show Log in in the header', 'forma-studio' ), '' ),
		'apapa_arrows'       => array( __( 'Show an arrow on main buttons', 'forma-studio' ), '' ),
		'apapa_autoplay'     => array( __( 'Change hero headlines automatically', 'forma-studio' ), __( 'Visitors can always pause them. They never move for people who asked their device for less motion.', 'forma-studio' ) ),
		'apapa_white_logo'   => array( __( 'Show the footer logo in white', 'forma-studio' ), __( 'Turn off if your logo has a solid background and shows as a white box.', 'forma-studio' ) ),
	);
}

function apapa_option( $id ) {
	return (bool) get_theme_mod( $id, true );
}

function apapa_sanitize_button( $value ) {
	return isset( apapa_header_buttons()[ $value ] ) ? $value : 'quote';
}

function apapa_customize( $c ) {
	$c->add_section(
		'apapa',
		array(
			'title'       => __( 'Apapa: style', 'forma-studio' ),
			'description' => __( 'Other colours, fonts, sizes, corners and footer details are under Lekki: design.', 'forma-studio' ),
			'priority'    => 27,
		)
	);
	foreach ( apapa_colours() as $id => $def ) {
		$c->add_setting( $id, array( 'default' => $def[2], 'sanitize_callback' => 'sanitize_hex_color' ) );
		$c->add_control( new WP_Customize_Color_Control( $c, $id, array( 'section' => 'apapa', 'label' => $def[0], 'description' => $def[1] ) ) );
	}
	$c->add_setting( 'apapa_header_button', array( 'default' => 'quote', 'sanitize_callback' => 'apapa_sanitize_button' ) );
	$c->add_control( 'apapa_header_button', array( 'section' => 'apapa', 'type' => 'select', 'label' => __( 'Header button', 'forma-studio' ), 'choices' => apapa_header_buttons() ) );
	foreach ( apapa_options() as $id => $def ) {
		$c->add_setting( $id, array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		$c->add_control( $id, array( 'section' => 'apapa', 'type' => 'checkbox', 'label' => $def[0], 'description' => $def[1] ) );
	}
}
add_action( 'customize_register', 'apapa_customize', 50 );

/** Per-site values as CSS variables, for the site and the editor. */
function apapa_css() {
	return ':root{--ap-dark:' . apapa_colour( 'apapa_dark' ) . ';--ap-hl:' . apapa_colour( 'apapa_highlight' ) . ';--ap-bright:' . apapa_colour( 'apapa_bright' )
		. ';--ap-site:' . (int) forma_design_value( 'forma_site_width' ) . 'px;--ap-display:' . (int) forma_design_value( 'forma_heading_size' ) . 'px;'
		. '--ap-scale:' . round( (int) forma_design_value( 'forma_heading_size' ) / 76, 3 ) . ';--ap-arrow:' . ( apapa_option( 'apapa_arrows' ) ? 'inline-block' : 'none' ) . ';}';
}

function apapa_assets() {
	$version = wp_get_theme( get_stylesheet() )->get( 'Version' );
	wp_enqueue_style( 'apapa', get_stylesheet_directory_uri() . '/assets/apapa.css', array( 'thub-lekki', 'forma-quality' ), $version );
	wp_add_inline_style( 'apapa', apapa_css() );
	wp_enqueue_script( 'apapa', get_stylesheet_directory_uri() . '/assets/apapa.js', array(), $version, true );
	wp_localize_script(
		'apapa',
		'apapaSlides',
		array(
			'autoplay' => apapa_option( 'apapa_autoplay' ),
			'prev'     => __( 'Show previous slide', 'forma-studio' ),
			'next'     => __( 'Show next slide', 'forma-studio' ),
			'go'       => __( 'Show slide', 'forma-studio' ),
			'pause'    => __( 'Pause', 'forma-studio' ),
			'play'     => __( 'Play', 'forma-studio' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'apapa_assets', 60 );

function apapa_editor_styles() {
	add_editor_style( 'assets/apapa.css' );
}
add_action( 'after_setup_theme', 'apapa_editor_styles', 30 );

function apapa_editor_settings( $settings ) {
	$settings['styles'][] = array( 'css' => apapa_css() );
	// Same section width and side space as on the site. Lekki sets its own for the editor, so this has to be more specific.
	$settings['styles'][] = array(
		'css' => '.is-root-container.is-root-container .wrap.wrap{max-width:calc(var(--ap-site) + 48px) !important;margin-left:auto !important;margin-right:auto !important;padding-left:24px !important;padding-right:24px !important;}',
	);
	return $settings;
}
add_filter( 'block_editor_settings_all', 'apapa_editor_settings', 20 );

function apapa_body_class( $classes ) {
	$classes[] = 'apapa';
	return $classes;
}
add_filter( 'body_class', 'apapa_body_class' );

/** Icons used in the header and cards, as paths on a 24px grid. */
function apapa_icon( $name, $size = 16 ) {
	$paths = array(
		'arrow'  => 'M5 12h14M13 6l6 6-6 6',
		'search' => 'M18 11a7 7 0 1 1-14 0 7 7 0 0 1 14 0zM20 20l-4-4',
		'menu'   => 'M4 7h16M4 12h16M4 17h16',
		'phone'  => 'M6.6 3h3l1.4 4.4-2 1.6a13 13 0 0 0 6 6l1.6-2L21 14.4v3A2.6 2.6 0 0 1 18.4 20 15.4 15.4 0 0 1 4 5.6 2.6 2.6 0 0 1 6.6 3z',
		'mail'   => 'M3 6h18v12H3zM3.5 6.5 12 13l8.5-6.5',
		'pin'    => 'M12 21s7-6.3 7-11.5a7 7 0 0 0-14 0C5 14.7 12 21 12 21zM14.5 9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z',
		'clock'  => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM12 7v5l3.5 2',
	);
	return '<svg viewBox="0 0 24 24" width="' . (int) $size . '" height="' . (int) $size . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $paths[ $name ] . '"/></svg>';
}

/** Links typed as /services/ go to this site, also when it lives in a subfolder of the network. */
function apapa_resolve_site_links( $content ) {
	if ( false === strpos( $content, 'href="/' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'~href="(/(?!/)[^"]*)"~',
		static function ( $m ) {
			$base = (string) wp_parse_url( home_url(), PHP_URL_PATH );
			return '' !== $base && 0 === strpos( $m[1], $base . '/' ) ? $m[0] : 'href="' . esc_url( home_url( $m[1] ) ) . '"';
		},
		$content
	);
}
add_filter( 'render_block', 'apapa_resolve_site_links' );
