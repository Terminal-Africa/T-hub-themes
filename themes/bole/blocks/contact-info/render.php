<?php
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here.
$eyebrow        = get_field( 'eyebrow' ) ?: 'Contact';
$heading        = get_field( 'heading' ) ?: "Let's get your shipment moving";
$intro          = get_field( 'intro' ) ?: 'Have a question or a shipment ready to go? Send us a message and our team will get back to you shortly.';
$form_shortcode = get_field( 'form_shortcode' ) ?: thub_site_setting( 'form_shortcode' );

$phone   = thub_site_setting( 'phone' );
$email   = thub_site_setting( 'email' );
$address = thub_site_setting( 'address' );
$hours   = thub_site_setting( 'hours' );
?>
<section class="bole-contact">
	<div class="bole-contact__details">
		<?php if ( $eyebrow ) : ?><p class="bole-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
		<?php if ( $heading ) : ?><h1 class="bole-hero__heading" style="font-size:40px"><?php echo esc_html( $heading ); ?></h1><?php endif; ?>
		<?php if ( $intro ) : ?><p class="bole-hero__subheading"><?php echo esc_html( $intro ); ?></p><?php endif; ?>

		<?php if ( $phone ) : ?>
			<div><p class="bole-contact__label">Phone</p><p class="bole-contact__value"><?php echo esc_html( $phone ); ?></p></div>
		<?php endif; ?>
		<?php if ( $email ) : ?>
			<div><p class="bole-contact__label">Email</p><p class="bole-contact__value"><?php echo esc_html( $email ); ?></p></div>
		<?php endif; ?>
		<?php if ( $address ) : ?>
			<div><p class="bole-contact__label">Office</p><p class="bole-contact__value"><?php echo esc_html( $address ); ?></p></div>
		<?php endif; ?>
		<?php if ( $hours ) : ?>
			<div><p class="bole-contact__label">Hours</p><p class="bole-contact__value"><?php echo esc_html( $hours ); ?></p></div>
		<?php endif; ?>
	</div>

	<?php if ( $form_shortcode ) : ?>
		<div class="bole-contact-form">
			<?php echo do_shortcode( $form_shortcode ); ?>
		</div>
	<?php else : ?>
		<form class="bole-contact-form" data-bole-placeholder-form>
			<div class="bole-contact-form__field">
				<label for="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-name">Name</label>
				<input type="text" id="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-name" name="name" autocomplete="name">
			</div>
			<div class="bole-contact-form__field">
				<label for="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-email">Email</label>
				<input type="email" id="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-email" name="email" autocomplete="email">
			</div>
			<div class="bole-contact-form__field">
				<label for="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-phone">Phone</label>
				<input type="tel" id="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-phone" name="phone" autocomplete="tel">
			</div>
			<div class="bole-contact-form__field">
				<label for="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-message">Message</label>
				<textarea id="<?php echo esc_attr( $block['id'] ?? 'tp' ); ?>-message" name="message" rows="4"></textarea>
			</div>
			<button type="submit" class="bole-btn bole-btn--primary" style="width:100%">Send message</button>
			<p style="margin:0;font-size:12px;color:var(--wp--preset--color--neutral-text-soft)">
				This form isn't connected yet. Paste a WPForms shortcode into Site Settings > Contact form to make it work.
			</p>
		</form>
	<?php endif; ?>
</section>
