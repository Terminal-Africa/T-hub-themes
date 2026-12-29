<?php
/**
 * Page layouts when a site moves between T-Hub themes.
 *
 * Lekki's own page swap only knows Lekki and Bole. Atmosphere covers itself:
 * untouched Lekki and Bole pages coming in, and untouched Atmosphere pages
 * going out. WordPress keeps the old version of each page in Revisions.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The main pages on this site: layout file name => page. */
function atmosphere_main_pages() {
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
function atmosphere_normalise( $html ) {
	$html = preg_replace( '#https?://[^\s"\'<>()\\\\]+?(/themes/(?:atmosphere|bole|lekki)/assets/)#', '$1', (string) $html );
	return preg_replace( '/\s+/', '', str_replace( '\u002d', '-', (string) $html ) );
}

/** True when a page still holds this theme's own layout, unchanged. */
function atmosphere_is_untouched( $post, $layout, $slug ) {
	$file = dirname( dirname( __DIR__ ) ) . '/' . $slug . '/patterns/' . $layout . '.html';
	if ( ! file_exists( $file ) ) {
		return false;
	}
	$html = str_replace( '{{theme_uri}}', content_url( 'themes/' . $slug ), (string) file_get_contents( $file ) );
	$have = atmosphere_normalise( $post->post_content );
	return in_array(
		$have,
		array(
			atmosphere_normalise( $html ),
			atmosphere_normalise( str_replace( '<!-- wp:thub/services /-->', '<!-- wp:thub/services {"compact":true} /-->', $html ) ),
		),
		true
	);
}

/** Pages that still hold a Bole layout someone has edited. */
function atmosphere_edited_bole_pages() {
	$out = array();
	foreach ( atmosphere_main_pages() as $layout => $post ) {
		if ( false !== strpos( $post->post_content, 'bole-' ) && ! atmosphere_is_untouched( $post, $layout, 'bole' ) ) {
			$out[ $layout ] = $post;
		}
	}
	return $out;
}

/** Coming in: runs after Lekki's own page setup. */
function atmosphere_adopt_pages() {
	foreach ( atmosphere_main_pages() as $layout => $post ) {
		if ( atmosphere_is_untouched( $post, $layout, 'bole' ) || atmosphere_is_untouched( $post, $layout, 'lekki' ) ) {
			thub_lekki_apply_layout( $post->ID, thub_lekki_pattern_file( $layout ) );
		}
	}
}
add_action( 'after_switch_theme', 'atmosphere_adopt_pages', 20 );

/** Going out: give untouched Atmosphere pages the next theme's layout. */
function atmosphere_release_pages( $name, $theme ) {
	foreach ( atmosphere_main_pages() as $layout => $post ) {
		$file = $theme->get_stylesheet_directory() . '/patterns/' . $layout . '.html';
		if ( ! file_exists( $file ) || ! atmosphere_is_untouched( $post, $layout, 'atmosphere' ) ) {
			continue;
		}
		thub_lekki_apply_layout( $post->ID, str_replace( '{{theme_uri}}', $theme->get_stylesheet_directory_uri(), (string) file_get_contents( $file ) ) );
	}
}
add_action( 'switch_theme', 'atmosphere_release_pages', 10, 2 );

/** Edited Bole pages are never replaced without asking. */
function atmosphere_layout_notice() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$pages = atmosphere_edited_bole_pages();
	if ( ! $pages ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=atmosphere_use_layouts' ), 'atmosphere_use_layouts' );
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'These pages still use Bole\'s layout:', 'forma-studio' ) . '</strong> ' . esc_html( implode( ', ', wp_list_pluck( $pages, 'post_title' ) ) ) . '</p><p>'
		. esc_html__( 'Switching gives them Atmosphere\'s layout. Text you changed on them is replaced, but the current version stays in each page\'s Revisions.', 'forma-studio' )
		. '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Use Atmosphere\'s page layouts', 'forma-studio' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'atmosphere_layout_notice' );

function atmosphere_use_layouts() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'forma-studio' ) );
	}
	check_admin_referer( 'atmosphere_use_layouts' );
	foreach ( atmosphere_edited_bole_pages() as $name => $post ) {
		thub_lekki_apply_layout( $post->ID, thub_lekki_pattern_file( $name ) );
	}
	wp_safe_redirect( add_query_arg( 'thub_layouts', '1', wp_get_referer() ? wp_get_referer() : admin_url() ) );
	exit;
}
add_action( 'admin_post_atmosphere_use_layouts', 'atmosphere_use_layouts' );
