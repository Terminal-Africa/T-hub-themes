<?php
/**
 * Fonts and the shared stylesheet. Montserrat/Inter are the theme defaults;
 * a site can swap the "Heading font" / "Body font" presets in Site Editor >
 * Styles > Typography without anyone touching this file, but the Google
 * Fonts <link> below only ever loads Montserrat/Inter. If a client's brand
 * needs a different typeface, add its Google Fonts URL here once — it then
 * becomes available to every site on the network, same as this pair.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'bole-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap',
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
