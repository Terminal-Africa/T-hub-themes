<?php
/**
 * "Service" custom post type — one post per service a site offers
 * (International shipping, Customs clearance, etc). The services-list block
 * queries this post type automatically, so adding a service on any client
 * site is: Services > Add New, no code and no block editing involved.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'service', [
		'labels' => [
			'name'          => 'Services',
			'singular_name' => 'Service',
			'add_new_item'  => 'Add New Service',
			'edit_item'     => 'Edit Service',
			'all_items'     => 'All Services',
		],
		'public'       => true,
		'show_in_rest' => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-car',
		'supports'     => [ 'title', 'page-attributes' ],
		'has_archive'  => false,
		'rewrite'      => [ 'slug' => 'services' ],
	] );
} );

/**
 * A small curated icon set so every site's service icons stay consistent
 * with the brand's stroke-icon style, without anyone needing design or SVG
 * skills to add a new service. Add more slugs here as the catalog grows.
 */
function thub_service_icon_choices(): array {
	return [
		'globe'       => 'Globe (international)',
		'truck'       => 'Truck (interstate / local)',
		'import'      => 'Import (arrow into box)',
		'customs'     => 'Customs (shield check)',
		'package'     => 'Package (box)',
		'consult'     => 'Consultation (speech bubble)',
	];
}


add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( [
		'key'      => 'group_service',
		'title'    => 'Service details',
		'location' => [
			[
				[
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'service',
				],
			],
		],
		'fields'   => [
			[
				'key'     => 'field_service_icon',
				'label'   => 'Icon',
				'name'    => 'icon',
				'type'    => 'select',
				'choices' => thub_service_icon_choices(),
				'default_value' => 'package',
			],
			[
				'key'   => 'field_service_body',
				'label' => 'Description',
				'name'  => 'body',
				'type'  => 'textarea',
				'rows'  => 3,
				'instructions' => 'One or two sentences on what this service covers.',
			],
			[
				'key'   => 'field_service_features',
				'label' => "What's included",
				'name'  => 'features',
				'type'  => 'repeater',
				'layout' => 'table',
				'button_label' => 'Add line',
				'sub_fields' => [
					[
						'key'  => 'field_service_feature_text',
						'label' => 'Line',
						'name'  => 'text',
						'type'  => 'text',
					],
				],
			],
		],
	] );
} );
