<?php
/**
 * T-Hub integration for Lekki.
 *
 * Everything that changes per customer comes from the T-Hub Core plugin
 * (Site Settings, Services, legal text) or from this site's Customizer.
 * Nothing here is customer specific.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** A Site Settings value from T-Hub Core, or $default when it's empty or the plugin is off. */
function thub_lekki_setting( $field, $default = '' ) {
	return function_exists( 'thub_site_setting' ) ? thub_site_setting( $field, $default ) : $default;
}

/** Link resolver shared with T-Hub Core: #book, #quote, #track, #login, #signup and /site-paths/. */
function thub_lekki_link( $url ) {
	if ( function_exists( 'thub_link' ) ) {
		return thub_link( $url );
	}
	$url = (string) $url;
	$key = strtolower( ltrim( $url, '#' ) );
	if ( '' !== $url && '#' === $url[0] && function_exists( 'thub_app_link' ) && in_array( $key, array( 'book', 'quote', 'track', 'login', 'signup' ), true ) ) {
		$app = thub_app_link( $key );
		return $app ? $app : home_url( '/contact/' );
	}
	return ( '' !== $url && '/' === $url[0] && 0 !== strpos( $url, '//' ) ) ? home_url( $url ) : $url;
}

/** Text logo: the Customizer brand text, else the Site Title. */
function thub_lekki_brand() {
	$brand = trim( (string) get_theme_mod( 'forma_brand', '' ) );
	return '' !== $brand ? $brand : get_bloginfo( 'name' );
}

/** Thin announcement bar above the header, from Site Settings. */
function thub_lekki_announcement() {
	$text = thub_lekki_setting( 'announcement_text', '' );
	if ( ! $text ) {
		return;
	}
	printf(
		'<div class="thub-announcement"><span>%1$s</span> <a href="%2$s">%3$s</a></div>',
		esc_html( $text ),
		esc_url( thub_lekki_link( '#quote' ) ),
		esc_html__( 'Get a quote →', 'forma-studio' )
	);
}

/** Log in and Sign up, pointing at this site's T-Hub app. */
function thub_lekki_header_actions() {
	if ( ! function_exists( 'thub_app_link' ) ) {
		return;
	}
	printf(
		'<a class="thub-login" href="%1$s">%2$s</a><a class="btn thub-signup" href="%3$s">%4$s</a>',
		esc_url( thub_lekki_link( '#login' ) ),
		esc_html__( 'Log in', 'forma-studio' ),
		esc_url( thub_lekki_link( '#signup' ) ),
		esc_html__( 'Sign up', 'forma-studio' )
	);
}

/** Social links from Site Settings as [ label, url ] pairs. */
function thub_lekki_socials() {
	$out  = array();
	$rows = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : null;
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			if ( ! empty( $row['url'] ) && ! empty( $row['label'] ) ) {
				$out[] = array( $row['label'], $row['url'] );
			}
		}
	}
	return $out;
}

/** Published services, in menu order. */
function thub_lekki_services( $limit = -1 ) {
	if ( ! post_type_exists( 'service' ) ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'service',
			'posts_per_page' => $limit,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		)
	);
}

