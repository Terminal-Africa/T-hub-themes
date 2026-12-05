<?php
/**
 * Header Log in / Sign up buttons. The links go to this site's app
 * (app.<site domain>, from T-Hub Core), so nothing here changes per customer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$login_url  = thub_bole_link( '#login' );
$signup_url = thub_bole_link( '#signup' );
?>
<div class="bole-header__actions">
	<a class="bole-header__link" href="<?php echo esc_url( $login_url ); ?>"><?php esc_html_e( 'Log in', 'bole' ); ?></a>
	<a class="bole-btn bole-btn--primary bole-btn--sm" href="<?php echo esc_url( $signup_url ); ?>"><?php esc_html_e( 'Sign up', 'bole' ); ?></a>
</div>
