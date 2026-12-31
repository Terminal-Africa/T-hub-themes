<?php
/**
 * Apapa's version of the T-Hub services block: one large dark card and
 * smaller ones around it (short cards), or an even grid (full list).
 * Content is the same Services posts every T-Hub theme uses.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The "What's included" lines of a service, as plain text. */
function apapa_service_lines( $id ) {
	$rows = function_exists( 'get_field' ) ? get_field( 'features', $id ) : array();
	return is_array( $rows ) ? array_values( array_filter( array_map( 'strval', wp_list_pluck( $rows, 'text' ) ) ) ) : array();
}

function apapa_services( $atts = array() ) {
	$atts     = is_array( $atts ) ? $atts : array();
	$compact  = ! empty( $atts['compact'] ) && 'false' !== $atts['compact'];
	$services = thub_lekki_services();
	if ( ! $services ) {
		// Only in the block editor's preview, never on the site itself.
		return defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'No services yet. Add them under Services > Add New.', 'forma-studio' ) . '</p>' : '';
	}
	$page  = get_page_by_path( 'services' );
	$base  = $page ? get_permalink( $page ) : home_url( '/services/' );
	$count = count( $services );
	$html  = '';
	foreach ( $services as $i => $post ) {
		$body  = function_exists( 'get_field' ) ? (string) get_field( 'body', $post->ID ) : '';
		$icon  = function_exists( 'get_field' ) ? (string) get_field( 'icon', $post->ID ) : '';
		$lines = apapa_service_lines( $post->ID );
		$big   = $compact && 0 === $i;
		$top   = '<span class="apapa-service__top"><span class="apapa-service__icon">' . thub_lekki_service_icon( $icon, $i ) . '</span><span class="apapa-service__no">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</span></span>';
		$title = '<h3>' . esc_html( get_the_title( $post ) ) . '</h3>';
		if ( ! $compact ) {
			$html .= '<div class="apapa-service" id="' . esc_attr( $post->post_name ) . '">' . $top . '<div class="apapa-service__body">' . $title . ( $body ? '<p>' . esc_html( $body ) . '</p>' : '' );
			$html .= $lines ? '<ul class="apapa-ticks"><li>' . implode( '</li><li>', array_map( 'esc_html', $lines ) ) . '</li></ul>' : '';
			$html .= '</div><a class="apapa-link" href="' . esc_url( thub_lekki_link( '#quote' ) ) . '">' . esc_html__( 'Get a price', 'forma-studio' ) . '<span class="screen-reader-text">: ' . esc_html( get_the_title( $post ) ) . '</span></a></div>';
			continue;
		}
		// The first "What's included" line sits above the title; the large card also shows the others.
		$html .= '<a class="apapa-service' . ( $big ? ' is-big' : '' ) . '" href="' . esc_url( $base . '#' . $post->post_name ) . '">' . $top;
		$html .= '<span class="apapa-service__body">' . ( $lines ? '<span class="apapa-service__kicker">' . esc_html( $lines[0] ) . '</span>' : '' ) . $title;
		$html .= $body ? '<span class="apapa-service__text">' . esc_html( wp_trim_words( $body, $big ? 40 : 26 ) ) . '</span>' : '';
		if ( $big && count( $lines ) > 1 ) {
			$html .= '<span class="apapa-service__pills"><span>' . implode( '</span><span>', array_map( 'esc_html', array_slice( $lines, 1, 3 ) ) ) . '</span></span>';
		}
		$html .= '</span><span class="apapa-service__more">' . esc_html__( 'See this service', 'forma-studio' ) . '<span>' . apapa_icon( 'arrow' ) . '</span></span></a>';
	}
	// How many cards are left alone on the last row, so they can fill it.
	$last = $compact ? ( $count < 4 ? 'n' . $count : 'r' . ( $count % 3 ) ) : 'full';
	return '<div class="apapa-services is-' . $last . '">' . $html . '</div>' . thub_lekki_edit_hint( __( 'Edit services under Services in the admin menu', 'forma-studio' ), 'edit.php?post_type=service' );
}

/** Swap the parent's display for ours, in the block and the old shortcode. */
function apapa_use_services() {
	$block = WP_Block_Type_Registry::get_instance()->get_registered( 'thub/services' );
	if ( $block ) {
		$block->render_callback = 'apapa_services';
	}
	add_shortcode( 'thub_services', 'apapa_services' );
}
add_action( 'init', 'apapa_use_services', 20 );