/** Footer link columns: services, company and the app. */
function thub_lekki_footer_columns() {
	$services = thub_lekki_services( 6 );
	$company  = array(
		array( __( 'About us', 'forma-studio' ), '/about/' ),
		array( __( 'Contact', 'forma-studio' ), '/contact/' ),
		array( __( 'Track shipment', 'forma-studio' ), '#track' ),
		array( __( 'Get a quote', 'forma-studio' ), '#quote' ),
		array( __( 'Terms of use', 'forma-studio' ), '/terms-of-use/' ),
		array( __( 'Privacy policy', 'forma-studio' ), '/privacy-policy/' ),
	);
	echo '<div class="footerlinks">';
	if ( $services ) {
		echo '<div><strong>' . esc_html__( 'Services', 'forma-studio' ) . '</strong>';
		foreach ( $services as $post ) {
			echo '<a href="' . esc_url( home_url( '/services/#' . $post->post_name ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>';
		}
		echo '</div>';
	}
	echo '<div><strong>' . esc_html__( 'Company', 'forma-studio' ) . '</strong>';
	foreach ( $company as $link ) {
		echo '<a href="' . esc_url( thub_lekki_link( $link[1] ) ) . '">' . esc_html( $link[0] ) . '</a>';
	}
	echo '</div></div>';
}

/**
 * Let block content use the app shortcuts too: any href="#book", "#quote",
 * "#track", "#login" or "#signup" in a block (buttons, links) is pointed at
 * this site's app when the page is shown.
 */
function thub_lekki_resolve_block_links( $content ) {
	if ( false === strpos( $content, 'href="#' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'/href="#(book|quote|track|login|signup)"/i',
		static function ( $m ) {
			return 'href="' . esc_url( thub_lekki_link( '#' . strtolower( $m[1] ) ) ) . '"';
		},
		$content
	);
}
add_filter( 'render_block', 'thub_lekki_resolve_block_links' );

/** Menu items whose URL is a shortcut (#track, #book …) or a site path go to the right place. */
function thub_lekki_resolve_menu_link( $atts ) {
	if ( ! empty( $atts['href'] ) && preg_match( '/^#(book|quote|track|login|signup)$/i', $atts['href'] ) ) {
		$atts['href'] = thub_lekki_link( strtolower( $atts['href'] ) );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'thub_lekki_resolve_menu_link' );

/** Small link for logged-in editors showing where a shortcode's text is edited. */
function thub_lekki_edit_hint( $label, $path ) {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return '';
	}
	return '<p class="thub-edit-hint"><a href="' . esc_url( admin_url( $path ) ) . '">✎ ' . esc_html( $label ) . '</a></p>';
}

/** Stroke icon for a service: the icon picked in T-Hub Core, else one by position. */
function thub_lekki_service_icon( $slug, $index = 0 ) {
	$paths = array(
		'globe'   => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zM2 12h20M12 2c3 3 3 17 0 20M12 2c-3 3-3 17 0 20',
		'truck'   => 'M1 6h14v10H1zM15 10h4l3 3v3h-7zM5 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM18 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4z',
		'import'  => 'M12 3v12M7 10l5 5 5-5M4 21h16',
		'customs' => 'M9 12l2 2 4-4M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6z',
		'package' => 'M21 8l-9-5-9 5 9 5zM3 8v8l9 5 9-5V8M12 13v8',
		'consult' => 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z',
	);
	if ( ! isset( $paths[ $slug ] ) ) {
		$keys = array_keys( $paths );
		$slug = $keys[ $index % count( $keys ) ];
	}
	return '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr( $paths[ $slug ] ) . '"/></svg>';
}

/** [thub_services] — every published service as a card grid. */
function thub_lekki_services_shortcode( $atts = array() ) {
	$atts     = is_array( $atts ) ? $atts : array();
	$compact  = ! empty( $atts['compact'] ) && 'false' !== $atts['compact'];
	$services = thub_lekki_services();
	if ( ! $services ) {
		// Only in the block editor's preview (a REST request), never on the site itself.
		return defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'No services yet. Add them under Services > Add New.', 'forma-studio' ) . '</p>' : '';
	}
	if ( $compact ) {
		$page = get_page_by_path( 'services' );
		$base = $page ? get_permalink( $page ) : home_url( '/services/' );
		$html = '<div class="thub-services thub-services--compact">';
		foreach ( $services as $i => $post ) {
			$body  = function_exists( 'get_field' ) ? (string) get_field( 'body', $post->ID ) : '';
			$icon  = function_exists( 'get_field' ) ? (string) get_field( 'icon', $post->ID ) : '';
			$html .= '<a class="thub-service thub-service--compact" href="' . esc_url( $base . '#' . $post->post_name ) . '">';
			$html .= '<span class="thub-service__icon">' . thub_lekki_service_icon( $icon, $i ) . '</span>';
			$html .= '<h3>' . esc_html( get_the_title( $post ) ) . '</h3>';
			if ( $body ) {
				$html .= '<p>' . esc_html( wp_trim_words( $body, 14 ) ) . '</p>';
			}
			$html .= '<span class="thub-service__more">' . esc_html__( 'Learn more', 'forma-studio' ) . ' <span aria-hidden="true">→</span></span></a>';
		}
		return $html . '</div>' . thub_lekki_edit_hint( __( 'Edit services under Services in the admin menu', 'forma-studio' ), 'edit.php?post_type=service' );
	}
	$html = '<div class="thub-services">';
	foreach ( $services as $i => $post ) {
		$body     = function_exists( 'get_field' ) ? get_field( 'body', $post->ID ) : '';
		$features = function_exists( 'get_field' ) ? get_field( 'features', $post->ID ) : array();
		$html    .= '<div class="thub-service" id="' . esc_attr( $post->post_name ) . '">';
		$html    .= '<p class="eyebrow">' . esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ) . '</p>';
		$html    .= '<h3>' . esc_html( get_the_title( $post ) ) . '</h3>';
		if ( $body ) {
			$html .= '<p>' . esc_html( $body ) . '</p>';
		}
		if ( is_array( $features ) && $features ) {
			$html .= '<ul class="thub-service__features">';
			foreach ( $features as $f ) {
				if ( ! empty( $f['text'] ) ) {
					$html .= '<li>' . esc_html( $f['text'] ) . '</li>';
				}
			}
			$html .= '</ul>';
		}
		$html .= '</div>';
	}
	return $html . '</div>' . thub_lekki_edit_hint( __( 'Edit services under Services in the admin menu', 'forma-studio' ), 'edit.php?post_type=service' );
}
add_shortcode( 'thub_services', 'thub_lekki_services_shortcode' );

/** [thub_contact] — contact details from Site Settings plus the WPForms form. */
function thub_lekki_contact_shortcode() {
	$rows = array(
		__( 'Phone', 'forma-studio' )  => thub_lekki_setting( 'phone' ),
		__( 'Email', 'forma-studio' )  => thub_lekki_setting( 'email' ),
		__( 'Office', 'forma-studio' ) => thub_lekki_setting( 'address' ),
		__( 'Hours', 'forma-studio' )  => thub_lekki_setting( 'hours' ),
	);
	$html = '<div class="thub-contact"><dl class="thub-contact__details">';
	foreach ( $rows as $label => $value ) {
		if ( $value ) {
			$html .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . nl2br( esc_html( $value ) ) . '</dd></div>';
		}
	}
	$html .= '</dl>';
	$form  = thub_lekki_setting( 'form_shortcode', '' );
	if ( $form ) {
		$html .= '<div class="thub-contact__form">' . do_shortcode( $form ) . '</div>';
	} elseif ( current_user_can( 'edit_posts' ) ) {
		$html .= '<p class="thub-contact__note">' . esc_html__( 'Paste a WPForms shortcode into Site Settings > Contact form to show the form here.', 'forma-studio' ) . '</p>';
	}
	$html .= '</div>';
	return $html . thub_lekki_edit_hint( __( 'Edit contact details in Site Settings', 'forma-studio' ), 'admin.php?page=site-settings' );
}
add_shortcode( 'thub_contact', 'thub_lekki_contact_shortcode' );

/** [thub_legal type="privacy|terms"] — the shared legal text from T-Hub Core. */
function thub_lekki_legal_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'type' => 'privacy' ), $atts );
	$fn   = 'terms' === $atts['type'] ? 'thub_terms_of_use_body' : 'thub_privacy_policy_body';
	if ( ! function_exists( $fn ) || ! function_exists( 'thub_legal_tokens' ) ) {
		return '';
	}
	$tokens                       = thub_legal_tokens();
	$tokens['{{effective_date}}'] = get_the_date();
	return '<div class="bole-legal thub-legal">' . wp_kses_post( strtr( call_user_func( $fn ), $tokens ) ) . '</div>' . thub_lekki_edit_hint( __( 'Company name, country and data law come from Site Settings > Legal', 'forma-studio' ), 'admin.php?page=site-settings' );
}
add_shortcode( 'thub_legal', 'thub_lekki_legal_shortcode' );

