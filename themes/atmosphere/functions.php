<?php
/**
 * Atmosphere: its own header, footer, page layouts (patterns/), services
 * display and look, built on Lekki. Pages, T-Hub blocks, Customizer and T-Hub
 * settings come from the parent theme, so fixes there reach Atmosphere too.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/design.php';
require_once get_stylesheet_directory() . '/inc/photos.php';
require_once get_stylesheet_directory() . '/inc/services.php';
require_once get_stylesheet_directory() . '/inc/sections.php';
require_once get_stylesheet_directory() . '/inc/switching.php';
