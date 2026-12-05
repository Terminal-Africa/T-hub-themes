<?php
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here.
$stats = get_field( 'stats' );
if ( ! is_array( $stats ) || empty( $stats ) ) {
	$stats = [
		[ 'value' => '50+', 'label' => 'Countries we ship to', 'accent' => 0 ],
		[ 'value' => '10k', 'label' => 'Packages delivered', 'accent' => 0 ],
		[ 'value' => '99%', 'label' => 'Delivered on time', 'accent' => 0 ],
		[ 'value' => '2020', 'label' => 'Moving packages since', 'accent' => 1 ],
	];
}
?>
<section class="bole-section bole-stats">
	<div class="bole-stats__grid">
		<?php foreach ( $stats as $s ) : ?>
			<div class="bole-stats__item">
				<div class="bole-stats__value<?php echo ! empty( $s['accent'] ) ? ' bole-stats__value--accent' : ''; ?>"><?php echo esc_html( $s['value'] ?? '' ); ?></div>
				<p class="bole-stats__label"><?php echo esc_html( $s['label'] ?? '' ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