/** Styles for the T-Hub pieces, after the theme's own. */
function thub_lekki_assets() {
	wp_enqueue_style( 'thub-lekki', get_template_directory_uri() . '/assets/thub.css', array( 'forma-design' ), wp_get_theme( get_template() )->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'thub_lekki_assets', 50 );

/** The T-Hub logistics landing page as a pattern. */
function thub_lekki_landing_content() {
	return thub_lekki_pattern_file( 'landing-thub' );
}
/** A page layout from patterns/. A child theme (like Bole) can ship its own copy. */
function thub_lekki_pattern_file( $name ) {
	foreach ( array( get_stylesheet_directory(), get_template_directory() ) as $dir ) {
		$file = $dir . '/patterns/' . $name . '.html';
		if ( file_exists( $file ) ) {
			return str_replace( '{{theme_uri}}', get_stylesheet_directory_uri(), (string) file_get_contents( $file ) );
		}
	}
	return '';
}
function thub_lekki_patterns() {
	foreach ( array( 'page-about' => __( 'T-Hub About page', 'forma-studio' ), 'page-services' => __( 'T-Hub Services page', 'forma-studio' ), 'page-contact' => __( 'T-Hub Contact page', 'forma-studio' ), 'page-faq' => __( 'T-Hub FAQ page', 'forma-studio' ) ) as $name => $title ) {
		register_block_pattern( 'thub/lekki-' . $name, array( 'title' => $title, 'categories' => array( 'thub-pages' ), 'content' => thub_lekki_pattern_file( $name ) ) );
	}
	register_block_pattern(
		'thub/lekki-landing',
		array(
			'title'       => __( 'T-Hub logistics landing', 'forma-studio' ),
			'description' => __( 'Hero, about, services, how it works and contact, wired to Site Settings.', 'forma-studio' ),
			'categories'  => array( 'thub-pages' ),
			'content'     => thub_lekki_landing_content(),
		)
	);
}
add_action( 'init', 'thub_lekki_patterns' );

/** Warn admins when T-Hub Core is missing. */
add_action(
	'admin_notices',
	static function () {
		if ( function_exists( 'thub_site_setting' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p>' . esc_html__( 'The Lekki theme needs the T-Hub Core plugin. Ask a network admin to network-activate it.', 'forma-studio' ) . '</p></div>';
	}
);

/**
 * First activation on a site: create the starter pages and menu, only
 * where they don't exist yet. Existing content is never changed.
 */
function thub_lekki_activate() {
	$pages = array(
		'home'           => array( __( 'Home', 'forma-studio' ), 'template-landing.php', thub_lekki_landing_content() ),
		'about'          => array( __( 'About', 'forma-studio' ), 'template-landing.php', thub_lekki_pattern_file( 'page-about' ) ),
		'services'       => array( __( 'Services', 'forma-studio' ), 'template-landing.php', thub_lekki_pattern_file( 'page-services' ) ),
		'contact'        => array( __( 'Contact', 'forma-studio' ), 'template-landing.php', thub_lekki_pattern_file( 'page-contact' ) ),
		'faq'            => array( __( 'FAQ', 'forma-studio' ), 'template-landing.php', thub_lekki_pattern_file( 'page-faq' ) ),
		'privacy-policy' => array( __( 'Privacy Policy', 'forma-studio' ), '', '<!-- wp:thub/legal /-->' ),
		'terms-of-use'   => array( __( 'Terms of Use', 'forma-studio' ), '', '<!-- wp:thub/legal {"type":"terms"} /-->' ),
	);
	$layouts = array( 'home' => 'landing-thub', 'about' => 'page-about', 'services' => 'page-services', 'contact' => 'page-contact', 'faq' => 'page-faq' );
	$ids     = array();
	foreach ( $pages as $slug => $page ) {
		$existing = 'home' === $slug && get_option( 'page_on_front' ) ? get_post( (int) get_option( 'page_on_front' ) ) : null;
		$existing = $existing ? $existing : get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			// Swap content the theme itself made for this theme's layout:
			// pages from the old ACF-block theme, old starter text, and the
			// untouched layout of another T-Hub theme (Lekki <-> Bole).
			// WordPress keeps the old version as a revision.
			$old_seeds   = array(
				'about'    => 'Tell your story here: how long you have been shipping, what you specialise in, and why customers trust you.',
				'services' => "<!-- wp:shortcode -->\n[thub_services]\n<!-- /wp:shortcode -->",
				'contact'  => "<!-- wp:shortcode -->\n[thub_contact]\n<!-- /wp:shortcode -->",
			);
			$old_seed    = isset( $old_seeds[ $slug ] ) && ( trim( $existing->post_content ) === $old_seeds[ $slug ] || ( 'about' === $slug && false !== strpos( $existing->post_content, $old_seeds['about'] ) && strlen( $existing->post_content ) < 300 ) );
			$old_landing = 'home' === $slug && false !== strpos( $existing->post_content, 'forma-landing-hero wrap' ) && false !== strpos( $existing->post_content, 'Tell your story here' );
			$other_theme = isset( $layouts[ $slug ] ) && thub_lekki_is_other_layout( $existing->post_content ) && thub_lekki_is_default_layout( $existing->post_content, $layouts[ $slug ] );
			if ( $old_seed || $old_landing || $other_theme || false !== strpos( $existing->post_content, '<!-- wp:acf/' ) ) {
				thub_lekki_apply_layout( $existing->ID, $page[2], $page[1] );
			}
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'   => $page[0],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => $page[2],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$ids[ $slug ] = $id;
		if ( $page[1] ) {
			update_post_meta( $id, '_wp_page_template', $page[1] );
		}
		if ( 'home' === $slug ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$existing_menu = wp_get_nav_menu_object( 'Main menu' );
	if ( empty( $locations['primary'] ) && $existing_menu ) {
		$locations['primary'] = $existing_menu->term_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
	if ( empty( $locations['primary'] ) && ! $existing_menu ) {
		$menu_id = wp_create_nav_menu( 'Main menu' );
		if ( ! is_wp_error( $menu_id ) ) {
			foreach ( array( 'services', 'about', 'contact' ) as $slug ) {
				if ( ! empty( $ids[ $slug ] ) ) {
					wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
				}
			}
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => __( 'Track shipment', 'forma-studio' ), 'menu-item-url' => '#track' /* resolved when shown, so it follows App URL changes */, 'menu-item-status' => 'publish' ) );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}
}
add_action( 'after_switch_theme', 'thub_lekki_activate' );

/**
 * Re-runs the page setup once per site after a theme update, so fixes to the
 * default pages reach sites where Lekki is already active.
 */
function thub_lekki_maybe_setup() {
	$version = '1.9.0';
	if ( get_theme_mod( 'thub_lekki_setup' ) === $version || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	thub_lekki_activate();
	if ( function_exists( 'thub_lekki_migrate_blocks' ) ) {
		thub_lekki_migrate_blocks();
	}
	set_theme_mod( 'thub_lekki_setup', $version );
}
add_action( 'admin_init', 'thub_lekki_maybe_setup' );

/*
 * Page layouts across T-Hub themes. Lekki and its child themes (like Bole)
 * each ship their own page layouts in patterns/. When a site switches theme,
 * pages still holding the other theme's untouched layout are swapped on the
 * next wp-admin visit; edited ones get a notice with a one-click switch.
 */

/** Which theme's layout a page holds: 'bole', 'lekki' or '' (none we know). */
function thub_lekki_layout_owner( $content ) {
	if ( false !== strpos( $content, 'bole-' ) ) {
		return 'bole';
	}
	if ( false !== strpos( $content, 'thub-hero' ) || false !== strpos( $content, 'thub-page-hero' ) ) {
		return 'lekki';
	}
	return '';
}

/** The layout family of the active theme. */
function thub_lekki_current_layout() {
	$child = get_stylesheet_directory();
	return ( get_template_directory() !== $child && file_exists( $child . '/patterns/landing-thub.html' ) ) ? 'bole' : 'lekki';
}

function thub_lekki_is_other_layout( $content ) {
	$owner = thub_lekki_layout_owner( $content );
	return '' !== $owner && thub_lekki_current_layout() !== $owner;
}

/** True when the content is one of the themes' layouts, unchanged. */
function thub_lekki_is_default_layout( $content, $name ) {
	$norm = static function ( $html ) {
		return preg_replace( '/\s+/', '', (string) $html );
	};
	$have = $norm( $content );
	$uris = array_unique( array( get_stylesheet_directory_uri(), get_template_directory_uri(), content_url( 'themes/bole' ), content_url( 'themes/lekki' ) ) );
	$dirs = array_unique( array( get_stylesheet_directory(), get_template_directory(), get_theme_root() . '/bole', get_theme_root() . '/lekki' ) );
	foreach ( $dirs as $dir ) {
		$file = $dir . '/patterns/' . $name . '.html';
		if ( ! file_exists( $file ) ) {
			continue;
		}
		$raw = (string) file_get_contents( $file );
		foreach ( $uris as $uri ) {
			$html = str_replace( '{{theme_uri}}', $uri, $raw );
			if ( $have === $norm( $html ) || $have === $norm( str_replace( '<!-- wp:thub/services /-->', '<!-- wp:thub/services {"compact":true} /-->', $html ) ) ) {
				return true;
			}
		}
	}
	return false;
}

function thub_lekki_apply_layout( $id, $content, $template = 'template-landing.php' ) {
	wp_update_post( array( 'ID' => $id, 'post_content' => $content ) );
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	} else {
		delete_post_meta( $id, '_wp_page_template' );
	}
}

/** The first page that exists at one of these addresses. */
function thub_lekki_first_page( $slugs ) {
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			return $page;
		}
	}
	return null;
}

/** True when Elementor builds the page (its content lives in Elementor, not the page). */
function thub_lekki_is_elementor_page( $id ) {
	return 'builder' === get_post_meta( $id, '_elementor_edit_mode', true );
}

/**
 * Main pages that still hold another theme's layout, or that were built with
 * Elementor (which Lekki and Bole don't style; their pages are block pages).
 */
function thub_lekki_pages_with_other_layout() {
	$out  = array();
	$home = get_option( 'page_on_front' ) ? get_post( (int) get_option( 'page_on_front' ) ) : get_page_by_path( 'home' );
	$map  = array(
		'landing-thub'  => $home,
		'page-about'    => thub_lekki_first_page( array( 'about', 'about-us' ) ),
		'page-services' => thub_lekki_first_page( array( 'services', 'what-we-offer' ) ),
		'page-contact'  => thub_lekki_first_page( array( 'contact', 'contact-us', 'get-in-touch' ) ),
		'page-faq'      => thub_lekki_first_page( array( 'faq', 'faqs' ) ),
	);
	foreach ( $map as $name => $post ) {
		if ( $post && 'page' === $post->post_type && ( thub_lekki_is_other_layout( $post->post_content ) || thub_lekki_is_elementor_page( $post->ID ) ) ) {
			$out[ $name ] = $post;
		}
	}
	return $out;
}

add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		if ( isset( $_GET['thub_layouts'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Done. Your main pages now use this theme\'s layout. The previous versions are in each page\'s Revisions.', 'forma-studio' ) . '</p></div>';
			return;
		}
		$pages = thub_lekki_pages_with_other_layout();
		if ( ! $pages ) {
			return;
		}
		$titles = implode( ', ', wp_list_pluck( $pages, 'post_title' ) );
		$url    = wp_nonce_url( admin_url( 'admin-post.php?action=thub_lekki_use_layouts' ), 'thub_lekki_use_layouts' );
		echo '<div class="notice notice-warning"><p><strong>' . esc_html( sprintf( /* translators: %s: theme name */ __( 'These pages use Elementor or the previous theme\'s layout, not %s\'s, so they may look empty or out of place:', 'forma-studio' ), wp_get_theme()->get( 'Name' ) ) ) . '</strong> ' . esc_html( $titles ) . '</p><p>' . esc_html__( 'Switching gives them this theme\'s editable layout. Text you changed on them is replaced, but the current version stays in each page\'s Revisions. Elementor designs are kept too: choose Edit with Elementor on the page to bring one back.', 'forma-studio' ) . '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Use this theme\'s page layouts', 'forma-studio' ) . '</a></p></div>';
	}
);

add_action(
	'admin_post_thub_lekki_use_layouts',
	static function () {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'forma-studio' ) );
		}
		check_admin_referer( 'thub_lekki_use_layouts' );
		foreach ( thub_lekki_pages_with_other_layout() as $name => $post ) {
			$content = thub_lekki_pattern_file( $name );
			if ( 'landing-thub' === $name ) {
				$content = str_replace( '<!-- wp:thub/services /-->', '<!-- wp:thub/services {"compact":true} /-->', $content );
			}
			if ( '' !== $content ) {
				thub_lekki_apply_layout( $post->ID, $content );
				// Hand the page back to the block editor. Elementor's own data
				// (_elementor_data) stays, so Edit with Elementor can restore it.
				delete_post_meta( $post->ID, '_elementor_edit_mode' );
			}
		}
		wp_safe_redirect( add_query_arg( 'thub_layouts', '1', wp_get_referer() ? wp_get_referer() : admin_url() ) );
		exit;
	}
);

