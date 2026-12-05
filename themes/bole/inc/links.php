<?php
/**
 * One place that turns a link typed into a block field into a real URL.
 *
 * - App shortcuts (#book, #quote, #track, #login, #signup) go to this
 *   site's app, app.<site domain> by default (see thub_app_url() in T-Hub Core). If
 *   T-Hub Core is off, they fall back to the Contact page so no button is
 *   ever dead.
 * - Site paths like /contact/ get this site's home URL in front, so they
 *   work on subdirectory and subdomain networks alike.
 * - Anything else (full URLs, #anchors, mailto:, tel:) is left alone.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function thub_bole_link( $url ) {
	$url = trim( (string) $url );

	if ( '' === $url ) {
		return '#';
	}

	$shortcuts = [ '#book', '#quote', '#track', '#login', '#signup' ];
	if ( in_array( strtolower( $url ), $shortcuts, true ) ) {
		$app_link = function_exists( 'thub_app_link' ) ? thub_app_link( substr( strtolower( $url ), 1 ) ) : '';
		return $app_link ? $app_link : home_url( '/contact/' );
	}

	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}

	return $url;
}
