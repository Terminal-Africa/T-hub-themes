<?php
/**
 * Updates from GitHub.
 *
 * Every merge to main that raises a version publishes a GitHub release with
 * the zips and an updates.json that lists them (see .github/workflows/release.yml).
 * This file reads updates.json and hands the newer versions to WordPress, so
 * they show up in Network Admin > Updates like any other update. Nothing is
 * installed until a super admin clicks Update, or turns on auto-updates.
 *
 * Any theme or plugin in the repo is covered without changes here, as long as
 * it has Author "Terminal Africa" and this repo as its Update URI.
 *
 * Optional constants for wp-config.php:
 *   THUB_GITHUB_TOKEN  Needed only if the repo is private. A fine-grained token
 *                      with read-only "Contents" access to this one repo.
 *                      Never commit it.
 *   THUB_UPDATES_REPO  owner/name, if the repo ever moves.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'THUB_UPDATES_REPO' ) ) {
	define( 'THUB_UPDATES_REPO', 'Terminal-Africa/T-hub-themes' );
}

function thub_updates_token() {
	return defined( 'THUB_GITHUB_TOKEN' ) ? (string) THUB_GITHUB_TOKEN : '';
}

/** GET a URL and return its body, or a WP_Error. */
function thub_updates_get( $url, $args = array() ) {
	$response = wp_remote_get( $url, $args + array( 'timeout' => 10 ) );
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $code ) {
		/* translators: %d: HTTP status code. */
		return new WP_Error( 'thub_updates_http', sprintf( __( 'GitHub answered with status %d.', 'thub-core' ), $code ) );
	}
	return wp_remote_retrieve_body( $response );
}

/**
 * Private repos only: swap an API asset URL for GitHub's short-lived download
 * link. The redirect is not followed here, so the token never goes to the
 * storage host.
 */
function thub_updates_signed_url( $asset_url ) {
	$response = wp_remote_get( $asset_url, array(
		'timeout'     => 10,
		'redirection' => 0,
		'headers'     => array(
			'Authorization' => 'Bearer ' . thub_updates_token(),
			'Accept'        => 'application/octet-stream',
		),
	) );
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$location = wp_remote_retrieve_header( $response, 'location' );
	if ( ! $location ) {
		/* translators: %d: HTTP status code. */
		return new WP_Error( 'thub_updates_http', sprintf( __( 'GitHub answered with status %d.', 'thub-core' ), (int) wp_remote_retrieve_response_code( $response ) ) );
	}
	return $location;
}

/** Fetch updates.json and add a download URL to each package. Array or WP_Error. */
function thub_updates_fetch() {
	$assets = array();

	if ( thub_updates_token() ) {
		$body = thub_updates_get( 'https://api.github.com/repos/' . THUB_UPDATES_REPO . '/releases/latest', array(
			'headers' => array(
				'Authorization' => 'Bearer ' . thub_updates_token(),
				'Accept'        => 'application/vnd.github+json',
			),
		) );
		if ( is_wp_error( $body ) ) {
			return $body;
		}
		$release = json_decode( $body, true );
		foreach ( isset( $release['assets'] ) ? $release['assets'] : array() as $asset ) {
			$assets[ $asset['name'] ] = $asset['url'];
		}
		if ( empty( $assets['updates.json'] ) ) {
			return new WP_Error( 'thub_updates_manifest', __( 'The latest GitHub release has no updates.json.', 'thub-core' ) );
		}
		$url = thub_updates_signed_url( $assets['updates.json'] );
		if ( is_wp_error( $url ) ) {
			return $url;
		}
	} else {
		$url = 'https://github.com/' . THUB_UPDATES_REPO . '/releases/latest/download/updates.json';
	}

	$body = thub_updates_get( $url );
	if ( is_wp_error( $body ) ) {
		return $body;
	}
	$manifest = json_decode( $body, true );
	if ( empty( $manifest['tag'] ) || empty( $manifest['packages'] ) || ! is_array( $manifest['packages'] ) ) {
		return new WP_Error( 'thub_updates_manifest', __( 'updates.json could not be read.', 'thub-core' ) );
	}

	$packages = array();
	foreach ( $manifest['packages'] as $package ) {
		$file = $package['file'];
		if ( $assets ) {
			$package['package'] = isset( $assets[ $file ] ) ? $assets[ $file ] : '';
		} else {
			$package['package'] = 'https://github.com/' . THUB_UPDATES_REPO . '/releases/download/' . rawurlencode( $manifest['tag'] ) . '/' . rawurlencode( $file );
		}
		$packages[] = $package;
	}
	return $packages;
}

/** Packages of one type ("theme" or "plugin"). Asks GitHub once per page load. */
function thub_updates_packages( $type ) {
	static $packages = null;
	if ( null === $packages ) {
		$packages = thub_updates_fetch();
		// Remembered so the network admin can see that checks are failing.
		$error = is_wp_error( $packages ) ? $packages->get_error_message() : '';
		if ( get_site_option( 'thub_updates_error', '' ) !== $error ) {
			update_site_option( 'thub_updates_error', $error );
		}
		if ( $error ) {
			$packages = array();
		}
	}
	return array_filter( $packages, function ( $package ) use ( $type ) {
		return $type === $package['type'];
	} );
}

/** Page with a package's changelog lines, shown by "View version details". */
function thub_updates_notes_url( $slug ) {
	return add_query_arg( array( 'action' => 'thub_update_notes', 'package' => $slug ), admin_url( 'admin-post.php' ) );
}

/**
 * Themes: added to WordPress's update data directly rather than through the
 * Update URI hook, so theme versions from before that header are covered too.
 */
