<?php
/**
 * FAQ as a grid of cards, each with a question icon. Answers are always
 * visible, which reads better than an accordion for a handful of items.
 */
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here.
$eyebrow = get_field( 'eyebrow' ) ?: 'FAQ';
$heading = get_field( 'heading' ) ?: 'Frequently asked questions';
$items   = get_field( 'items' );
if ( ! is_array( $items ) || empty( $items ) ) {
	$items = [
		[ 'question' => 'How long does shipping usually take?', 'answer' => 'Delivery times vary by destination and service level — your quote will show an estimated window before you book.' ],
		[ 'question' => 'Can you handle customs clearance for me?', 'answer' => 'Yes, customs clearance is included as one of our core services — see the Services page for details.' ],
		[ 'question' => 'How do I track my shipment?', 'answer' => 'Every shipment comes with a tracking ID you can use to follow its status in real time.' ],
	];
}
?>
<section class="bole-section bole-section--soft bole-faq">
	<div class="bole-section__inner">
		<div class="bole-section__header">
			<?php if ( $eyebrow ) : ?><p class="bole-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<?php if ( $heading ) : ?><h2 class="bole-section__heading"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		</div>
		<div class="bole-faq__grid">
			<?php foreach ( $items as $item ) :
				if ( empty( $item['question'] ) ) {
					continue;
				}
				?>
				<div class="bole-card bole-faq__item">
					<svg class="bole-card__icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
					<h3 class="bole-card__title"><?php echo esc_html( $item['question'] ); ?></h3>
					<p class="bole-card__body"><?php echo nl2br( esc_html( $item['answer'] ?? '' ) ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
