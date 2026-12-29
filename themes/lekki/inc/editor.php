<?php
/**
 * Editor: make the block editor look like the site, and give the T-Hub pieces
 * real blocks with a live preview instead of shortcodes and raw HTML.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Load the site styles into the editor (WordPress scopes them to the content area). */
function thub_lekki_editor_styles() {
	add_editor_style( array( 'style.css', 'assets/design.css', 'assets/thub.css', 'editor-style.css' ) );
}
add_action( 'after_setup_theme', 'thub_lekki_editor_styles', 20 );

/** Customizer colours, fonts and sizes in the editor too. */
function thub_lekki_editor_settings( $settings, $context ) {
	if ( function_exists( 'forma_design_css' ) ) {
		$settings['styles'][] = array( 'css' => forma_design_css() );
	}
	// Pages are full width on the site, so edit them that way. WordPress
	// otherwise squeezes every block into theme.json's 800px text column, and
	// its own admin styles change the margins of .wrap. On ordinary pages only
	// the T-Hub sections are full width; text stays in the column.
	if ( ! empty( $context->post ) && 'page' === $context->post->post_type ) {
		$wide = 'template-landing.php' === get_page_template_slug( $context->post )
			? '.is-root-container > *'
			: '.is-root-container > :is(.wrap, .atmo, [class*="bole-"], [class*="thub-"], [class*="forma-landing"])';
		$settings['styles'][] = array(
			'css' => $wide . ' { max-width: none !important; }'
				. '.is-root-container .wrap:not(.bole-cta) { max-width: 1420px !important; margin-left: auto !important; margin-right: auto !important; padding-left: 5% !important; padding-right: 5% !important; }',
		);
	}
	return $settings;
}
add_filter( 'block_editor_settings_all', 'thub_lekki_editor_settings', 10, 2 );

