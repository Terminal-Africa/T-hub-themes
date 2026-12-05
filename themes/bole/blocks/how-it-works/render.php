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
$image     = get_field( 'image' );
$image_url = is_array( $image ) ? ( $image['sizes']['large'] ?? $image['url'] ?? '' ) : (string) $image;
$image_alt = is_array( $image ) ? ( $image['alt'] ?? '' ) : '';
?>
<section class="bole-section bole-how">
	<div class="bole-section__inner">
		<div class="bole-section__header">
			<?php if ( $eyebrow ) : ?><p class="bole-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<?php if ( $heading ) : ?><h2 class="bole-section__heading"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		</div>
		<div class="bole-how__body<?php echo $image_url ? ' bole-how__body--split' : ''; ?>">
			<?php if ( $image_url ) : ?>
				<img class="bole-how__image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy">
			<?php endif; ?>
			<ol class="bole-how__steps">
				<?php foreach ( $steps as $i => $step ) : ?>
					<li class="bole-card bole-step">
						<span class="bole-step__number" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div>
							<h3 class="bole-card__title"><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
							<p class="bole-card__body"><?php echo esc_html( $step['body'] ?? '' ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
