<?php
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here. This block used to
// return nothing at all when quote was empty; a block with no stored data
// (inserted via code, or freshly added with defaults never saved) would
// then silently vanish instead of showing a placeholder to edit.
$quote = get_field( 'quote' ) ?: 'They tracked our shipment every step of the way and cleared customs faster than any courier we had used before.';
$name  = get_field( 'customer_name' ) ?: 'Customer name';
$role  = get_field( 'role' ) ?: 'Role, Company';
$photo = get_field( 'photo' );
?>
<section class="bole-testimonial">
	<svg width="32" height="24" viewBox="0 0 32 24" fill="none" aria-hidden="true" style="margin:0 auto">
		<path d="M9.6 0C4.3 2.7 0 8 0 14.4 0 19.7 3.4 24 8.5 24c4 0 7.1-3.1 7.1-7 0-3.7-2.7-6.5-6.2-6.5-.6 0-1.1.1-1.3.2C8.6 7 10.8 3.6 14.6 1.4L9.6 0zm17.3 0C21.6 2.7 17.3 8 17.3 14.4c0 5.3 3.4 9.6 8.5 9.6 4 0 7.1-3.1 7.1-7 0-3.7-2.7-6.5-6.2-6.5-.6 0-1.1.1-1.3.2C25.9 7 28.1 3.6 31.9 1.4L26.9 0z" fill="var(--wp--preset--color--brand-accent)"/>
	</svg>
	<p class="bole-testimonial__quote">“<?php echo esc_html( $quote ); ?>”</p>
	<div class="bole-testimonial__byline">
		<?php if ( $photo ) : ?>
			<span class="bole-testimonial__avatar" style="background-image:url('<?php echo esc_url( $photo ); ?>')"></span>
		<?php endif; ?>
		<div style="text-align:left">
			<?php if ( $name ) : ?><div class="bole-testimonial__name"><?php echo esc_html( $name ); ?></div><?php endif; ?>
			<?php if ( $role ) : ?><div class="bole-testimonial__role"><?php echo esc_html( $role ); ?></div><?php endif; ?>
		</div>
	</div>
</section>
