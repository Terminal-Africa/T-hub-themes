<?php
/**
 * All site content lives in these ten blocks. Every field here is edited
 * in place, in the block editor, on whichever page the block sits on — no
 * code, no options-page hunting, for anything that's specific to one
 * section of one page. (Facts reused across many pages/blocks — phone,
 * email, address, hours, announcement text, socials — live in Site
 * Settings instead; set in the T-Hub Core plugin.)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return; // ACF Pro not active — blocks just won't appear, no fatal.
	}

	$blocks_dir = BOLE_DIR . '/blocks';

	$blocks = [
		[
			'name'        => 'announcement-bar',
			'title'       => 'Announcement Bar',
			'description' => 'The thin dark bar at the very top of the site.',
			'icon'        => 'megaphone',
			'keywords'    => [ 'announcement', 'banner', 'top bar' ],
		],
		[
			'name'        => 'hero',
			'title'       => 'Hero',
			'description' => 'Main homepage header: headline, CTAs, and an optional interactive shipment map.',
			'icon'        => 'cover-image',
			'keywords'    => [ 'hero', 'header', 'map' ],
		],
		[
			'name'        => 'stats-bar',
			'title'       => 'Stats Bar',
			'description' => 'A row of big numbers (countries served, packages delivered, etc).',
			'icon'        => 'chart-bar',
			'keywords'    => [ 'stats', 'numbers', 'metrics' ],
		],
		[
			'name'        => 'trusted-couriers',
			'title'       => 'Trusted Couriers / Partners',
			'description' => 'A strip of partner or courier names.',
			'icon'        => 'networking',
			'keywords'    => [ 'partners', 'logos', 'couriers' ],
		],
		[
			'name'        => 'services-list',
			'title'       => 'Services List',
			'description' => 'Lists every published Service post, one full block each.',
			'icon'        => 'list-view',
			'keywords'    => [ 'services' ],
		],
		[
			'name'        => 'services-teaser',
			'title'       => 'Services Teaser (grid)',
			'description' => 'Compact homepage grid — one small card per Service post, linking into the Services page.',
			'icon'        => 'grid-view',
			'keywords'    => [ 'services', 'grid', 'teaser' ],
		],
		[
			'name'        => 'how-it-works',
			'title'       => 'How It Works',
			'description' => 'Numbered steps, connected by a route line.',
			'icon'        => 'editor-ol',
			'keywords'    => [ 'steps', 'process' ],
		],
		[
			'name'        => 'testimonial',
			'title'       => 'Testimonial',
			'description' => 'A single customer quote.',
			'icon'        => 'format-quote',
			'keywords'    => [ 'testimonial', 'quote', 'review' ],
		],
		[
			'name'        => 'faq',
			'title'       => 'FAQ',
			'description' => 'A collapsible list of frequently asked questions.',
			'icon'        => 'editor-help',
			'keywords'    => [ 'faq', 'questions', 'help' ],
		],
		[
			'name'        => 'cta',
			'title'       => 'Call To Action Panel',
			'description' => 'The bold accent-colored panel with a heading and buttons.',
			'icon'        => 'megaphone',
			'keywords'    => [ 'cta', 'quote', 'contact' ],
		],
		[
			'name'        => 'contact-info',
			'title'       => 'Contact Info + Form',
			'description' => 'Phone/email/address/hours (from Site Settings) beside a contact form.',
			'icon'        => 'email',
			'keywords'    => [ 'contact', 'form' ],
		],
		[
			'name'        => 'header-actions',
			'title'       => 'Header Log in / Sign up',
			'description' => 'Log in and Sign up buttons for the header. Links come from the app URL in Site Settings.',
			'icon'        => 'admin-users',
			'keywords'    => [ 'login', 'sign up', 'header' ],
		],
		[
			'name'        => 'site-footer',
			'title'       => 'Site Footer',
			'description' => 'The full footer: tagline, service links, company links, contact details.',
			'icon'        => 'layout',
			'keywords'    => [ 'footer' ],
		],
		[
			'name'        => 'privacy-policy',
			'title'       => 'Privacy Policy (shared text)',
			'description' => 'The standard Privacy Policy every partner site uses. Only the effective date is set here — the wording is shared and lives in the T-Hub Core plugin (inc/legal.php).',
			'icon'        => 'privacy',
			'keywords'    => [ 'privacy', 'legal', 'data protection' ],
		],
		[
			'name'        => 'terms-of-use',
			'title'       => 'Terms of Use (shared text)',
			'description' => 'The standard Terms of Use every partner site uses. Only the effective date is set here — the wording is shared and lives in the T-Hub Core plugin (inc/legal.php).',
			'icon'        => 'text-page',
			'keywords'    => [ 'terms', 'legal', 'conditions' ],
		],
	];

	foreach ( $blocks as $block ) {
		acf_register_block_type( [
			'name'            => $block['name'],
			'title'           => $block['title'],
			'description'     => $block['description'],
			'render_template' => "blocks/{$block['name']}/render.php",
			'category'        => 'bole',
			'icon'            => $block['icon'],
			'keywords'        => $block['keywords'],
			'supports'        => [ 'align' => false, 'mode' => false, 'jsx' => false ],
		] );
	}
} );

add_filter( 'block_categories_all', function ( $categories ) {
	array_unshift( $categories, [
		'slug'  => 'bole',
		'title' => 'Bole sections',
	] );
	return $categories;
} );

/**
 * Field groups, one per block, location = that block.
 * Shared sub-field shapes (repeaters of text) are written out per group
 * rather than abstracted, so each one stays readable top-to-bottom in the
 * ACF admin UI.
 */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// ---- Announcement Bar ---------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_announcement',
		'title'    => 'Announcement Bar',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/announcement-bar' ] ] ],
		'fields'   => [
			[
				'key'   => 'field_ab_link_label',
				'label' => 'Link label',
				'name'  => 'link_label',
				'type'  => 'text',
				'default_value' => 'Get a quote today →',
			],
			[
				'key'   => 'field_ab_link_url',
				'label' => 'Link URL',
				'name'  => 'link_url',
				'type'  => 'text',
				'default_value' => '#quote',
				'instructions' => 'Shortcuts: #quote, #book, #track, #login and #signup go to this site\'s app (set in Site Settings). Page links like /contact/ also work.',
			],
		],
	] );

	// ---- Hero -----------------------------------------------------------
	$compass = [
		'center' => 'Center',
		'n'  => 'North',
		'ne' => 'North-east',
		'e'  => 'East',
		'se' => 'South-east',
		's'  => 'South',
		'sw' => 'South-west',
		'w'  => 'West',
		'nw' => 'North-west',
	];
	acf_add_local_field_group( [
		'key'      => 'group_block_hero',
		'title'    => 'Hero',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/hero' ] ] ],
		'fields'   => [
			[ 'key' => 'field_hero_eyebrow', 'label' => 'Eyebrow', 'name' => 'eyebrow', 'type' => 'text', 'default_value' => 'Logistics · Cargo · Customs' ],
			[ 'key' => 'field_hero_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'textarea', 'rows' => 2, 'new_lines' => 'br', 'instructions' => 'Press Enter for a line break.', 'default_value' => "Ship anywhere.\nWe handle the rest." ],
			[ 'key' => 'field_hero_subheading', 'label' => 'Subheading', 'name' => 'subheading', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Fast, reliable shipping, tracked every step of the way.' ],
			[ 'key' => 'field_hero_cta1_label', 'label' => 'Primary button label', 'name' => 'cta1_label', 'type' => 'text', 'default_value' => 'Book a shipment', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_hero_cta1_url', 'label' => 'Primary button URL', 'name' => 'cta1_url', 'type' => 'text', 'default_value' => '#book', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_hero_cta2_label', 'label' => 'Secondary button label', 'name' => 'cta2_label', 'type' => 'text', 'default_value' => 'Track a package', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_hero_cta2_url', 'label' => 'Secondary button URL', 'name' => 'cta2_url', 'type' => 'text', 'default_value' => '#track', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_hero_image', 'label' => 'Hero photo', 'name' => 'image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'A wide photo shown full width above the headline. Leave empty to show the shipment map instead.' ],
			[ 'key' => 'field_hero_show_map', 'label' => 'Show interactive shipment map', 'name' => 'show_map', 'type' => 'true_false', 'ui' => true, 'default_value' => 1 ],
			[
				'key' => 'field_hero_origin_label', 'label' => 'Origin label', 'name' => 'origin_label', 'type' => 'text',
				'default_value' => 'Head Office', 'conditional_logic' => [ [ [ 'field' => 'field_hero_show_map', 'operator' => '==', 'value' => '1' ] ] ],
			],
			[
				'key' => 'field_hero_origin_position', 'label' => 'Origin position on map', 'name' => 'origin_position', 'type' => 'select',
				'choices' => $compass, 'default_value' => 'center',
				'conditional_logic' => [ [ [ 'field' => 'field_hero_show_map', 'operator' => '==', 'value' => '1' ] ] ],
			],
			[
				'key' => 'field_hero_origin_dot_size', 'label' => 'Origin dot size (px)', 'name' => 'origin_dot_size', 'type' => 'number',
				'default_value' => 20, 'min' => 8, 'max' => 48, 'wrapper' => [ 'width' => '33' ],
				'conditional_logic' => [ [ [ 'field' => 'field_hero_show_map', 'operator' => '==', 'value' => '1' ] ] ],
			],
			[
				'key' => 'field_hero_dest_dot_size', 'label' => 'Shipment dot size (px)', 'name' => 'dest_dot_size', 'type' => 'number',
				'default_value' => 16, 'min' => 8, 'max' => 48, 'wrapper' => [ 'width' => '33' ],
				'conditional_logic' => [ [ [ 'field' => 'field_hero_show_map', 'operator' => '==', 'value' => '1' ] ] ],
			],
			[
				'key' => 'field_hero_card_icon_size', 'label' => 'Origin card icon size (px)', 'name' => 'card_icon_size', 'type' => 'number',
				'default_value' => 16, 'min' => 8, 'max' => 32, 'wrapper' => [ 'width' => '34' ],
				'instructions' => 'The home icon inside the dark tooltip card.',
				'conditional_logic' => [ [ [ 'field' => 'field_hero_show_map', 'operator' => '==', 'value' => '1' ] ] ],
			],
			[
				'key' => 'field_hero_destinations', 'label' => 'Destinations', 'name' => 'destinations', 'type' => 'repeater',
				'layout' => 'block', 'button_label' => 'Add destination',
				'conditional_logic' => [ [ [ 'field' => 'field_hero_show_map', 'operator' => '==', 'value' => '1' ] ] ],
				'default_value' => [
					[ 'label' => 'Accra, GH', 'shipment_id' => 'SH-4471', 'status' => 'in_transit', 'position' => 'nw' ],
					[ 'label' => 'Nairobi, KE', 'shipment_id' => 'SH-4502', 'status' => 'delivered', 'position' => 'ne' ],
					[ 'label' => 'London, UK', 'shipment_id' => 'SH-4498', 'status' => 'in_transit', 'position' => 'n' ],
					[ 'label' => 'Dubai, AE', 'shipment_id' => 'SH-4487', 'status' => 'delivered', 'position' => 'se' ],
				],
				'sub_fields' => [
					[ 'key' => 'field_hero_dest_label', 'label' => 'City, Country (2-letter code)', 'name' => 'label', 'type' => 'text', 'instructions' => 'e.g. "Accra, GH"', 'wrapper' => [ 'width' => '40' ] ],
					[ 'key' => 'field_hero_dest_shipment', 'label' => 'Shipment ID', 'name' => 'shipment_id', 'type' => 'text', 'instructions' => 'e.g. SH-4471', 'wrapper' => [ 'width' => '25' ] ],
					[ 'key' => 'field_hero_dest_status', 'label' => 'Status', 'name' => 'status', 'type' => 'select', 'choices' => [ 'in_transit' => 'In transit', 'delivered' => 'Delivered' ], 'default_value' => 'in_transit', 'wrapper' => [ 'width' => '20' ] ],
					[ 'key' => 'field_hero_dest_position', 'label' => 'Position', 'name' => 'position', 'type' => 'select', 'choices' => $compass, 'default_value' => 'ne', 'wrapper' => [ 'width' => '15' ] ],
				],
			],
		],
	] );

	// ---- Stats Bar --------------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_stats',
		'title'    => 'Stats Bar',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/stats-bar' ] ] ],
		'fields'   => [
			[
				'key' => 'field_stats_items', 'label' => 'Stats', 'name' => 'stats', 'type' => 'repeater',
				'layout' => 'table', 'button_label' => 'Add stat', 'min' => 1, 'max' => 4,
				'default_value' => [
					[ 'value' => '50+', 'label' => 'Countries we ship to', 'accent' => 0 ],
					[ 'value' => '10k', 'label' => 'Packages delivered', 'accent' => 0 ],
					[ 'value' => '99%', 'label' => 'Delivered on time', 'accent' => 0 ],
					[ 'value' => '2020', 'label' => 'Moving packages since', 'accent' => 1 ],
				],
				'sub_fields' => [
					[ 'key' => 'field_stats_value', 'label' => 'Value', 'name' => 'value', 'type' => 'text', 'instructions' => 'e.g. 35+, 120k, 98%, 2019', 'wrapper' => [ 'width' => '30' ] ],
					[ 'key' => 'field_stats_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'wrapper' => [ 'width' => '50' ] ],
					[ 'key' => 'field_stats_accent', 'label' => 'Accent color', 'name' => 'accent', 'type' => 'true_false', 'ui' => true, 'wrapper' => [ 'width' => '20' ] ],
				],
			],
		],
	] );

	// ---- Trusted Couriers --------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_couriers',
		'title'    => 'Trusted Couriers',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/trusted-couriers' ] ] ],
		'fields'   => [
			[ 'key' => 'field_couriers_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => 'Shipped through trusted global couriers' ],
			[
				'key' => 'field_couriers_list', 'label' => 'Couriers', 'name' => 'couriers', 'type' => 'repeater',
				'layout' => 'table', 'button_label' => 'Add courier',
				'default_value' => [
					[ 'name' => 'DHL' ], [ 'name' => 'FedEx' ], [ 'name' => 'UPS' ],
					[ 'name' => 'Aramex' ], [ 'name' => 'DPD' ], [ 'name' => 'TNT' ],
				],
				'sub_fields' => [
					[ 'key' => 'field_courier_name', 'label' => 'Name', 'name' => 'name', 'type' => 'text', 'instructions' => 'Plain text only — we never reproduce another company\'s logo artwork.' ],
				],
			],
		],
	] );

	// ---- Services List ------------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_services_list',
		'title'    => 'Services List',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/services-list' ] ] ],
		'fields'   => [
			[ 'key' => 'field_sl_eyebrow', 'label' => 'Eyebrow', 'name' => 'eyebrow', 'type' => 'text', 'default_value' => 'Our Services' ],
			[ 'key' => 'field_sl_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => 'Everything it takes to move your goods, end to end' ],
			[ 'key' => 'field_sl_intro', 'label' => 'Intro paragraph', 'name' => 'intro', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'A closer look at each service we offer, from pickup to final delivery.' ],
		],
	] );

	// ---- Services Teaser (homepage grid) ------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_services_teaser',
		'title'    => 'Services Teaser',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/services-teaser' ] ] ],
		'fields'   => [
			[ 'key' => 'field_st_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => 'Everything it takes to move your goods' ],
			[ 'key' => 'field_st_intro', 'label' => 'Intro paragraph', 'name' => 'intro', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'From the first question to the final doorstep, one team handles your shipment.' ],
		],
	] );

	// ---- How It Works -------------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_how',
		'title'    => 'How It Works',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/how-it-works' ] ] ],
		'fields'   => [
			[ 'key' => 'field_how_eyebrow', 'label' => 'Eyebrow', 'name' => 'eyebrow', 'type' => 'text', 'default_value' => 'How It Works' ],
			[ 'key' => 'field_how_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => 'Four steps from booking to doorstep' ],
			[ 'key' => 'field_how_image', 'label' => 'Photo (optional)', 'name' => 'image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Shown beside the steps on wide screens. Leave empty for a card grid.' ],
			[
				'key' => 'field_how_steps', 'label' => 'Steps', 'name' => 'steps', 'type' => 'repeater',
				'layout' => 'block', 'button_label' => 'Add step', 'min' => 2, 'max' => 6,
				'default_value' => [
					[ 'title' => 'Book your shipment', 'body' => "Tell us what you're sending, where it's headed, and get an instant quote." ],
					[ 'title' => 'We collect it', 'body' => 'A rider or courier partner picks up from your door or warehouse — no drop-off needed.' ],
					[ 'title' => 'Customs & transit', 'body' => "We handle paperwork, duties and clearance so nothing gets stuck along the way." ],
					[ 'title' => 'Delivered', 'body' => "Track every leg of the journey until it lands in your customer's hands." ],
				],
				'sub_fields' => [
					[ 'key' => 'field_how_step_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ],
					[ 'key' => 'field_how_step_body', 'label' => 'Body', 'name' => 'body', 'type' => 'textarea', 'rows' => 2 ],
				],
			],
		],
	] );

	// ---- Testimonial ------------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_testimonial',
		'title'    => 'Testimonial',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/testimonial' ] ] ],
		'fields'   => [
			[ 'key' => 'field_testimonial_quote', 'label' => 'Quote', 'name' => 'quote', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'They tracked our shipment every step of the way and cleared customs faster than any courier we had used before.' ],
			[ 'key' => 'field_testimonial_name', 'label' => 'Customer name', 'name' => 'customer_name', 'type' => 'text', 'default_value' => '', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_testimonial_role', 'label' => 'Role, company, city', 'name' => 'role', 'type' => 'text', 'default_value' => '', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_testimonial_photo', 'label' => 'Photo (optional)', 'name' => 'photo', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'thumbnail' ],
		],
	] );

	// ---- FAQ --------------------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_faq',
		'title'    => 'FAQ',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/faq' ] ] ],
		'fields'   => [
			[ 'key' => 'field_faq_eyebrow', 'label' => 'Eyebrow', 'name' => 'eyebrow', 'type' => 'text', 'default_value' => 'FAQ' ],
			[ 'key' => 'field_faq_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => 'Frequently asked questions' ],
			[
				'key' => 'field_faq_items', 'label' => 'Questions', 'name' => 'items', 'type' => 'repeater',
				'layout' => 'block', 'button_label' => 'Add question', 'min' => 1,
				'sub_fields' => [
					[ 'key' => 'field_faq_question', 'label' => 'Question', 'name' => 'question', 'type' => 'text' ],
					[ 'key' => 'field_faq_answer', 'label' => 'Answer', 'name' => 'answer', 'type' => 'textarea', 'rows' => 3, 'new_lines' => 'br' ],
				],
				'default_value' => [
					[ 'question' => 'How long does shipping usually take?', 'answer' => 'Delivery times vary by destination and service level — your quote will show an estimated window before you book.' ],
					[ 'question' => 'Can you handle customs clearance for me?', 'answer' => 'Yes, customs clearance is included as one of our core services — see the Services page for details.' ],
					[ 'question' => 'How do I track my shipment?', 'answer' => 'Every shipment comes with a tracking ID you can use to follow its status in real time.' ],
				],
			],
		],
	] );

	// ---- CTA ------------------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_cta',
		'title'    => 'CTA Panel',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/cta' ] ] ],
		'fields'   => [
			[ 'key' => 'field_cta_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => 'Ready to ship with us?' ],
			[ 'key' => 'field_cta_body', 'label' => 'Body', 'name' => 'body', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Tell us what you are sending and where. We will get back to you with a quote.' ],
			[ 'key' => 'field_cta_btn1_label', 'label' => 'Primary button label', 'name' => 'btn1_label', 'type' => 'text', 'default_value' => 'Get a quote', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_cta_btn1_url', 'label' => 'Primary button URL', 'name' => 'btn1_url', 'type' => 'text', 'default_value' => '#quote', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_cta_btn2_label', 'label' => 'Secondary button label (optional — clear it to hide this button)', 'name' => 'btn2_label', 'type' => 'text', 'default_value' => 'Talk to us', 'wrapper' => [ 'width' => '50' ] ],
			[ 'key' => 'field_cta_btn2_url', 'label' => 'Secondary button URL', 'name' => 'btn2_url', 'type' => 'text', 'default_value' => '/contact/', 'wrapper' => [ 'width' => '50' ] ],
		],
	] );

	// ---- Contact Info -----------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_contact',
		'title'    => 'Contact Info',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/contact-info' ] ] ],
		'fields'   => [
			[ 'key' => 'field_contact_eyebrow', 'label' => 'Eyebrow', 'name' => 'eyebrow', 'type' => 'text', 'default_value' => 'Contact' ],
			[ 'key' => 'field_contact_heading', 'label' => 'Heading', 'name' => 'heading', 'type' => 'text', 'default_value' => "Let's get your shipment moving" ],
			[ 'key' => 'field_contact_intro', 'label' => 'Intro paragraph', 'name' => 'intro', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Have a question or a shipment ready to go? Send us a message and our team will get back to you shortly.' ],
			[
				'key' => 'field_contact_form_shortcode', 'label' => 'Form shortcode (optional)', 'name' => 'form_shortcode', 'type' => 'text',
				'instructions' => 'Only fill this in to use a different form on this one page. Leave blank to use the form set in Site Settings.',
			],
		],
	] );

	// ---- Site Footer -------------------------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_footer',
		'title'    => 'Site Footer',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/site-footer' ] ] ],
		'fields'   => [
			[ 'key' => 'field_footer_tagline', 'label' => 'Tagline', 'name' => 'tagline', 'type' => 'text', 'default_value' => 'Local and international logistics.' ],
			[
				'key' => 'field_footer_company_links', 'label' => 'Company links', 'name' => 'company_links', 'type' => 'repeater',
				'layout' => 'table', 'button_label' => 'Add link',
				'sub_fields' => [
					[ 'key' => 'field_footer_company_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
					[ 'key' => 'field_footer_company_url', 'label' => 'URL', 'name' => 'url', 'type' => 'text', 'wrapper' => [ 'width' => '60' ] ],
				],
				'default_value' => [
					[ 'label' => 'About us', 'url' => '/about/' ],
					[ 'label' => 'Track shipment', 'url' => '#track' ],
					[ 'label' => 'Get a quote', 'url' => '#quote' ],
					[ 'label' => 'Terms of use', 'url' => '/terms-of-use/' ],
					[ 'label' => 'Privacy policy', 'url' => '/privacy-policy/' ],
				],
			],
		],
	] );

	// ---- Privacy Policy (shared text) --------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_privacy_policy',
		'title'    => 'Privacy Policy',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/privacy-policy' ] ] ],
		'fields'   => [
			[
				'key'            => 'field_privacy_effective_date',
				'label'          => 'Effective date',
				'name'           => 'effective_date',
				'type'           => 'date_picker',
				'display_format' => 'F j, Y',
				'return_format'  => 'Y-m-d',
				'instructions'   => 'Leave blank to show this page\'s publish date. The policy wording itself is shared by every partner site and lives in the T-Hub Core plugin (inc/legal.php) — edit it there, not per site.',
			],
		],
	] );

	// ---- Terms of Use (shared text) ----------------------------------------
	acf_add_local_field_group( [
		'key'      => 'group_block_terms_of_use',
		'title'    => 'Terms of Use',
		'location' => [ [ [ 'param' => 'block', 'operator' => '==', 'value' => 'acf/terms-of-use' ] ] ],
		'fields'   => [
			[
				'key'            => 'field_terms_effective_date',
				'label'          => 'Effective date',
				'name'           => 'effective_date',
				'type'           => 'date_picker',
				'display_format' => 'F j, Y',
				'return_format'  => 'Y-m-d',
				'instructions'   => 'Leave blank to show this page\'s publish date. The terms wording itself is shared by every partner site and lives in the T-Hub Core plugin (inc/legal.php) — edit it there, not per site.',
			],
		],
	] );
} );
