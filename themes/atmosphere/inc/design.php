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
			'description' => __( 'Buttons have their own section below. Colours, sizes, header and footer are under Lekki: design.', 'forma-studio' ),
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

/** Secondary button colours that Lekki has no setting for: id => [ label, default ]. */
function atmosphere_button_colours() {
	return array(
		'atmosphere_btn2_bg'   => array( __( 'Secondary button background', 'forma-studio' ), '#ffffff' ),
		'atmosphere_btn2_text' => array( __( 'Secondary button text', 'forma-studio' ), '#000000' ),
	);
}

function atmosphere_colour( $id ) {
	$default = atmosphere_button_colours()[ $id ][1];
	$value   = sanitize_hex_color( (string) get_theme_mod( $id, $default ) );
	return $value ? $value : $default;
}

function atmosphere_is_dark( $hex ) {
	$hex = ltrim( $hex, '#' );
	$hex = 3 === strlen( $hex ) ? $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2] : $hex;
	list( $r, $g, $b ) = array_map( 'hexdec', str_split( $hex, 2 ) );
	return ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) < 70;
}

/** One place for every button setting. Lekki's own ones move here from its palette and layout sections. */
function atmosphere_customize_buttons( $c ) {
	$c->add_section(
		'atmosphere_buttons',
		array(
			'title'       => __( 'Atmosphere: buttons', 'forma-studio' ),
			'description' => __( 'These colours apply to every button on the site. When someone points at a button, its background and text colours swap. To use a secondary button in a page, select the button and pick the Secondary style.', 'forma-studio' ),
			'priority'    => 27,
		)
	);
	foreach ( atmosphere_button_colours() as $id => $def ) {
		$c->add_setting( $id, array( 'default' => $def[1], 'sanitize_callback' => 'sanitize_hex_color' ) );
		$c->add_control( new WP_Customize_Color_Control( $c, $id, array( 'section' => 'atmosphere_buttons', 'label' => $def[0] ) ) );
	}
	$order = array( 'forma_btn_bg', 'forma_btn_text', 'atmosphere_btn2_bg', 'atmosphere_btn2_text', 'forma_btn_outline', 'forma_button_radius' );
	foreach ( $order as $i => $id ) {
		$control = $c->get_control( $id );
		if ( $control ) {
			$control->section  = 'atmosphere_buttons';
			$control->priority = 10 + $i;
		}
	}
	$border = $c->get_control( 'forma_btn_outline' );
	if ( $border ) {
		$border->label       = __( 'Secondary button border', 'forma-studio' );
		$border->description = __( 'Shown on plain backgrounds. On photos the edge is chosen automatically so the button stays visible.', 'forma-studio' );
	}
}
add_action( 'customize_register', 'atmosphere_customize_buttons', 50 );

/** The editor calls WordPress's second button style "Outline"; here it is the secondary button. */
function atmosphere_name_button_style( $metadata ) {
	if ( isset( $metadata['name'], $metadata['styles'] ) && 'core/button' === $metadata['name'] ) {
		$names = array( 'fill' => __( 'Primary', 'forma-studio' ), 'outline' => __( 'Secondary', 'forma-studio' ) );
		foreach ( $metadata['styles'] as $i => $style ) {
			if ( isset( $names[ $style['name'] ] ) ) {
				$metadata['styles'][ $i ]['label'] = $names[ $style['name'] ];
			}
		}
	}
	return $metadata;
}
add_filter( 'block_type_metadata', 'atmosphere_name_button_style' );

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
	$css .= '--btn2-bg:' . atmosphere_colour( 'atmosphere_btn2_bg' ) . ';--btn2-text:' . atmosphere_colour( 'atmosphere_btn2_text' ) . ';';
	// A dark button on a dark photo or header gets a thin edge in its text colour so its shape stays visible.
	$css .= '--atmo-btn-edge:' . ( atmosphere_is_dark( forma_design_value( 'forma_btn_bg' ) ) ? 'var(--btn-text)' : 'var(--btn-bg)' ) . ';';
	$css .= '--atmo-btn2-edge:' . ( atmosphere_is_dark( atmosphere_colour( 'atmosphere_btn2_bg' ) ) ? 'var(--btn2-text)' : 'var(--btn2-bg)' ) . ';';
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
	// Same section width and side space as on the site. Lekki sets its own for the editor, so this has to be more specific.
	$settings['styles'][] = array(
		'css' => '.is-root-container.is-root-container .atmo.wrap.wrap{max-width:' . (int) forma_design_value( 'forma_site_width' ) . 'px !important;margin-left:auto !important;margin-right:auto !important;padding-left:var(--atmo-edge) !important;padding-right:var(--atmo-edge) !important;}',
	);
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
