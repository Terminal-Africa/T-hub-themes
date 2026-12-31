<?php
/**
 * The theme's own photos after a site changes address.
 *
 * Pages save the full address of each photo. When a site moves from a
 * temporary address to its real domain, those saved addresses still point at
 * the old one. Photos that ship with Apapa are always loaded from the
 * site's current address instead. Uploaded photos are left alone.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Points this theme's bundled photos at the current address. */
function apapa_current_photo_urls( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, '/themes/apapa/assets/images/' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#https?://[^\s"\'<>()\\\\]+?/themes/apapa/assets/images/([\w-]+\.\w+)#',
		static function ( $match ) {
			// A file this theme no longer ships stays as it was.
			return file_exists( dirname( __DIR__ ) . '/assets/images/' . $match[1] )
				? get_stylesheet_directory_uri() . '/assets/images/' . $match[1]
				: $match[0];
		},
		$html
	);
}
// Before WordPress turns blocks into HTML (priority 9), so every block sees it.
add_filter( 'the_content', 'apapa_current_photo_urls', 5 );

/** Same in the page editor. Saving the page then stores the current address. */
function apapa_current_photo_urls_in_editor( $response ) {
	$data = $response->get_data();
	if ( isset( $data['content']['raw'] ) ) {
		$data['content']['raw'] = apapa_current_photo_urls( $data['content']['raw'] );
		$response->set_data( $data );
	}
	return $response;
}
foreach ( array( 'page', 'post', 'wp_block' ) as $apapa_type ) {
	add_filter( 'rest_prepare_' . $apapa_type, 'apapa_current_photo_urls_in_editor' );
}
unset( $apapa_type );
