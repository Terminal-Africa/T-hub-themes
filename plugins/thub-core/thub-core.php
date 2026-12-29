<?php
/**
 * Plugin Name:       T-Hub Core
 * Description:       Per-site settings, Services and shared legal text for T-Hub customer sites. Network-activate once; each site then fills in its own Site Settings. Works with any T-Hub theme and delivers theme updates from GitHub.
 * Version:           1.3.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Requires Plugins:  advanced-custom-fields-pro
 * Author:            Terminal Africa
 * Author URI:        https://terminal.africa
 * Update URI:        https://github.com/Terminal-Africa/T-hub-themes
 * License:           GPL v2 or later
 * Text Domain:       thub-core
 * Network:           true
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'THUB_CORE_VERSION', '1.3.0' );
define( 'THUB_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once THUB_CORE_DIR . 'inc/settings.php';
require_once THUB_CORE_DIR . 'inc/services.php';
require_once THUB_CORE_DIR . 'inc/starter-services.php';
require_once THUB_CORE_DIR . 'inc/legal.php';
require_once THUB_CORE_DIR . 'inc/updates.php';
