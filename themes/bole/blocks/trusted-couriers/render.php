<?php
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here.
$heading  = get_field( 'heading' ) ?: 'Shipped through trusted global couriers';
$couriers = get_field( 'couriers' );
if ( ! is_array( $couriers ) || empty( $couriers ) ) {
	$couriers = [
		[ 'name' => 'DHL' ], [ 'name' => 'FedEx' ], [ 'name' => 'UPS' ],
		[ 'name' => 'Aramex' ], [ 'name' => 'DPD' ], [ 'name' => 'TNT' ],
	];
}
?>
<section class="bole-couriers">
	<?php if ( $heading ) : ?>
		<p class="bole-couriers__heading"><?php echo esc_html( $heading ); ?></p>
	<?php endif; ?>
	<div class="bole-couriers__grid">
		<?php foreach ( $couriers as $c ) : ?>
			<div class="bole-couriers__item"><?php echo esc_html( $c['name'] ?? '' ); ?></div>
		<?php endforeach; ?>
	</div>
</section>
