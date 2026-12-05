<?php
/**
 * Renders the shared Privacy Policy text (T-Hub Core, inc/legal.php) with this
 * site's own company name, email and domain filled in. The only thing that
 * varies per site is the Effective date field below — the wording itself
 * is edited in T-Hub Core's inc/legal.php, once, for every partner site at once.
 *
 * @var array $block
 */

if ( ! function_exists( 'thub_privacy_policy_body' ) ) {
	return; // T-Hub Core is not active, so there is no legal text to show.
}

$effective_date = get_field( 'effective_date' );
$effective_date = $effective_date ? date_i18n( 'F j, Y', strtotime( $effective_date ) ) : get_the_date( 'F j, Y' );

$tokens            = thub_legal_tokens();
$tokens['{{effective_date}}'] = $effective_date;
$body              = strtr( thub_privacy_policy_body(), $tokens );
?>
<div class="bole-legal">
	<p class="bole-legal__effective">Effective date: <?php echo esc_html( $effective_date ); ?></p>
	<?php echo wp_kses_post( $body ); ?>
</div>
