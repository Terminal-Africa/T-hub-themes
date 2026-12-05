<?php
/** Bole footer: quote card, link columns, brand and contact details. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bole_email   = function_exists( 'thub_lekki_setting' ) ? sanitize_email( thub_lekki_setting( 'email', '' ) ) : '';
$bole_phone   = function_exists( 'thub_lekki_setting' ) ? thub_lekki_setting( 'phone', '' ) : '';
$bole_address = function_exists( 'thub_lekki_setting' ) ? thub_lekki_setting( 'address', '' ) : '';
$bole_socials = function_exists( 'thub_lekki_socials' ) ? thub_lekki_socials() : array();
$bole_link    = function_exists( 'thub_lekki_link' ) ? 'thub_lekki_link' : 'esc_url';
?>
<footer class="bole-footer">
	<div class="wrap bole-footer__grid">
		<div class="bole-footer__cta">
			<p class="bole-eyebrow"><?php esc_html_e( 'Get a quote', 'forma-studio' ); ?></p>
			<h3><?php esc_html_e( 'Ready to ship with us?', 'forma-studio' ); ?></h3>
			<p><?php esc_html_e( 'See the price before you book. Pickup from your door, tracked all the way.', 'forma-studio' ); ?></p>
			<a class="btn bole-footer__btn" href="<?php echo esc_url( call_user_func( $bole_link, '#quote' ) ); ?>"><?php esc_html_e( 'Get a quote', 'forma-studio' ); ?></a>
		</div>
		<div class="bole-footer__links"><?php if ( function_exists( 'thub_lekki_footer_columns' ) ) { thub_lekki_footer_columns(); } ?></div>
		<div class="bole-footer__brand">
			<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?><a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( function_exists( 'thub_lekki_brand' ) ? thub_lekki_brand() : get_bloginfo( 'name' ) ); ?></a><?php } ?>
			<?php if ( get_bloginfo( 'description' ) ) { ?><p class="bole-footer__tagline"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p><?php } ?>
			<ul class="bole-footer__contact">
				<?php if ( $bole_phone ) { ?><li class="is-phone"><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $bole_phone ) ); ?>"><?php echo esc_html( $bole_phone ); ?></a></li><?php } ?>
				<?php if ( $bole_email ) { ?><li class="is-email"><a href="<?php echo esc_url( 'mailto:' . $bole_email ); ?>"><?php echo esc_html( $bole_email ); ?></a></li><?php } ?>
				<?php if ( $bole_address ) { ?><li class="is-address"><?php echo esc_html( $bole_address ); ?></li><?php } ?>
			</ul>
			<?php if ( $bole_socials ) { ?><nav class="bole-footer__social" aria-label="<?php esc_attr_e( 'Social profiles', 'forma-studio' ); ?>"><?php foreach ( $bole_socials as $social ) { ?><a href="<?php echo esc_url( $social[1] ); ?>"><?php echo esc_html( $social[0] ); ?></a><?php } ?></nav><?php } ?>
		</div>
	</div>
	<div class="wrap bole-footer__bottom">
		<span><?php echo esc_html( function_exists( 'forma_design_copyright' ) ? forma_design_copyright() : '© ' . gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></span>
		<span><?php esc_html_e( 'Powered by Terminal Africa', 'forma-studio' ); ?></span>
		<?php if ( get_privacy_policy_url() ) { ?><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy', 'forma-studio' ); ?></a><?php } ?>
	</div>
</footer>
<?php wp_footer(); ?></body></html>
