<?php
// Same reasoning as every other block here: get_field()'s own default_value
// doesn't resolve for a block inserted via code with no stored data, so the
// literal fallback below — not just the field's default_value — is what
// keeps this section from silently rendering blank.
$eyebrow = get_field( 'eyebrow' ) ?: 'How It Works';
$heading = get_field( 'heading' ) ?: 'Four steps from booking to doorstep';
$steps   = get_field( 'steps' );
if ( ! is_array( $steps ) || empty( $steps ) ) {
	$steps = [
		[ 'title' => 'Book your shipment', 'body' => "Tell us what you're sending, where it's headed, and get an instant quote." ],
		[ 'title' => 'We collect it', 'body' => 'A rider or courier partner picks up from your door or warehouse — no drop-off needed.' ],
		[ 'title' => 'Customs & transit', 'body' => "We handle paperwork, duties and clearance so nothing gets stuck along the way." ],
		[ 'title' => 'Delivered', 'body' => "Track every leg of the journey until it lands in your customer's hands." ],
	];
}
?>
<section class="bole-how">
	<div class="bole-how__inner">
		<?php if ( $eyebrow ) : ?><p class="bole-how__eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
		<?php if ( $heading ) : ?><h2 class="bole-how__heading"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		<div class="bole-how__wrap">
			<div class="bole-steps-connector"></div>
			<div class="bole-steps">
				<?php foreach ( $steps as $i => $step ) : ?>
					<div class="bole-step">
						<div class="bole-step__circle"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></div>
						<h3 class="bole-step__title"><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
						<p class="bole-step__body"><?php echo esc_html( $step['body'] ?? '' ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