function thub_lekki_editor_assets() {
	if ( function_exists( 'forma_design_fonts' ) ) {
		forma_design_fonts();
	}
	wp_enqueue_script(
		'thub-lekki-editor',
		get_template_directory_uri() . '/assets/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-dom-ready', 'wp-i18n' ),
		wp_get_theme( get_template() )->get( 'Version' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'thub_lekki_editor_assets' );

/** Dynamic blocks: rendered by PHP on the site and previewed live in the editor. */
function thub_lekki_register_blocks() {
	$blocks = array(
		'services'    => array( 'thub_lekki_services_shortcode', array( 'compact' => array( 'type' => 'boolean', 'default' => false ) ) ),
		'contact'     => array( 'thub_lekki_contact_shortcode', array() ),
		'legal'       => array( 'thub_lekki_legal_shortcode', array( 'type' => array( 'type' => 'string', 'default' => 'privacy' ) ) ),
		'hero-visual' => array( 'thub_lekki_hero_visual', array(
			'from'   => array( 'type' => 'string', 'default' => 'LOS' ),
			'to'     => array( 'type' => 'string', 'default' => 'LHR' ),
			'number' => array( 'type' => 'string', 'default' => 'TRK 2048 1193' ),
			'eta'    => array( 'type' => 'string', 'default' => '2 days' ),
		) ),
		'ticker'      => array( 'thub_lekki_ticker', array( 'items' => array( 'type' => 'string', 'default' => "Door-to-door pickup\nCustoms handled\nLive tracking\nInsured cargo\nLocal, interstate and international" ) ) ),
	);
	foreach ( $blocks as $name => $def ) {
		register_block_type(
			'thub/' . $name,
			array(
				'api_version'     => 2,
				'attributes'      => $def[1],
				'render_callback' => $def[0],
			)
		);
	}
}
add_action( 'init', 'thub_lekki_register_blocks' );

function thub_lekki_hero_visual( $atts ) {
	$a = wp_parse_args( (array) $atts, array( 'from' => 'LOS', 'to' => 'LHR', 'number' => 'TRK 2048 1193', 'eta' => '2 days' ) );
	ob_start();
	?>
<div class="thub-hero__visual" aria-hidden="true">
<svg class="thub-hero__route" viewBox="0 0 400 300" preserveAspectRatio="none"><path d="M30 140 C 110 10, 270 10, 362 70" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="2 9" stroke-linecap="round"/></svg>
<span class="thub-hero__pin thub-hero__pin--from"><?php echo esc_html( $a['from'] ); ?></span>
<span class="thub-hero__pin thub-hero__pin--to"><?php echo esc_html( $a['to'] ); ?></span>
<div class="thub-track-card">
<div class="thub-track-card__top"><span><?php esc_html_e( 'Shipment', 'forma-studio' ); ?></span><b><?php esc_html_e( 'In transit', 'forma-studio' ); ?></b></div>
<p class="thub-track-card__id"><?php echo esc_html( $a['number'] ); ?></p>
<ol class="thub-track-card__steps">
<li class="is-done"><span></span><?php esc_html_e( 'Booked', 'forma-studio' ); ?></li>
<li class="is-done"><span></span><?php esc_html_e( 'Picked up', 'forma-studio' ); ?></li>
<li class="is-now"><span></span><?php esc_html_e( 'In transit', 'forma-studio' ); ?></li>
<li><span></span><?php esc_html_e( 'Delivered', 'forma-studio' ); ?></li>
</ol>
<div class="thub-track-card__foot"><span><?php esc_html_e( 'Estimated delivery', 'forma-studio' ); ?></span><b><?php echo esc_html( $a['eta'] ); ?></b></div>
</div>
</div>
	<?php
	return (string) ob_get_clean();
}

function thub_lekki_ticker( $atts ) {
	$items = array_filter( array_map( 'trim', explode( "\n", isset( $atts['items'] ) ? (string) $atts['items'] : '' ) ) );
	if ( ! $items ) {
		return '';
	}
	$spans = '';
	foreach ( $items as $item ) {
		$spans .= '<span>' . esc_html( $item ) . '</span>';
	}
	return '<div class="thub-ticker" aria-hidden="true"><div class="thub-ticker__track">' . $spans . $spans . '</div></div>';
}

/**
 * Swap the old shortcode and raw-HTML pieces in existing pages for the new blocks.
 * Only exact matches of what the theme itself inserted are touched.
 */
function thub_lekki_migrate_blocks() {
	$map = array(
		"<!-- wp:shortcode -->\n[thub_services]\n<!-- /wp:shortcode -->"              => '<!-- wp:thub/services /-->',
		"<!-- wp:shortcode -->\n[thub_contact]\n<!-- /wp:shortcode -->"               => '<!-- wp:thub/contact /-->',
		"<!-- wp:shortcode -->\n[thub_legal type=\"privacy\"]\n<!-- /wp:shortcode -->" => '<!-- wp:thub/legal /-->',
		"<!-- wp:shortcode -->\n[thub_legal type=\"terms\"]\n<!-- /wp:shortcode -->"   => '<!-- wp:thub/legal {"type":"terms"} /-->',
	);
	$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 50 ) );
	foreach ( $pages as $page ) {
		$content = strtr( $page->post_content, $map );
		$content = preg_replace( '#<!-- wp:html -->\s*<div class="thub-hero__visual".*?<!-- /wp:html -->#s', '<!-- wp:thub/hero-visual /-->', $content );
		$content = preg_replace( '#<!-- wp:html -->\s*<div class="thub-ticker".*?<!-- /wp:html -->#s', '<!-- wp:thub/ticker /-->', $content );
		if ( (int) get_option( 'page_on_front' ) === (int) $page->ID ) {
			$content = str_replace( '<!-- wp:thub/services /-->', '<!-- wp:thub/services {"compact":true} /-->', $content );
		}
		if ( $content !== $page->post_content ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_content' => $content ) );
		}
	}
}
