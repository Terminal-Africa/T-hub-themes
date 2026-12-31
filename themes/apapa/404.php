<?php
/** Apapa 404. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header(); ?>
<main id="main-content" tabindex="-1" class="forma-landing">
	<section class="thub-section apapa-banner"><div class="wrap">
		<p class="eyebrow"><?php esc_html_e( 'Page not found', 'forma-studio' ); ?></p>
		<h1><?php esc_html_e( 'This page has moved or does not exist.', 'forma-studio' ); ?></h1>
		<p><?php esc_html_e( 'If you are looking for a shipment, use the tracking page.', 'forma-studio' ); ?></p>
		<div class="wp-block-buttons">
			<div class="wp-block-button"><a class="wp-block-button__link" href="<?php echo esc_url( thub_lekki_link( '#track' ) ); ?>"><?php esc_html_e( 'Track a package', 'forma-studio' ); ?></a></div>
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'forma-studio' ); ?></a></div>
		</div>
	</div></section>
</main>
<?php get_footer();
