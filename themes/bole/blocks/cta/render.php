<?php
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here.
$heading     = get_field( 'heading' ) ?: 'Ready to ship with us?';
$body        = get_field( 'body' ) ?: 'Tell us what you are sending and where. We will get back to you with a quote.';
$btn1_label  = get_field( 'btn1_label' ) ?: 'Get a quote';
$btn1_url    = get_field( 'btn1_url' ) ?: '#quote';
$btn2_label  = get_field( 'btn2_label' );
$btn2_url    = get_field( 'btn2_url' ) ?: '#';
?>
<section class="bole-cta">
	<div class="bole-cta__panel">
		<div>
			<?php if ( $heading ) : ?><h2 class="bole-cta__heading"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
			<?php if ( $body ) : ?><p class="bole-cta__body"><?php echo esc_html( $body ); ?></p><?php endif; ?>
		</div>
		<div class="bole-cta__actions">
			<?php if ( $btn1_label ) : ?>
				<a class="bole-btn bole-btn--dark" href="<?php echo esc_url( thub_bole_link( $btn1_url ) ); ?>"><?php echo esc_html( $btn1_label ); ?></a>
			<?php endif; ?>
			<?php if ( $btn2_label ) : ?>
				<a class="bole-btn bole-btn--outline" style="background:transparent;border-color:var(--wp--preset--color--brand-primary);color:var(--wp--preset--color--brand-primary)" href="<?php echo esc_url( thub_bole_link( $btn2_url ) ); ?>"><?php echo esc_html( $btn2_label ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