add_filter( 'pre_set_site_transient_update_themes', function ( $transient ) {
	// WordPress saves this twice per check. "checked" is only set the second time.
	if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
		return $transient;
	}
	foreach ( array( 'response', 'no_update' ) as $list ) {
		if ( ! isset( $transient->$list ) || ! is_array( $transient->$list ) ) {
			$transient->$list = array();
		}
	}
	foreach ( thub_updates_packages( 'theme' ) as $package ) {
		$theme = wp_get_theme( $package['slug'] );
		if ( ! $theme->exists() || 'Terminal Africa' !== $theme->get( 'Author' ) || ! $package['package'] ) {
			continue;
		}
		// Drop a same-named wordpress.org theme, then fill the right list.
		// WordPress only shows the auto-update switch for items in one of them.
		unset( $transient->response[ $package['slug'] ], $transient->no_update[ $package['slug'] ] );
		$is_newer = version_compare( $package['version'], $theme->get( 'Version' ), '>' );
		$transient->{ $is_newer ? 'response' : 'no_update' }[ $package['slug'] ] = array(
			'theme'        => $package['slug'],
			'new_version'  => $package['version'],
			'url'          => thub_updates_notes_url( $package['slug'] ),
			'package'      => $package['package'],
			'requires'     => $package['requires'],
			'requires_php' => $package['requires_php'],
		);
	}
	return $transient;
} );

/** T-Hub Core's icon on the Updates screen. */
function thub_updates_icons() {
	return array( 'svg' => plugins_url( 'assets/icon.svg', THUB_CORE_DIR . 'thub-core.php' ) );
}

/** Plugins: WordPress asks this for every plugin whose Update URI is on github.com. */
add_filter( 'update_plugins_github.com', function ( $update, $plugin_data, $plugin_file ) {
	if ( 'https://github.com/' . THUB_UPDATES_REPO !== $plugin_data['UpdateURI'] ) {
		return $update;
	}
	foreach ( thub_updates_packages( 'plugin' ) as $package ) {
		if ( $plugin_file === $package['slug'] . '/' . $package['slug'] . '.php' && $package['package'] ) {
			return array(
				'slug'         => $package['slug'],
				'version'      => $package['version'],
				'url'          => 'https://github.com/' . THUB_UPDATES_REPO,
				'package'      => $package['package'],
				'requires'     => $package['requires'],
				'requires_php' => $package['requires_php'],
				'icons'        => 'thub-core' === $package['slug'] ? thub_updates_icons() : array(),
			);
		}
	}
	return $update;
}, 10, 3 );

/** Private repos only: WordPress can't send the token itself, so download here. */
add_filter( 'upgrader_pre_download', function ( $reply, $package ) {
	$prefix = 'https://api.github.com/repos/' . THUB_UPDATES_REPO . '/releases/assets/';
	if ( false !== $reply || ! thub_updates_token() || 0 !== strpos( (string) $package, $prefix ) ) {
		return $reply;
	}
	$url = thub_updates_signed_url( $package );
	return is_wp_error( $url ) ? $url : download_url( $url, 300 );
}, 10, 2 );

/** Changelog lines for one package, as HTML. */
function thub_updates_notes_html( $slug ) {
	foreach ( array( 'theme', 'plugin' ) as $type ) {
		foreach ( thub_updates_packages( $type ) as $package ) {
			if ( $slug === $package['slug'] ) {
				$html = '<h3>' . esc_html( $package['name'] . ' ' . $package['version'] ) . '</h3><ul>';
				foreach ( $package['notes'] as $note ) {
					$html .= '<li>' . esc_html( $note ) . '</li>';
				}
				return $html . '</ul>';
			}
		}
	}
	return '<p>' . esc_html__( 'No release notes found.', 'thub-core' ) . '</p>';
}

add_action( 'admin_post_thub_update_notes', function () {
	if ( ! current_user_can( 'update_themes' ) && ! current_user_can( 'update_plugins' ) ) {
		wp_die( esc_html__( 'You are not allowed to see this page.', 'thub-core' ), 403 );
	}
	$slug = isset( $_GET['package'] ) ? sanitize_key( wp_unslash( $_GET['package'] ) ) : '';
	wp_die( wp_kses_post( thub_updates_notes_html( $slug ) ), esc_html__( 'Release notes', 'thub-core' ), array( 'response' => 200 ) );
} );

/** "View version details" for the plugin, which would otherwise ask wordpress.org. */
add_filter( 'plugins_api', function ( $result, $action, $args ) {
	if ( 'plugin_information' !== $action || empty( $args->slug ) || 'thub-core' !== $args->slug ) {
		return $result;
	}
	foreach ( thub_updates_packages( 'plugin' ) as $package ) {
		if ( 'thub-core' === $package['slug'] ) {
			return (object) array(
				'name'          => $package['name'],
				'slug'          => 'thub-core',
				'version'       => $package['version'],
				'author'        => 'Terminal Africa',
				'requires'      => $package['requires'],
				'requires_php'  => $package['requires_php'],
				'download_link' => $package['package'],
				'icons'         => thub_updates_icons(),
				'sections'      => array( 'changelog' => thub_updates_notes_html( 'thub-core' ) ),
			);
		}
	}
	return $result;
}, 10, 3 );

add_action( 'network_admin_notices', function () {
	$screen = get_current_screen();
	$error  = get_site_option( 'thub_updates_error', '' );
	if ( ! $error || ! $screen || ! in_array( $screen->id, array( 'update-core-network', 'themes-network', 'plugins-network' ), true ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . esc_html( sprintf(
		/* translators: %s: reason. */
		__( 'T-Hub themes could not check GitHub for updates. %s If the repo is private, check that THUB_GITHUB_TOKEN in wp-config.php is set and has not expired.', 'thub-core' ),
		$error
	) ) . '</p></div>';
} );
