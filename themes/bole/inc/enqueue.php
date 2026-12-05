<?php
/**
 * Fonts and the shared stylesheet. Hind is the theme default;
 * a site can swap the "Heading font" / "Body font" presets in Site Editor >
 * Styles > Typography without anyone touching this file, but the Google
 * Fonts <link> below only loads Hind. If a client's brand
 * needs a different typeface, add its Google Fonts URL here once — it then
 * becomes available to every site on the network, same as Hind.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'bole-fonts',
		'https://fonts.googleapis.com/css2?family=Hind:wght@400;500;600;700&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'bole-theme',
		BOLE_URI . '/assets/css/theme.css',
		[ 'bole-fonts' ],
		BOLE_VERSION
	);

	wp_enqueue_script(
		'bole-hero-map',
		BOLE_URI . '/assets/js/hero-map.js',
		[],
		BOLE_VERSION,
		true
	);
} );
