<?php
/** Atmosphere footer: quiet link columns, contact details and one bottom line. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$atmo_email   = sanitize_email( thub_lekki_setting( 'email', get_theme_mod( 'forma_footer_email', '' ) ) );
$atmo_phone   = thub_lekki_setting( 'phone', get_theme_mod( 'forma_footer_phone', '' ) );
$atmo_address = thub_lekki_setting( 'address', '' );
$atmo_text    = get_theme_mod( 'forma_footer_text', '' );
$atmo_socials = thub_lekki_socials();
foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' ) as $atmo_key => $atmo_label ) {
	$atmo_url = get_theme_mod( 'forma_social_' . $atmo_key, '' );
	if ( $atmo_url ) {
		$atmo_socials[] = array( $atmo_label, $atmo_url );
	}
}
?>
<footer class="atmo-footer">
	<div class="wrap">
		<?php if ( get_theme_mod( 'forma_footer_widgets', true ) && is_active_sidebar( 'footer' ) ) { ?><div class="forma-widgets"><?php dynamic_sidebar( 'footer' ); ?></div><?php } ?>
		<div class="atmo-footer__grid">
			<div class="atmo-footer__brand">
				<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( thub_lekki_brand() ); ?></a><?php } ?>
				<?php if ( $atmo_text ) { ?><p><?php echo esc_html( $atmo_text ); ?></p><?php } elseif ( get_theme_mod( 'forma_footer_tagline', true ) && get_bloginfo( 'description' ) ) { ?><p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p><?php } ?>
			</div>
			<?php thub_lekki_footer_columns(); ?>
			<div class="atmo-footer__contact">
				<strong><?php esc_html_e( 'Contact', 'forma-studio' ); ?></strong>
				<?php if ( $atmo_phone ) { ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $atmo_phone ) ); ?>"><?php echo esc_html( $atmo_phone ); ?></a><?php } ?>
				<?php if ( $atmo_email ) { ?><a href="<?php echo esc_url( 'mailto:' . $atmo_email ); ?>"><?php echo esc_html( $atmo_email ); ?></a><?php } ?>
				<?php if ( $atmo_address ) { ?><span><?php echo nl2br( esc_html( $atmo_address ) ); ?></span><?php } ?>
				<?php if ( ! $atmo_phone && ! $atmo_email && ! $atmo_address ) { ?><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Send us a message', 'forma-studio' ); ?></a><?php } ?>
			</div>
		</div>
		<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'atmo-footer__menu', 'fallback_cb' => false, 'depth' => 1 ) ); ?>
		<div class="atmo-footer__bottom">
			<span><?php echo esc_html( forma_design_copyright() ); ?></span>
			<span><?php esc_html_e( 'Powered by Terminal Africa', 'forma-studio' ); ?></span>
			<?php if ( $atmo_socials ) { ?><nav aria-label="<?php esc_attr_e( 'Social profiles', 'forma-studio' ); ?>"><?php foreach ( $atmo_socials as $atmo_social ) { ?><a href="<?php echo esc_url( $atmo_social[1] ); ?>"><?php echo esc_html( $atmo_social[0] ); ?></a><?php } ?></nav><?php } ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?></body></html>
