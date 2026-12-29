<?php
/**
 * "Site Settings" options page — one per site (ACF options pages are stored
 * in that site's own wp_options table, so on Multisite every client site
 * gets its own independent copy automatically; nothing extra to configure).
 *
 * This is where the handful of small, reused-everywhere facts live: phone,
 * email, address, hours, and the "[X]+ countries" figure in the
 * announcement bar. Everything bigger (hero copy, stats, testimonial,
 * services) lives on the block instances themselves so an editor sees it
 * in context on the page, per block below.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function () {

	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return; // ACF Pro not active yet — fail quietly, don't fatal the site.
	}

	acf_add_options_page( [
		'page_title' => 'Site Settings',
		'menu_title' => 'Site Settings',
		'menu_slug'  => 'site-settings',
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 2,
		'capability' => 'manage_options',
		'redirect'   => false,
	] );

	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( [
		'key'      => 'group_site_settings',
		'title'    => 'Site Settings',
		'location' => [
			[
				[
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'site-settings',
				],
			],
		],
		'fields'   => [
			[
				'key'   => 'field_ss_tagline',
				'label' => 'Announcement bar text',
				'name'  => 'announcement_text',
				'type'  => 'text',
				'instructions' => 'Shown in the thin black bar at the very top of every page.',
				'default_value' => 'Shipping across Africa and beyond.',
			],
			[
				'key'   => 'field_ss_tab_contact',
				'label' => 'Contact details',
				'type'  => 'tab',
			],
			[
				'key'   => 'field_ss_phone',
				'label' => 'Phone number',
				'name'  => 'phone',
				'type'  => 'text',
				'instructions' => 'Include the country code, e.g. +234 801 234 5678.',
			],
			[
				'key'   => 'field_ss_email',
				'label' => 'Email address',
				'name'  => 'email',
				'type'  => 'email',
			],
			[
				'key'   => 'field_ss_address',
				'label' => 'Office address',
				'name'  => 'address',
				'type'  => 'textarea',
				'rows'  => 2,
			],
			[
				'key'   => 'field_ss_hours',
				'label' => 'Office hours',
				'name'  => 'hours',
				'type'  => 'text',
				'default_value' => 'Mon – Fri, 9am – 6pm',
			],
			[
				'key'   => 'field_ss_social',
				'label' => 'Social links',
				'name'  => 'social_links',
				'type'  => 'repeater',
				'layout' => 'table',
				'button_label' => 'Add social link',
				'sub_fields' => [
					[
						'key'   => 'field_ss_social_label',
						'label' => 'Platform',
						'name'  => 'label',
						'type'  => 'text',
						'wrapper' => [ 'width' => '30' ],
					],
					[
						'key'   => 'field_ss_social_url',
						'label' => 'URL',
						'name'  => 'url',
						'type'  => 'url',
						'wrapper' => [ 'width' => '70' ],
					],
				],
			],
			[
				'key'   => 'field_ss_tab_app',
				'label' => 'App links',
				'type'  => 'tab',
			],
			[
				'key'   => 'field_ss_app_url',
				'label' => 'App URL (override)',
				'name'  => 'app_url',
				'type'  => 'url',
				'instructions' => 'Leave blank in most cases: the app is assumed to be at app.<this site\'s domain>, e.g. https://app.example.com. Only fill this in if the app lives somewhere else, or while the site is still on a temporary address before its domain is mapped.',
			],
			[
				'key'   => 'field_ss_tab_form',
				'label' => 'Contact form',
				'type'  => 'tab',
			],
			[
				'key'   => 'field_ss_form_shortcode',
				'label' => 'WPForms shortcode',
				'name'  => 'form_shortcode',
				'type'  => 'text',
				'instructions' => 'Create the form in WPForms on this site, then paste its shortcode here, e.g. [wpforms id="12"]. It shows on the Contact page.',
			],
			[
				'key'   => 'field_ss_tab_legal',
				'label' => 'Legal',
				'type'  => 'tab',
			],
			[
				'key'   => 'field_ss_legal_name',
				'label' => 'Registered company name',
				'name'  => 'legal_name',
				'type'  => 'text',
				'instructions' => 'Used in the Privacy Policy and Terms of Use. Leave blank to use the Site Title.',
			],
			[
				'key'   => 'field_ss_legal_country',
				'label' => 'Country of operation',
				'name'  => 'legal_country',
				'type'  => 'text',
				'default_value' => 'Nigeria',
				'instructions' => 'Used for governing law and data transfer clauses.',
			],
			[
				'key'   => 'field_ss_legal_data_law',
				'label' => 'Data protection law (full name)',
				'name'  => 'legal_data_law',
				'type'  => 'text',
				'default_value' => 'Nigeria Data Protection Regulation',
				'wrapper' => [ 'width' => '70' ],
			],
			[
				'key'   => 'field_ss_legal_data_law_short',
				'label' => 'Short name',
				'name'  => 'legal_data_law_short',
				'type'  => 'text',
				'default_value' => 'NDPR',
				'wrapper' => [ 'width' => '30' ],
			],
		],
	] );
} );

/**
 * Small helper so block render.php files don't repeat the options-page
 * lookup boilerplate.
 */
function thub_site_setting( $field, $default = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $field, 'option' ) : null;
	return null !== $value && '' !== $value && false !== $value ? $value : $default;
}

/**
 * Paths on the customer's app. Every T-Hub app uses the same paths, so
 * only the App URL changes per site. Filter 'thub_app_paths' to change
 * them network-wide.
 */
function thub_app_paths() {
	return apply_filters( 'thub_app_paths', [
		'book'   => '/shipments/book',
		'quote'  => '/quotes',
		'track'  => '/track',
		'login'  => '/auth/login',
		'signup' => '/auth/register',
	] );
}

/**
 * This site's app address. T-Hub apps always live at app.<site domain>,
 * so for https://www.example.com this is https://app.example.com. The
 * App URL setting overrides it, e.g. while a site is still on a
 * temporary network address before its own domain is mapped.
 */
function thub_app_url() {
	$override = untrailingslashit( trim( (string) thub_site_setting( 'app_url', '' ) ) );
	if ( '' !== $override ) {
		return $override;
	}

	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! $host ) {
		return '';
	}
	$host = preg_replace( '/^www\./i', '', $host );

	return apply_filters( 'thub_app_url', 'https://app.' . $host, $host );
}

/**
 * Full URL for one app page on this site, e.g. thub_app_link( 'track' ).
 * Returns '' when the App URL is not set or the key is unknown.
 */
function thub_app_link( $key ) {
	$base  = thub_app_url();
	$paths = thub_app_paths();

	if ( '' === $base || ! isset( $paths[ $key ] ) ) {
		return '';
	}

	return '/' === $paths[ $key ] ? $base . '/' : $base . $paths[ $key ];
}

/**
 * Turn a link typed into a field or block into a real URL. Shared by every
 * T-Hub theme.
 *
 * - #book, #quote, #track, #login, #signup go to this site's app. If no app
 *   address can be worked out they fall back to the Contact page.
 * - Site paths like /contact/ get this site's home URL in front.
 * - Anything else is returned as is.
 */
function thub_link( $url ) {
	$url = trim( (string) $url );

	if ( '' === $url ) {
		return '#';
	}

	$key = strtolower( ltrim( $url, '#' ) );
	if ( '#' === $url[0] && isset( thub_app_paths()[ $key ] ) ) {
		$app_link = thub_app_link( $key );
		return $app_link ? $app_link : home_url( '/contact/' );
	}

	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}

	return $url;
}
