<?php
/**
 * Accordion built on native <details>/<summary> — expand/collapse, focus
 * and screen-reader behaviour all come from the browser for free, no JS.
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
<section class="bole-faq">
	<div class="bole-faq__inner">
		<div class="bole-faq__intro">
			<?php if ( $eyebrow ) : ?><p class="bole-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<?php if ( $heading ) : ?><h2 class="bole-faq__heading"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		</div>
		<div class="bole-faq__list">
			<?php foreach ( $items as $item ) :
				if ( empty( $item['question'] ) ) {
					continue;
				}
				?>
				<details class="bole-faq__item">
					<summary class="bole-faq__question">
						<span><?php echo esc_html( $item['question'] ); ?></span>
						<svg class="bole-faq__chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
					</summary>
					<div class="bole-faq__answer"><?php echo nl2br( esc_html( $item['answer'] ?? '' ) ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
