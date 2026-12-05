<?php
/**
 * Hero block, with an optional interactive shipment map.
 * Map interactivity (click a point, see its status card) is handled by
 * assets/js/hero-map.js — plain JS, no build step, reading the data-*
 * attributes set on each button below.
 *
 * @var array $block
 */

// Each get_field() call falls back to literal defaults here, not just to
// the field's own ACF "default_value" setting: a block inserted via code
// with no stored data (as every page this theme auto-creates is) can't be
// relied on to resolve ACF's default_value on the front end, so the
// fallback below is what actually keeps the homepage from rendering blank.
$eyebrow     = get_field( 'eyebrow' ) ?: 'Logistics · Cargo · Customs';
$heading     = get_field( 'heading' ) ?: "Ship anywhere.\nWe handle the rest.";
$subheading  = get_field( 'subheading' ) ?: 'Fast, reliable shipping, tracked every step of the way.';
$cta1_label  = get_field( 'cta1_label' ) ?: 'Book a shipment';
$cta1_url    = get_field( 'cta1_url' ) ?: '#book';
$cta2_label  = get_field( 'cta2_label' ) ?: 'Track a package';
$cta2_url    = get_field( 'cta2_url' ) ?: '#track';
$show_map_raw = get_field( 'show_map' );
$show_map    = null === $show_map_raw ? true : (bool) $show_map_raw;
$origin_label    = get_field( 'origin_label' ) ?: 'Head Office';
$origin_position = get_field( 'origin_position' ) ?: 'center';
$origin_dot_size = (int) get_field( 'origin_dot_size' ) ?: 20;
$dest_dot_size   = (int) get_field( 'dest_dot_size' ) ?: 16;
$card_icon_size  = (int) get_field( 'card_icon_size' ) ?: 16;
$destinations    = get_field( 'destinations' );
$image           = get_field( 'image' );
$image_url       = is_array( $image ) ? ( $image['sizes']['2048x2048'] ?? $image['url'] ?? '' ) : (string) $image;
$image_alt       = is_array( $image ) ? ( $image['alt'] ?? '' ) : '';
if ( ! is_array( $destinations ) || empty( $destinations ) ) {
	$destinations = [
		[ 'label' => 'Accra, GH', 'shipment_id' => 'SH-4471', 'status' => 'in_transit', 'position' => 'nw' ],
		[ 'label' => 'Nairobi, KE', 'shipment_id' => 'SH-4502', 'status' => 'delivered', 'position' => 'ne' ],
		[ 'label' => 'London, UK', 'shipment_id' => 'SH-4498', 'status' => 'in_transit', 'position' => 'n' ],
		[ 'label' => 'Dubai, AE', 'shipment_id' => 'SH-4487', 'status' => 'delivered', 'position' => 'se' ],
	];
}

$block_id = 'bole-hero-' . ( $block['id'] ?? wp_unique_id() );

