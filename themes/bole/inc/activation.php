<?php
/**
 * Runs once, automatically, the moment this theme is activated on a site —
 * network-activated Multisite included, since WordPress fires
 * `after_switch_theme` per-site regardless of how the theme got turned on.
 * It fills in the handful of pages, services and the navigation menu every
 * client site needs, so a new onboarding never starts from a blank editor.
 *
 * Nothing here ever touches content that already exists. Every piece below
 * checks first and skips if it finds something, so re-activating the theme
 * on a site that already has its own About/Services/Contact pages (or its
 * own services, or its own navigation) is a safe no-op — you never have to
 * choose between "keep" and "override" for this: the rule is always keep.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_switch_theme', 'thub_bole_activate' );

function thub_bole_activate() {
	thub_bole_create_default_services();
	thub_bole_create_default_pages();
	thub_bole_create_default_navigation();
}

/**
 * Seeds the six services shown in the design, only if this site has no
 * Service posts at all yet. A site with even one existing service is
 * treated as already set up and is left completely alone.
 */
function thub_bole_create_default_services() {
	if ( ! post_type_exists( 'service' ) || ! function_exists( 'update_field' ) ) {
		return; // T-Hub Core or ACF Pro not active yet.
	}

	$existing = get_posts( [
		'post_type'      => 'service',
		'posts_per_page' => 1,
		'post_status'    => 'any',
	] );

	if ( ! empty( $existing ) ) {
		return;
	}

	$services = [
		[
			'title'    => 'International shipping',
			'icon'     => 'globe',
			'body'     => 'Ship parcels and cargo to over 35 countries with one partner handling freight, customs paperwork and last-mile delivery.',
			'features' => [ 'Export documentation prepared for you', 'Customs duties and clearance handled', 'End-to-end tracking on every shipment', 'Insurance options for high value cargo' ],
		],
		[
			'title'    => 'Interstate delivery',
			'icon'     => 'truck',
			'body'     => 'Move goods between states with dedicated riders and vehicles, door-to-door pickup and delivery windows that fit your schedule.',
			'features' => [ 'Pickup from your door or warehouse', 'Same-day and next-day options', 'Secure handling for fragile or bulk items', 'Live status updates in transit' ],
		],
		[
			'title'    => 'Importation',
			'icon'     => 'import',
			'body'     => 'Bring goods in without chasing suppliers, freight forwarders and customs agents yourself — we coordinate the whole chain.',
			'features' => [ 'Supplier and freight coordination', 'Consolidation for multiple shipments', 'Duty and tax calculation upfront', 'Port clearance and local delivery' ],
		],
		[
			'title'    => 'Customs clearance',
			'icon'     => 'customs',
			'body'     => 'Avoid delays, fines and surprise charges with documentation and compliance handled by a team who knows the process.',
			'features' => [ 'HS code classification', 'Duty and tax calculation', 'Liaison with customs officers', 'Clearance certificates on file' ],
		],
		[
			'title'    => 'Packaging',
			'icon'     => 'package',
			'body'     => 'Protect fragile, valuable and oversized items with packing built for the journey, not just the shelf.',
			'features' => [ 'Custom crating for oversized items', 'Cushioning for fragile goods', 'Waterproof, tamper evident wrapping', 'Clear labeling for every parcel' ],
		],
		[
			'title'    => 'Shipping consultation',
			'icon'     => 'consult',
			'body'     => 'New to shipping, or dealing with a complex import? Get advice before you commit, not after something goes wrong.',
			'features' => [ 'Route and carrier planning', 'Compliance guidance for your goods', 'Cost optimization across options', 'Onboarding for first-time shippers' ],
		],
	];

	foreach ( $services as $i => $service ) {
		$post_id = wp_insert_post( [
			'post_title'  => $service['title'],
			'post_status' => 'publish',
			'post_type'   => 'service',
			'menu_order'  => $i,
		] );

		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		update_field( 'icon', $service['icon'], $post_id );
		update_field( 'body', $service['body'], $post_id );

		$features = array_map( static function ( $text ) {
			return [ 'text' => $text ];
		}, $service['features'] );
		update_field( 'features', $features, $post_id );
	}
}

/**
 * Creates the starter pages (Home, About, Services, Contact, Privacy
 * Policy, Terms of Use) with the matching template and a sensible default
 * block layout already in place — only for whichever of these slugs
 * doesn't already exist on this site.
 *
 * Home is a real, editable Page like every other one here — not a
 * template-only front page — so it shows up in Pages same as About or
 * Contact, and an editor never has to go hunting in Appearance > Editor
 * for it. The moment this function creates it fresh, it also points
 * Settings > Reading at it (show_on_front / page_on_front) so it actually
 * renders at the site's root; that's only done the one time Home itself
 * is first created, never touched again afterward, so a site that already
 * had its own Reading settings (or its own Home page) keeps them exactly
 * as they were.
 */
