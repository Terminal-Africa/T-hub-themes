<?php
/** Apapa header: accent bar, logo, menu, search, log in and one button. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html><html <?php language_attributes(); ?> class="no-js"><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'forma-studio' ); ?></a>
<?php apapa_topbar(); ?>
<header class="forma-site-header"><div class="wrap nav">
	<div class="branding"><?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( thub_lekki_brand() ); ?></a><?php } ?></div>
	<nav class="links" id="forma-navigation" aria-label="<?php esc_attr_e( 'Main menu', 'forma-studio' ); ?>">
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'forma-menu', 'fallback_cb' => 'forma_fallback_menu', 'depth' => 0 ) ); ?>
		<div class="apapa-menu-extra">
			<?php if ( apapa_option( 'apapa_search' ) ) { ?><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php esc_html_e( 'Search', 'forma-studio' ); ?></a><?php } ?>
			<?php apapa_login_link(); ?>
			<?php apapa_header_button(); ?>
		</div>
	</nav>
	<div class="tools">
		<?php if ( apapa_option( 'apapa_search' ) ) { ?><a class="apapa-round apapa-wide-only" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" aria-label="<?php esc_attr_e( 'Search', 'forma-studio' ); ?>"><?php echo apapa_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php } ?>
		<?php apapa_login_link( 'apapa-wide-only' ); ?>
		<?php apapa_header_button( 'apapa-wide-only' ); ?>
		<button class="mobile forma-nav-toggle apapa-round" aria-controls="forma-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'forma-studio' ); ?>"><?php echo apapa_icon( 'menu', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
	</div>
</div></header>
