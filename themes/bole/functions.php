<?php
/**
 * Terminal Partner Sites theme bootstrap.
 *
 * This theme is shared, network-activated, across every client site in the
 * Multisite install. Nothing in here should hold brand-specific content —
 * that all lives per-site in: Site Editor > Styles (colors/fonts), Site
 * Identity (logo/title), the "Site Settings" ACF options page, and the
 * "Service" custom post type. See /docs/onboarding-a-new-site.md.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BOLE_VERSION', '1.1.2' );
define( 'BOLE_DIR', get_template_directory() );
define( 'BOLE_URI', get_template_directory_uri() );

require_once BOLE_DIR . '/inc/setup.php';
require_once BOLE_DIR . '/inc/enqueue.php';
require_once BOLE_DIR . '/inc/links.php';
require_once BOLE_DIR . '/inc/icons.php';
require_once BOLE_DIR . '/inc/hero-map-geometry.php';
require_once BOLE_DIR . '/inc/blocks.php';
require_once BOLE_DIR . '/inc/activation.php';

/**
 * Content and settings (Site Settings page, Services, legal text) live in
 * the T-Hub Core plugin so they survive a theme switch. Block fields are
 * registered in PHP in inc/blocks.php, so they ship with the theme and are
 * identical on every site with no ACF JSON sync step.
 *
 * If T-Hub Core is missing, show admins a notice instead of a fatal error.
 */
add_action( 'admin_notices', function () {
	if ( function_exists( 'thub_site_setting' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'The Bole theme needs the T-Hub Core plugin. Ask a network admin to network-activate it.', 'bole' )
	);
} );

if ( ! function_exists( 'thub_site_setting' ) ) {
	/**
	 * Fallback so templates never fatal when T-Hub Core is off.
	 */
	function thub_site_setting( $field, $default = '' ) {
		return $default;
	}
}