/*
 * Appearance > Menus: a "T-Hub app links" box. Each link is saved as a
 * shortcut (#track, #quote...) and points to app.<site domain> when shown,
 * so it follows the site's domain and App URL setting automatically.
 */
add_action(
	'admin_head-nav-menus.php',
	static function () {
		add_meta_box( 'thub-app-links', __( 'T-Hub app links', 'forma-studio' ), 'thub_lekki_app_links_box', 'nav-menus', 'side', 'high' );
	}
);

function thub_lekki_app_links_box() {
	$links = array(
		'#track'  => __( 'Track a package', 'forma-studio' ),
		'#quote'  => __( 'Get a quote', 'forma-studio' ),
		'#book'   => __( 'Book a shipment', 'forma-studio' ),
		'#login'  => __( 'Log in', 'forma-studio' ),
		'#signup' => __( 'Sign up', 'forma-studio' ),
	);
	echo '<p class="description">' . esc_html__( 'These open the right page on this site\'s app (app.your-domain). You can rename them after adding.', 'forma-studio' ) . '</p>';
	echo '<div id="posttype-thub-app" class="posttypediv"><div id="tabs-panel-thub-app" class="tabs-panel tabs-panel-active"><ul id="thub-app-checklist" class="categorychecklist form-no-clear">';
	$i = -1;
	foreach ( $links as $url => $title ) {
		$target = thub_lekki_link( $url );
		printf(
			'<li><label class="menu-item-title"><input type="checkbox" class="menu-item-checkbox" name="menu-item[%1$d][menu-item-object-id]" value="%1$d"> %2$s</label> <small style="color:#787c82">%5$s</small><input type="hidden" class="menu-item-type" name="menu-item[%1$d][menu-item-type]" value="custom"><input type="hidden" class="menu-item-title" name="menu-item[%1$d][menu-item-title]" value="%3$s"><input type="hidden" class="menu-item-url" name="menu-item[%1$d][menu-item-url]" value="%4$s"><input type="hidden" class="menu-item-classes" name="menu-item[%1$d][menu-item-classes]" value=""></li>',
			(int) $i,
			esc_html( $title ),
			esc_attr( $title ),
			esc_attr( $url ),
			esc_html( preg_replace( '#^https?://#', '', (string) $target ) )
		);
		$i--;
	}
	echo '</ul></div><p class="button-controls wp-clearfix" data-items-type="posttype-thub-app"><span class="list-controls hide-if-no-js"><input type="checkbox" id="thub-app-select-all" class="select-all"> <label for="thub-app-select-all">' . esc_html__( 'Select all', 'forma-studio' ) . '</label></span><span class="add-to-menu"><input type="submit" class="button submit-add-to-menu right" value="' . esc_attr__( 'Add to Menu', 'forma-studio' ) . '" name="add-post-type-menu-item" id="submit-posttype-thub-app"><span class="spinner"></span></span></p></div>';
}
