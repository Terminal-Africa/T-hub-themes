<?php
/**
 * Page layouts when a site moves between T-Hub themes.
 *
 * Lekki's own page swap only knows Lekki and Bole. Apapa covers itself:
 * untouched pages of the other themes coming in, and untouched Apapa pages
 * going out. WordPress keeps the old version of each page in Revisions.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The main pages on this site: layout file name => page. */
function apapa_main_pages() {
	$front = (int) get_option( 'page_on_front' );
	$pages = array(
		'landing-thub'  => $front ? get_post( $front ) : get_page_by_path( 'home' ),
		'page-about'    => thub_lekki_first_page( array( 'about', 'about-us' ) ),
		'page-services' => thub_lekki_first_page( array( 'services', 'what-we-offer' ) ),
		'page-contact'  => thub_lekki_first_page( array( 'contact', 'contact-us', 'get-in-touch' ) ),
		'page-faq'      => thub_lekki_first_page( array( 'faq', 'faqs' ) ),
	);
	return array_filter(
		$pages,
		static function ( $post ) {
			return $post && 'page' === $post->post_type;
		}
	);
}

/** Same text apart from spacing, the -- that WordPress rewrites when it saves a page, and the site address in theme photos. */
function apapa_normalise( $html ) {
	$html = preg_replace( '#https?://[^\s"\'<>()\\\\]+?(/themes/[a-z-]+/assets/)#', '$1', (string) $html );
	return preg_replace( '/\s+/', '', str_replace( '\u002d', '-', $html ) );
}

/** True when a page still holds this theme's own layout, unchanged. */
function apapa_is_untouched( $post, $layout, $slug ) {
	$file = dirname( get_stylesheet_directory() ) . '/' . $slug . '/patterns/' . $layout . '.html';
	if ( ! file_exists( $file ) ) {
		return false;
	}
	$html = str_replace( '{{theme_uri}}', content_url( 'themes/' . $slug ), (string) file_get_contents( $file ) );
	return in_array(
		apapa_normalise( $post->post_content ),
		array(
			apapa_normalise( $html ),
			apapa_normalise( str_replace( '<!-- wp:thub/services /-->', '<!-- wp:thub/services {"compact":true} /-->', $html ) ),
		),
		true
	);
}

/** Pages that still hold a Bole or Atmosphere layout someone has edited. Lekki shows its own notice for its layouts. */
function apapa_edited_pages() {
	return array_filter(
		apapa_main_pages(),
		static function ( $post ) {
			return (bool) preg_match( '/"className":"(?:[^"]* )?(?:bole-|atmo[ "])/', $post->post_content );
		}
	);
}

/** Coming in: runs after Lekki's own page setup. */
function apapa_adopt_pages() {
	foreach ( apapa_main_pages() as $layout => $post ) {
		foreach ( array( 'lekki', 'bole', 'atmosphere' ) as $slug ) {
			if ( apapa_is_untouched( $post, $layout, $slug ) ) {
				thub_lekki_apply_layout( $post->ID, thub_lekki_pattern_file( $layout ) );
				break;
			}
		}
	}
}
add_action( 'after_switch_theme', 'apapa_adopt_pages', 20 );

/** Going out: give untouched Apapa pages the next theme's layout. */
function apapa_release_pages( $name, $theme ) {
	foreach ( apapa_main_pages() as $layout => $post ) {
		$file = $theme->get_stylesheet_directory() . '/patterns/' . $layout . '.html';
		if ( ! file_exists( $file ) || ! apapa_is_untouched( $post, $layout, 'apapa' ) ) {
			continue;
		}
		thub_lekki_apply_layout( $post->ID, str_replace( '{{theme_uri}}', $theme->get_stylesheet_directory_uri(), (string) file_get_contents( $file ) ) );
	}
}
add_action( 'switch_theme', 'apapa_release_pages', 10, 2 );

/** Edited pages are never replaced without asking. */
function apapa_layout_notice() {
	$pages = current_user_can( 'edit_pages' ) ? apapa_edited_pages() : array();
	if ( ! $pages ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=apapa_use_layouts' ), 'apapa_use_layouts' );
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'These pages still use the previous theme\'s layout:', 'forma-studio' ) . '</strong> ' . esc_html( implode( ', ', wp_list_pluck( $pages, 'post_title' ) ) ) . '</p><p>'
		. esc_html__( 'Switching gives them Apapa\'s layout. Text you changed on them is replaced, but the current version stays in each page\'s Revisions.', 'forma-studio' )
		. '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Use Apapa\'s page layouts', 'forma-studio' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'apapa_layout_notice' );

function apapa_use_layouts() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'forma-studio' ) );
	}
	check_admin_referer( 'apapa_use_layouts' );
	foreach ( apapa_edited_pages() as $name => $post ) {
		thub_lekki_apply_layout( $post->ID, thub_lekki_pattern_file( $name ) );
	}
	wp_safe_redirect( add_query_arg( 'thub_layouts', '1', wp_get_referer() ? wp_get_referer() : admin_url() ) );
	exit;
}
add_action( 'admin_post_apapa_use_layouts', 'apapa_use_layouts' );
