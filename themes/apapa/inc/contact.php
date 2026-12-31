<?php
/** Apapa's version of the T-Hub contact block, and the map next to it. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function apapa_contact() {
	$phone = thub_lekki_setting( 'phone' );
	$email = sanitize_email( thub_lekki_setting( 'email' ) );
	$cards = array(
		array( 'phone', __( 'Call us', 'forma-studio' ), $phone, $phone ? 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) : '' ),
		array( 'mail', __( 'Email us', 'forma-studio' ), $email, $email ? 'mailto:' . $email : '' ),
		array( 'pin', __( 'Our office', 'forma-studio' ), thub_lekki_setting( 'address' ), '' ),
		array( 'clock', __( 'Opening hours', 'forma-studio' ), thub_lekki_setting( 'hours' ), '' ),
	);
	$list = '';
	foreach ( $cards as $card ) {
		if ( ! $card[2] ) {
			continue;
		}
		$inside = apapa_icon( $card[0], 20 ) . '<span><strong>' . nl2br( esc_html( $card[2] ) ) . '</strong><small>' . esc_html( $card[1] ) . '</small></span>';
		$list  .= '<li>' . ( $card[3] ? '<a href="' . esc_url( $card[3] ) . '">' . $inside . '</a>' : '<div>' . $inside . '</div>' ) . '</li>';
	}
	$form = thub_lekki_setting( 'form_shortcode', '' );
	$html = '<div class="thub-contact apapa-contact' . ( $form || current_user_can( 'edit_posts' ) ? '' : ' has-no-form' ) . '">';
	$html .= $list ? '<ul class="apapa-contact__cards">' . $list . '</ul>' : '';
	if ( $form ) {
		$html .= '<div class="thub-contact__form">' . do_shortcode( $form ) . '</div>';
	} elseif ( current_user_can( 'edit_posts' ) ) {
		$html .= '<p class="thub-contact__note">' . esc_html__( 'Paste a WPForms shortcode into Site Settings > Contact form to show the form here.', 'forma-studio' ) . '</p>';
	}
	return $html . thub_lekki_edit_hint( __( 'Edit contact details in Site Settings', 'forma-studio' ), 'admin.php?page=site-settings' ) . '</div>';
}

function apapa_use_contact() {
	$block = WP_Block_Type_Registry::get_instance()->get_registered( 'thub/contact' );
	if ( $block ) {
		$block->render_callback = 'apapa_contact';
	}
	add_shortcode( 'thub_contact', 'apapa_contact' );
}
add_action( 'init', 'apapa_use_contact', 20 );

/** The Contact section stays hidden from visitors until something is filled in. The Map section shows the office address, or nothing without one. */
function apapa_contact_sections( $html, $block ) {
	$class = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
	if ( false !== strpos( $class, ' apapa-touch ' ) ) {
		$filled = array_filter( array_map( 'thub_lekki_setting', array( 'phone', 'email', 'address', 'hours', 'form_shortcode' ) ) );
		return $filled || current_user_can( 'edit_posts' ) ? $html : '';
	}
	$here  = trim( preg_replace( '/\s*\R\s*/', ', ', (string) thub_lekki_setting( 'address' ) ) );
	if ( false !== strpos( $class, ' apapa-location ' ) ) {
		return '' === $here ? '' : $html;
	}
	if ( false === strpos( $class, ' apapa-map ' ) || '' === $here ) {
		return $html;
	}
	return '<div class="wp-block-group apapa-map"><iframe title="' . esc_attr__( 'Map of our office', 'forma-studio' ) . '" src="' . esc_url( 'https://www.google.com/maps?output=embed&q=' . rawurlencode( $here ) ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>'
		. '<div class="apapa-address"><strong>' . esc_html( thub_lekki_brand() ) . '</strong><span>' . esc_html( $here ) . '</span><a class="apapa-link" href="' . esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $here ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Open in Google Maps', 'forma-studio' ) . '</a></div>';
}
add_filter( 'render_block_core/group', 'apapa_contact_sections', 10, 2 );
