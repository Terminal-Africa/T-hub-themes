<?php
/**
 * Atmosphere's version of the T-Hub services block: picture tiles in a row
 * that scrolls sideways (short cards), or a large two-column list (full).
 * Content is the same Services posts every T-Hub theme uses.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Let each service have its own picture (Services > a service > Featured image). */
function atmosphere_service_images() {
	add_post_type_support( 'service', 'thumbnail' );
}
add_action( 'init', 'atmosphere_service_images', 20 );

/** The service's Featured image, else the theme picture that matches its icon. */
function atmosphere_service_picture( $post, $icon, $index ) {
	if ( has_post_thumbnail( $post ) ) {
		return get_the_post_thumbnail( $post, 'large', array( 'alt' => '' ) );
	}
	$pictures = array( 'globe', 'truck', 'import', 'customs', 'package', 'consult' );
	$name     = in_array( $icon, $pictures, true ) ? $icon : $pictures[ $index % count( $pictures ) ];
	return '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/images/service-' . $name . '.webp' ) . '" width="900" height="1125" alt="" loading="lazy">';
}

function atmosphere_services( $atts = array() ) {
	$atts     = is_array( $atts ) ? $atts : array();
	$compact  = ! empty( $atts['compact'] ) && 'false' !== $atts['compact'];
	$services = thub_lekki_services();
	if ( ! $services ) {
		// Only in the block editor's preview, never on the site itself.
		return defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'No services yet. Add them under Services > Add New.', 'forma-studio' ) . '</p>' : '';
	}
	$page  = get_page_by_path( 'services' );
	$base  = $page ? get_permalink( $page ) : home_url( '/services/' );
	$items = '';
	foreach ( $services as $i => $post ) {
		$body     = function_exists( 'get_field' ) ? (string) get_field( 'body', $post->ID ) : '';
		$icon     = function_exists( 'get_field' ) ? (string) get_field( 'icon', $post->ID ) : '';
		$features = ! $compact && function_exists( 'get_field' ) ? get_field( 'features', $post->ID ) : array();
		$picture  = '<span class="atmo-service__pic">' . atmosphere_service_picture( $post, $icon, $i ) . '</span>';
		$title    = '<h3>' . esc_html( get_the_title( $post ) ) . '</h3>';
		if ( $compact ) {
			$items .= '<li><a class="atmo-service" href="' . esc_url( $base . '#' . $post->post_name ) . '">' . $picture . $title;
			$items .= $body ? '<p>' . esc_html( wp_trim_words( $body, 12 ) ) . '</p>' : '';
			$items .= '</a></li>';
			continue;
		}
		$items .= '<li class="atmo-service" id="' . esc_attr( $post->post_name ) . '">' . $picture . '<div class="atmo-service__copy">' . $title;
		$items .= $body ? '<p>' . esc_html( $body ) . '</p>' : '';
		if ( is_array( $features ) && $features ) {
			$items .= '<ul>';
			foreach ( $features as $feature ) {
				$items .= empty( $feature['text'] ) ? '' : '<li>' . esc_html( $feature['text'] ) . '</li>';
			}
			$items .= '</ul>';
		}
		$items .= '</div></li>';
	}
	$hint = thub_lekki_edit_hint( __( 'Edit services under Services in the admin menu', 'forma-studio' ), 'edit.php?post_type=service' );
	if ( ! $compact ) {
		return '<div class="atmo-services"><ul class="atmo-services__list">' . $items . '</ul>' . $hint . '</div>';
	}
	return '<div class="atmo-rail"><div class="atmo-rail__nav" hidden>'
		. '<button type="button" data-rail="-1" aria-label="' . esc_attr__( 'Previous services', 'forma-studio' ) . '"></button>'
		. '<button type="button" data-rail="1" aria-label="' . esc_attr__( 'More services', 'forma-studio' ) . '"></button>'
		. '</div><ul class="atmo-rail__track">' . $items . '</ul>' . $hint . '</div>';
}

/** Swap the parent's display for ours, in the block and the old shortcode. */
function atmosphere_use_services() {
	$block = WP_Block_Type_Registry::get_instance()->get_registered( 'thub/services' );
	if ( $block ) {
		$block->render_callback = 'atmosphere_services';
	}
	add_shortcode( 'thub_services', 'atmosphere_services' );
}
add_action( 'init', 'atmosphere_use_services', 20 );

/** No services yet: leave the whole section out, so no heading sits above an empty space. */
function atmosphere_hide_empty_services( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'atmo-section' ) || ! in_array( 'thub/services', wp_list_pluck( $block['innerBlocks'], 'blockName' ), true ) ) {
		return $html;
	}
	return thub_lekki_services( 1 ) ? $html : '';
}
add_filter( 'render_block_core/group', 'atmosphere_hide_empty_services', 10, 2 );