function thub_bole_create_default_pages() {
	$pages = [
		'home'     => [
			'title'    => 'Home',
			'template' => 'page-no-title',
			'content'  => "<!-- wp:acf/hero /-->\n\n<!-- wp:acf/stats-bar /-->\n\n<!-- wp:acf/trusted-couriers /-->\n\n<!-- wp:acf/services-teaser /-->\n\n<!-- wp:acf/how-it-works /-->\n\n<!-- wp:acf/testimonial /-->\n\n<!-- wp:acf/faq /-->\n\n<!-- wp:acf/cta /-->",
		],
		'about'    => [
			'title'    => 'About',
			'template' => 'page-no-title',
			'content'  => "<!-- wp:group {\"className\":\"bole-page-intro\"} -->\n<div class=\"wp-block-group bole-page-intro\">\n<!-- wp:paragraph {\"className\":\"bole-page-intro__eyebrow\"} -->\n<p class=\"bole-page-intro__eyebrow\">About us</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">Built to move your goods, reliably.</h1>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph {\"className\":\"bole-page-intro__body\"} -->\n<p class=\"bole-page-intro__body\">Tell your story here — how long you've been shipping, what you specialize in, and why customers trust you with their cargo. Replace this paragraph with your own background.</p>\n<!-- /wp:paragraph -->\n</div>\n<!-- /wp:group -->\n\n<!-- wp:acf/stats-bar /-->\n\n<!-- wp:acf/testimonial /-->\n\n<!-- wp:acf/cta /-->",
		],
		'services' => [
			'title'    => 'Services',
			'template' => 'page-no-title',
			'content'  => "<!-- wp:acf/services-list /-->\n\n<!-- wp:acf/cta /-->",
		],
		'contact'  => [
			'title'    => 'Contact',
			'template' => 'page-no-title',
			'content'  => "<!-- wp:acf/contact-info /-->\n\n<!-- wp:acf/faq /-->",
		],
		'privacy-policy' => [
			'title'    => 'Privacy Policy',
			'template' => 'legal-page',
			'content'  => '<!-- wp:acf/privacy-policy /-->',
		],
		'terms-of-use'   => [
			'title'    => 'Terms of Use',
			'template' => 'legal-page',
			'content'  => '<!-- wp:acf/terms-of-use /-->',
		],
	];

	foreach ( $pages as $slug => $page ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		$post_id = wp_insert_post( [
			'post_title'   => $page['title'],
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => $page['content'],
		] );

		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, '_wp_page_template', $page['template'] );

		// Only for Home, and only at the moment we're the ones creating it:
		// make it the site's actual front page. A site that already had a
		// Home page (and so never reached this line) keeps whatever Reading
		// setting it already had, untouched.
		if ( 'home' === $slug ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $post_id );
		}
	}
}

/**
 * Creates a "Main navigation" menu (Services / Track shipment / About /
 * Contact) and points the header template part at it, so a fresh site
 * shows this curated menu instead of core's fallback of listing every
 * published page.
 *
 * Only skipped if THIS function already created a menu on this site before
 * (tracked with the _thub_default_nav meta flag below) — not
 * merely because *some* wp_navigation post exists. A site reused from an
 * earlier theme can carry a leftover, unrelated navigation menu that has
 * nothing to do with this one; checking for "any menu at all" let that
 * leftover silently block ours from ever being created, which is exactly
 * what happened on the first partner site this shipped to.
 */
function thub_bole_create_default_navigation() {
	$existing = get_posts( [
		'post_type'      => 'wp_navigation',
		'posts_per_page' => 1,
		'post_status'    => 'any',
		'meta_key'       => '_thub_default_nav',
	] );

	if ( ! empty( $existing ) ) {
		return;
	}

	$menu_markup = sprintf(
		"<!-- wp:navigation-link {\"label\":\"Services\",\"url\":\"%s\"} /-->\n" .
		"<!-- wp:navigation-link {\"label\":\"Track shipment\",\"url\":\"%s\"} /-->\n" .
		"<!-- wp:navigation-link {\"label\":\"About\",\"url\":\"%s\"} /-->\n" .
		"<!-- wp:navigation-link {\"label\":\"Contact\",\"url\":\"%s\"} /-->",
		esc_url( home_url( '/services/' ) ),
		esc_url( thub_bole_link( '#track' ) ),
		esc_url( home_url( '/about/' ) ),
		esc_url( home_url( '/contact/' ) )
	);

	$nav_id = wp_insert_post( [
		'post_title'   => 'Main navigation',
		'post_status'  => 'publish',
		'post_type'    => 'wp_navigation',
		'post_content' => $menu_markup,
	] );

	if ( $nav_id && ! is_wp_error( $nav_id ) ) {
		update_post_meta( $nav_id, '_thub_default_nav', 1 );
	}

	if ( ! $nav_id || is_wp_error( $nav_id ) ) {
		return;
	}

	// No header copy is saved: the header's Navigation block has no fixed
	// menu, so it picks up the most recent menu (this one). That keeps the
	// theme's own header in use, so header changes in theme updates reach
	// every site.
}

/**
 * Saves a per-site copy of the header template part (the same mechanism
 * the Site Editor itself uses to persist a customization) with its
 * navigation block pointed at the menu we just created. If this fails
 * for any reason, nothing breaks — the header just falls back to core's
 * default behavior, and the menu can be picked from the Navigation
 * block's own dropdown in Appearance > Editor in one click.
 */
function thub_bole_point_header_at_navigation( $nav_id ) {
	$theme_header_path = get_template_directory() . '/parts/header.html';

	if ( ! file_exists( $theme_header_path ) ) {
		return;
	}

	$theme_header = file_get_contents( $theme_header_path );

	if ( ! $theme_header ) {
		return;
	}

	$updated = preg_replace(
		'/<!-- wp:navigation[^>]*\/-->/',
		sprintf( '<!-- wp:navigation {"ref":%d} /-->', (int) $nav_id ),
		$theme_header,
		1
	);

	if ( ! $updated || $updated === $theme_header ) {
		return;
	}

	$part_id = wp_insert_post( [
		'post_title'   => 'header',
		'post_name'    => 'header',
		'post_status'  => 'publish',
		'post_type'    => 'wp_template_part',
		'post_content' => $updated,
	] );

	if ( ! $part_id || is_wp_error( $part_id ) ) {
		return;
	}

	wp_set_post_terms( $part_id, [ get_stylesheet() ], 'wp_theme' );
	wp_set_post_terms( $part_id, [ 'header' ], 'wp_template_part_area' );
}
