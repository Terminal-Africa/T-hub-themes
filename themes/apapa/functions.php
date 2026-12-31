<?php
/**
 * Apapa: its own header, footer, page layouts (patterns/), services and
 * contact display and look, built on Lekki. Pages, T-Hub blocks, Customizer
 * and T-Hub settings come from the parent theme, so fixes there reach Apapa too.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

foreach ( array( 'design', 'header', 'sections', 'services', 'contact', 'photos', 'switching' ) as $apapa_file ) {
	require_once get_stylesheet_directory() . '/inc/' . $apapa_file . '.php';
}
unset( $apapa_file );