$origin_xy = thub_bole_compass_point( $origin_position );
?>
<section class="bole-hero" id="<?php echo esc_attr( $block_id ); ?>">
	<?php if ( $image_url ) : ?>
	<div class="bole-hero__media">
		<img class="bole-hero__image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="eager" fetchpriority="high">
	</div>
	<?php endif; ?>

	<?php if ( $show_map && ! $image_url ) : ?>
	<div class="bole-hero__media bole-hero__map-col">
		<div class="bole-hero__map-wrap" data-bole-hero-map>
			<svg class="bole-hero__map-svg" viewBox="0 0 480 480" aria-hidden="true">
				<circle cx="240" cy="240" r="200" fill="none" stroke="var(--wp--preset--color--neutral-border)" stroke-width="1.5"/>
				<ellipse cx="240" cy="240" rx="200" ry="70" fill="none" stroke="var(--wp--preset--color--neutral-border)" stroke-width="1.5"/>
				<ellipse cx="240" cy="240" rx="200" ry="140" fill="none" stroke="var(--wp--preset--color--neutral-border)" stroke-width="1.5"/>
				<ellipse cx="240" cy="240" rx="70" ry="200" fill="none" stroke="var(--wp--preset--color--neutral-border)" stroke-width="1.5"/>
				<ellipse cx="240" cy="240" rx="140" ry="200" fill="none" stroke="var(--wp--preset--color--neutral-border)" stroke-width="1.5"/>
				<line x1="40" y1="240" x2="440" y2="240" stroke="var(--wp--preset--color--neutral-border)" stroke-width="1.5"/>

				<?php foreach ( $destinations as $d ) :
					$dest_xy = thub_bole_compass_point( $d['position'] ?? 'ne' );
					$delivered = ( $d['status'] ?? 'in_transit' ) === 'delivered';
					$color = $delivered ? 'var(--wp--preset--color--brand-success)' : 'var(--wp--preset--color--brand-accent)';
					$dash  = $delivered ? 'none' : '4 6';
					$path  = thub_bole_route_path( $origin_xy, $dest_xy );
					?>
					<path d="<?php echo esc_attr( $path ); ?>" fill="none" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="<?php echo $delivered ? '2' : '3'; ?>" stroke-dasharray="<?php echo esc_attr( $dash ); ?>" stroke-linecap="round"/>
				<?php endforeach; ?>
			</svg>

			<button
				type="button"
				class="bole-map-point"
				style="position:absolute; left:<?php echo esc_attr( round( $origin_xy[0] / 480 * 100, 2 ) ); ?>%; top:<?php echo esc_attr( round( $origin_xy[1] / 480 * 100, 2 ) ); ?>%; transform:translate(-50%,-50%); width:<?php echo esc_attr( $origin_dot_size ); ?>px; height:<?php echo esc_attr( $origin_dot_size ); ?>px; border-radius:50%; background:var(--wp--preset--color--brand-primary); border:3px solid #fff; box-shadow:0 0 0 2px var(--wp--preset--color--brand-primary); padding:0"
				aria-label="<?php echo esc_attr( $origin_label . ', origin' ); ?>"
				data-is-origin="1"
				data-label="<?php echo esc_attr( $origin_label ); ?>"
			></button>

			<?php foreach ( $destinations as $i => $d ) :
				$dest_xy = thub_bole_compass_point( $d['position'] ?? 'ne' );
				$delivered = ( $d['status'] ?? 'in_transit' ) === 'delivered';
				$color = $delivered ? '#16A34A' : '#FD6500';
				$status_label = $delivered ? 'Delivered' : 'In transit';
				$ring_class = 'bole-beacon-ring d' . ( ( $i % 4 ) + 1 );
				?>
				<span style="position:absolute; left:<?php echo esc_attr( round( $dest_xy[0] / 480 * 100, 2 ) ); ?>%; top:<?php echo esc_attr( round( $dest_xy[1] / 480 * 100, 2 ) ); ?>%; transform:translate(-50%,-50%); width:28px; height:28px;">
					<svg viewBox="0 0 28 28" width="28" height="28" style="position:absolute; inset:0; overflow:visible" aria-hidden="true">
						<circle cx="14" cy="14" r="6" class="<?php echo esc_attr( $ring_class ); ?>" fill="none" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="1.5"/>
					</svg>
					<button
						type="button"
						class="bole-map-point"
						style="position:absolute; inset:0; margin:auto; width:<?php echo esc_attr( $dest_dot_size ); ?>px; height:<?php echo esc_attr( $dest_dot_size ); ?>px; border-radius:50%; background:<?php echo esc_attr( $color ); ?>; border:none; padding:0"
						aria-label="<?php echo esc_attr( 'Shipment ' . ( $d['shipment_id'] ?? '' ) . ' to ' . ( $d['label'] ?? '' ) . ', ' . $status_label ); ?>"
						data-is-origin="0"
						data-label="<?php echo esc_attr( $d['label'] ?? '' ); ?>"
						data-shipment="<?php echo esc_attr( $d['shipment_id'] ?? '' ); ?>"
						data-status="<?php echo esc_attr( $status_label ); ?>"
						data-color="<?php echo esc_attr( $color ); ?>"
					></button>
				</span>
			<?php endforeach; ?>

			<div class="bole-hero__card" data-bole-hero-card
				style="left:<?php echo esc_attr( round( $origin_xy[0] / 480 * 100, 2 ) ); ?>%; top:<?php echo esc_attr( round( $origin_xy[1] / 480 * 100, 2 ) ); ?>%;">
				<div class="bole-hero__card-origin">
					<svg width="<?php echo esc_attr( $card_icon_size ); ?>" height="<?php echo esc_attr( $card_icon_size ); ?>" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12l9-9 9 9"/><path d="M5 10v10a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1V10"/></svg>
					<div class="bole-hero__card-origin-label" data-bole-card-label><?php echo esc_html( $origin_label ); ?></div>
				</div>
				<div class="bole-hero__card-origin-caption">Origin</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<div class="bole-hero__intro">
		<div class="bole-hero__intro-main">
			<?php if ( $eyebrow ) : ?>
				<p class="bole-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<h1 class="bole-hero__heading"><?php echo nl2br( esc_html( $heading ) ); ?></h1>
		</div>
		<div class="bole-hero__intro-side">
			<?php if ( $subheading ) : ?>
				<p class="bole-hero__subheading"><?php echo esc_html( $subheading ); ?></p>
			<?php endif; ?>
			<div class="bole-hero__ctas">
				<?php if ( $cta1_label ) : ?>
					<a class="bole-btn bole-btn--primary" href="<?php echo esc_url( thub_bole_link( $cta1_url ) ); ?>"><?php echo esc_html( $cta1_label ); ?></a>
				<?php endif; ?>
				<?php if ( $cta2_label ) : ?>
					<a class="bole-btn bole-btn--outline" href="<?php echo esc_url( thub_bole_link( $cta2_url ) ); ?>"><?php echo esc_html( $cta2_label ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
