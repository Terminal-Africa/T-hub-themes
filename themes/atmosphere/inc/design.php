<?php
/** Atmosphere: Customizer defaults and options, styles, and the header over the photo. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Starting values for Lekki's Customizer settings. Each site can still change them. */
function atmosphere_design_defaults( $defaults ) {
	return array_merge(
		$defaults,
		array(
			'forma_ink'           => '#000000',
			'forma_paper'         => '#ffffff',
			'forma_muted'         => '#5c5c5c',
			'forma_line'          => '#dedede',
			'forma_lime'          => '#000000',
			'forma_surface'       => '#f2f2f2',
			'forma_btn_bg'        => '#000000',
			'forma_btn_text'      => '#ffffff',
			'forma_btn_outline'   => '#000000',
			'forma_body_font'     => 'inter',
			'forma_heading_font'  => 'inter',
			'forma_heading_size'  => 104,
			'forma_site_width'    => 1760,
			'forma_button_radius' => 0,
			'forma_card_radius'   => 0,
			'forma_header_style'  => 'light',
			'forma_footer_style'  => 'light',
		)
	);
}
add_filter( 'lekki_design_defaults', 'atmosphere_design_defaults' );

/** Atmosphere's own on/off options: id => [ label, help ]. All start on. */
function atmosphere_options() {
	return array(
		'atmosphere_font'    => array( __( 'Use the Atmosphere font (Archivo)', 'forma-studio' ), __( 'Turn off to use the body and heading fonts picked under Lekki: design > Fonts and sizes.', 'forma-studio' ) ),
		'atmosphere_caps'    => array( __( 'Large headings in capital letters', 'forma-studio' ), __( 'Buttons always stay in normal case.', 'forma-studio' ) ),
		'atmosphere_mono'    => array( __( 'Show photos in black and white', 'forma-studio' ), __( 'Any colour photo you add is shown in black and white. The original file is not changed.', 'forma-studio' ) ),
		'atmosphere_overlay' => array( __( 'See-through header over the home page photo', 'forma-studio' ), __( 'If this site has a logo image, also add a white version below. Without one the header stays solid.', 'forma-studio' ) ),
	);
}

function atmosphere_option( $id ) {
	return (bool) get_theme_mod( $id, true );
}

