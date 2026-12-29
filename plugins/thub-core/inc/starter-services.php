<?php
/**
 * Starter services: a site on a T-Hub theme (Lekki or a child of it) that has
 * no services gets six ready-written ones, so its Services section is never
 * empty. They are normal services: edit, reorder, unpublish or delete them
 * under Services. Runs once per site, so deleted ones never come back.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Title, icon, description and "What's included" lines. Home page cards show the first 14 words of the description. */
function thub_starter_services() {
	return array(
		array(
			__( 'International shipping', 'thub-core' ),
			'globe',
			__( 'Send parcels and cargo abroad by air or sea. We help you choose the right option for your budget and deadline, and keep you posted along the way.', 'thub-core' ),
			array(
				__( 'Air and sea options', 'thub-core' ),
				__( 'Help with export paperwork', 'thub-core' ),
				__( 'Tracking from pickup to delivery', 'thub-core' ),
			),
		),
		array(
			__( 'Local delivery', 'thub-core' ),
			'truck',
			__( 'Door-to-door delivery within your city and between cities. Book a pickup and we will collect your package and take it where it needs to go.', 'thub-core' ),
			array(
				__( 'Pickup from your home or office', 'thub-core' ),
				__( 'Deliveries within and between cities', 'thub-core' ),
				__( 'Single parcels or regular runs', 'thub-core' ),
			),
		),
		array(
			__( 'Imports', 'thub-core' ),
			'import',
			__( 'Bring in goods from suppliers abroad without the stress. We coordinate the shipment from your supplier to your door.', 'thub-core' ),
			array(
				__( 'Coordination with your supplier', 'thub-core' ),
				__( 'Several orders combined into one shipment', 'thub-core' ),
				__( 'Delivery to your door', 'thub-core' ),
			),
		),
		array(
			__( 'Customs clearance', 'thub-core' ),
			'customs',
			__( 'We handle the customs paperwork so your goods keep moving. You will know which documents are needed before anything ships.', 'thub-core' ),
			array(
				__( 'Document checks before shipping', 'thub-core' ),
				__( 'Guidance on duties and taxes', 'thub-core' ),
				__( 'Updates while your goods are cleared', 'thub-core' ),
			),
		),
		array(
			__( 'Packaging', 'thub-core' ),
			'package',
			__( 'Proper packing that protects your items from pickup to delivery. Tell us what you are sending and we will pack it to suit.', 'thub-core' ),
			array(
				__( 'Boxes and protective materials', 'thub-core' ),
				__( 'Extra care for fragile items', 'thub-core' ),
				__( 'Clear labels on every package', 'thub-core' ),
			),
		),
		array(
			__( 'Shipping advice', 'thub-core' ),
			'consult',
			__( 'Not sure how to ship it? Talk to us before you book. We will explain your options, the likely costs and what to prepare.', 'thub-core' ),
			array(
				__( 'Help choosing a service', 'thub-core' ),
				__( 'Advice on restricted items', 'thub-core' ),
				__( 'Shipping plans for businesses', 'thub-core' ),
			),
		),
	);
}

add_action( 'admin_init', function () {
	// Without ACF the descriptions can't be saved, so wait until it's there.
	if ( 'lekki' !== get_template() || ! function_exists( 'update_field' ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	// add_option() is false when the option exists: done before, or being done
	// by another request right now.
	if ( get_option( 'thub_starter_services' ) || ! add_option( 'thub_starter_services', '1' ) ) {
		return;
	}
	$existing = get_posts( array(
		'post_type'      => 'service',
		'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	if ( $existing ) {
		return;
	}
	foreach ( thub_starter_services() as $i => $service ) {
		$id = wp_insert_post( array(
			'post_type'   => 'service',
			'post_status' => 'publish',
			'post_title'  => $service[0],
			'menu_order'  => $i + 1,
		) );
		if ( ! $id ) {
			continue;
		}
		update_field( 'field_service_icon', $service[1], $id );
		update_field( 'field_service_body', $service[2], $id );
		update_field( 'field_service_features', array_map( function ( $line ) {
			return array( 'field_service_feature_text' => $line );
		}, $service[3] ), $id );
	}
} );
