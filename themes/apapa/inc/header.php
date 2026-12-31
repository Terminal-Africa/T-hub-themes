<?php
/** The pieces of Apapa's header (header.php). */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Choices for the header button: app link => label. */
function apapa_header_buttons() {
	return array(
		'quote'  => __( 'Request a quote', 'forma-studio' ),
		'book'   => __( 'Book a shipment', 'forma-studio' ),
		'track'  => __( 'Track a package', 'forma-studio' ),
		'signup' => __( 'Sign up', 'forma-studio' ),
	);
}

/** The bar above the header: announcement or tagline, and the email address. */
function apapa_topbar() {
	if ( ! apapa_option( 'apapa_topbar' ) ) {
		return;
	}
	$text  = thub_lekki_setting( 'announcement_text', '' );
	$text  = $text ? $text : get_bloginfo( 'description' );
	$email = sanitize_email( thub_lekki_setting( 'email', get_theme_mod( 'forma_footer_email', '' ) ) );
	if ( ! $text && ! $email ) {
		return;
	}
	echo '<div class="apapa-topbar"><div class="wrap"><p>' . esc_html( $text ) . '</p>';
	if ( $email ) {
		echo '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>';
	}
	echo '</div></div>';
}

function apapa_header_button( $class = '' ) {
	$buttons = apapa_header_buttons();
	$key     = apapa_sanitize_button( get_theme_mod( 'apapa_header_button', 'quote' ) );
	echo '<a class="btn apapa-header-button ' . esc_attr( $class ) . '" href="' . esc_url( thub_lekki_link( '#' . $key ) ) . '">' . esc_html( $buttons[ $key ] ) . '</a>';
}

function apapa_login_link( $class = '' ) {
	if ( apapa_option( 'apapa_login' ) && function_exists( 'thub_app_link' ) ) {
		echo '<a class="thub-login ' . esc_attr( $class ) . '" href="' . esc_url( thub_lekki_link( '#login' ) ) . '">' . esc_html__( 'Log in', 'forma-studio' ) . '</a>';
	}
}
