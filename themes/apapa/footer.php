<?php
/** Apapa footer: dark, with the logo and a button on the left and link columns on the right. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$apapa_text    = get_theme_mod( 'forma_footer_text', '' );
$apapa_text    = $apapa_text ? $apapa_text : ( get_theme_mod( 'forma_footer_tagline', true ) ? get_bloginfo( 'description' ) : '' );
$apapa_email   = sanitize_email( thub_lekki_setting( 'email', get_theme_mod( 'forma_footer_email', '' ) ) );
$apapa_phone   = thub_lekki_setting( 'phone', get_theme_mod( 'forma_footer_phone', '' ) );
$apapa_address = thub_lekki_setting( 'address', '' );
$apapa_socials = thub_lekki_socials();
foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' ) as $apapa_key => $apapa_label ) {
	$apapa_url = get_theme_mod( 'forma_social_' . $apapa_key, '' );
	if ( $apapa_url ) {
		$apapa_socials[] = array( $apapa_label, $apapa_url );
	}
}
$apapa_columns = array(
	__( 'Services', 'forma-studio' ) => array_map(
		static function ( $post ) {
			return array( get_the_title( $post ), '/services/#' . $post->post_name );
		},
		thub_lekki_services( 6 )
	),
	__( 'Company', 'forma-studio' )  => array(
		array( __( 'About us', 'forma-studio' ), '/about/' ),
		array( __( 'Contact', 'forma-studio' ), '/contact/' ),
		array( __( 'Questions', 'forma-studio' ), '/faq/' ),
		array( __( 'Track shipment', 'forma-studio' ), '#track' ),
	),
	__( 'Legal', 'forma-studio' )    => array(
		array( __( 'Privacy policy', 'forma-studio' ), '/privacy-policy/' ),
		array( __( 'Terms of use', 'forma-studio' ), '/terms-of-use/' ),
	),
);
?>
<footer class="apapa-footer">
	<div class="wrap">
		<?php if ( get_theme_mod( 'forma_footer_widgets', true ) && is_active_sidebar( 'footer' ) ) { ?><div class="forma-widgets"><?php dynamic_sidebar( 'footer' ); ?></div><?php } ?>
		<div class="apapa-footer__grid">
			<div class="apapa-footer__brand<?php echo apapa_option( 'apapa_white_logo' ) ? ' has-white-logo' : ''; ?>">
				<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( thub_lekki_brand() ); ?></a><?php } ?>
				<?php if ( $apapa_text ) { ?><p><?php echo esc_html( $apapa_text ); ?></p><?php } ?>
				<?php if ( $apapa_phone || $apapa_email || $apapa_address ) { ?>
				<div class="apapa-footer__contact">
					<?php if ( $apapa_phone ) { ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $apapa_phone ) ); ?>"><?php echo esc_html( $apapa_phone ); ?></a><?php } ?>
					<?php if ( $apapa_email ) { ?><a href="<?php echo esc_url( 'mailto:' . $apapa_email ); ?>"><?php echo esc_html( $apapa_email ); ?></a><?php } ?>
					<?php if ( $apapa_address ) { ?><span><?php echo nl2br( esc_html( $apapa_address ) ); ?></span><?php } ?>
				</div>
				<?php } ?>
				<a class="btn apapa-footer__button" href="<?php echo esc_url( thub_lekki_link( '#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'forma-studio' ); ?></a>
			</div>
			<div class="apapa-footer__links">
				<?php foreach ( $apapa_columns as $apapa_title => $apapa_links ) { if ( $apapa_links ) { ?>
				<div><h2><?php echo esc_html( $apapa_title ); ?></h2><?php foreach ( $apapa_links as $apapa_link ) { ?><a href="<?php echo esc_url( thub_lekki_link( $apapa_link[1] ) ); ?>"><?php echo esc_html( $apapa_link[0] ); ?></a><?php } ?></div>
				<?php } } ?>
			</div>
		</div>
		<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'apapa-footer__menu', 'fallback_cb' => false, 'depth' => 1 ) ); ?>
	</div>
	<div class="apapa-footer__bottom"><div class="wrap">
		<span><?php echo esc_html( forma_design_copyright() ); ?></span>
		<?php if ( $apapa_socials ) { ?><nav aria-label="<?php esc_attr_e( 'Social profiles', 'forma-studio' ); ?>"><?php foreach ( $apapa_socials as $apapa_social ) { ?><a href="<?php echo esc_url( $apapa_social[1] ); ?>"><?php echo esc_html( $apapa_social[0] ); ?></a><?php } ?></nav><?php } ?>
		<span><?php esc_html_e( 'Powered by Terminal Africa', 'forma-studio' ); ?></span>
	</div></div>
</footer>
<?php wp_footer(); ?></body></html>