function atmosphere_customize( $c ) {
	$c->add_section(
		'atmosphere',
		array(
			'title'       => __( 'Atmosphere: style', 'forma-studio' ),
			'description' => __( 'Colours, sizes, header and footer are under Lekki: design.', 'forma-studio' ),
			'priority'    => 27,
		)
	);
	foreach ( atmosphere_options() as $id => $def ) {
		$c->add_setting( $id, array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		$c->add_control( $id, array( 'section' => 'atmosphere', 'type' => 'checkbox', 'label' => $def[0], 'description' => $def[1] ) );
	}
	$c->add_setting( 'atmosphere_white_logo', array( 'sanitize_callback' => 'absint' ) );
	$c->add_control(
		new WP_Customize_Media_Control(
			$c,
			'atmosphere_white_logo',
			array(
				'section'     => 'atmosphere',
				'mime_type'   => 'image',
				'label'       => __( 'White logo', 'forma-studio' ),
				'description' => __( 'Used while the header is see-through. A PNG or SVG with no background works best.', 'forma-studio' ),
			)
		)
	);
}
add_action( 'customize_register', 'atmosphere_customize', 50 );

/** Per-site values as CSS variables, for the site and the editor. */
function atmosphere_css() {
	$archivo = atmosphere_option( 'atmosphere_font' );
	$css     = ':root{';
	if ( $archivo ) {
		$css .= "--forma-body-font:'Archivo Atmosphere','Helvetica Neue',Arial,sans-serif;--forma-heading-font:'Archivo Atmosphere','Arial Narrow',Arial,sans-serif;";
	}
	// Condensed capitals can go much larger than a normal font at the same width.
	$css .= '--atmo-display:' . ( forma_design_value( 'forma_heading_size' ) * ( $archivo ? 2 : 1 ) ) . 'px;';
	$css .= '--atmo-fluid:' . ( $archivo ? '13.2' : '8' ) . ';--atmo-scale:' . ( $archivo ? '1' : '.7' ) . ';';
	$css .= '--atmo-tracking:' . ( $archivo ? '-.012em' : '-.035em' ) . ';';
	$css .= '--atmo-caps:' . ( atmosphere_option( 'atmosphere_caps' ) ? 'uppercase' : 'none' ) . ';';
	$css .= '--atmo-photo:' . ( atmosphere_option( 'atmosphere_mono' ) ? 'grayscale(1)' : 'none' ) . ';';
	// Buttons on dark photos: plain black buttons turn white, brand-coloured ones stay.
	$same = strtolower( forma_design_value( 'forma_btn_bg' ) ) === strtolower( forma_design_value( 'forma_ink' ) );
	$css .= '--atmo-photo-btn:' . ( $same ? '#fff' : 'var(--btn-bg)' ) . ';--atmo-photo-btn-text:' . ( $same ? '#000' : 'var(--btn-text)' ) . ';';
	return $css . '}';
}

function atmosphere_assets() {
	$version = wp_get_theme( get_stylesheet() )->get( 'Version' );
	wp_enqueue_style( 'atmosphere', get_stylesheet_directory_uri() . '/assets/atmosphere.css', array( 'thub-lekki', 'forma-quality' ), $version );
	wp_add_inline_style( 'atmosphere', atmosphere_css() );
	wp_enqueue_script( 'atmosphere', get_stylesheet_directory_uri() . '/assets/atmosphere.js', array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'atmosphere_assets', 60 );

function atmosphere_editor_styles() {
	add_editor_style( 'assets/atmosphere.css' );
}
add_action( 'after_setup_theme', 'atmosphere_editor_styles', 30 );

function atmosphere_editor_settings( $settings ) {
	$settings['styles'][] = array( 'css' => atmosphere_css() );
	return $settings;
}
add_filter( 'block_editor_settings_all', 'atmosphere_editor_settings', 20 );

/** True when this page opens with the full-height photo and the header can sit on it. */
function atmosphere_has_overlay() {
	if ( ! atmosphere_option( 'atmosphere_overlay' ) || ! is_page() || post_password_required() ) {
		return false;
	}
	if ( has_custom_logo() && ! get_theme_mod( 'atmosphere_white_logo' ) ) {
		return false;
	}
	$content = ltrim( (string) get_post_field( 'post_content', get_queried_object_id() ) );
	$first   = substr( $content, 0, (int) strpos( $content, '-->' ) );
	return 0 === strpos( $first, '<!-- wp:cover' ) && false !== strpos( $first, 'atmo-hero' );
}

function atmosphere_body_class( $classes ) {
	$classes[] = 'atmosphere';
	if ( atmosphere_has_overlay() ) {
		$classes[] = 'atmo-over';
	}
	return $classes;
}
add_filter( 'body_class', 'atmosphere_body_class' );

/** Add the white logo next to the normal one; CSS shows the right one. */
function atmosphere_white_logo( $html ) {
	$id = (int) get_theme_mod( 'atmosphere_white_logo' );
	if ( ! $id || ! $html || is_admin() || ! atmosphere_has_overlay() ) {
		return $html;
	}
	$white = wp_get_attachment_image( $id, 'full', false, array( 'class' => 'atmo-logo-white', 'alt' => '', 'loading' => 'eager' ) );
	return $white ? str_replace( '</a>', $white . '</a>', $html ) : $html;
}
add_filter( 'get_custom_logo', 'atmosphere_white_logo' );

/** Links typed as /services/ go to this site, also when it lives in a subfolder of the network. */
function atmosphere_resolve_site_links( $content ) {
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
add_filter( 'render_block', 'atmosphere_resolve_site_links' );
