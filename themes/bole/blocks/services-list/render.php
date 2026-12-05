<?php
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here.
$eyebrow = get_field( 'eyebrow' ) ?: 'Our Services';
$heading = get_field( 'heading' ) ?: 'Everything it takes to move your goods, end to end';
$intro   = get_field( 'intro' ) ?: 'A closer look at each service we offer, from pickup to final delivery.';

$services = get_posts( [
	'post_type'      => 'service',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
] );
?>
<?php if ( $eyebrow || $heading || $intro ) : ?>
<div class="bole-page-intro bole-services-intro">
	<?php if ( $eyebrow ) : ?><p class="bole-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
	<?php if ( $heading ) : ?><h1 class="bole-page-intro__heading"><?php echo esc_html( $heading ); ?></h1><?php endif; ?>
	<?php if ( $intro ) : ?><p class="bole-page-intro__body"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
</div>
<?php endif; ?>

<?php if ( empty( $services ) ) : ?>
	<p style="max-width:1280px;margin:0 auto;padding:0 32px 64px;color:var(--wp--preset--color--neutral-text)">
		No services published yet — add some under <strong>Services &rsaquo; Add New</strong> in wp-admin and they'll appear here automatically.
	</p>
<?php endif; ?>

<?php foreach ( $services as $i => $post ) :
	setup_postdata( $post );
	$icon     = get_field( 'icon', $post->ID ) ?: 'package';
	$body     = get_field( 'body', $post->ID );
	$features = get_field( 'features', $post->ID ) ?: [];
	$bg  = $i % 2 === 0 ? 'var(--wp--preset--color--white)' : 'var(--wp--preset--color--brand-soft)';
	$dir = $i % 2 === 0 ? 'row' : 'row-reverse';
	?>
	<section id="<?php echo esc_attr( $post->post_name ); ?>" class="bole-service-block" style="background:<?php echo esc_attr( $bg ); ?>">
		<div class="bole-service-block__row" style="flex-direction:<?php echo esc_attr( $dir ); ?>">
			<div style="flex:1 1 420px;min-width:0">
				<div class="bole-card__icon bole-service-block__icon">
					<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr( thub_bole_service_icon_path( $icon ) ); ?>"/></svg>
				</div>
				<h2 class="bole-service-block__title"><?php echo esc_html( get_the_title( $post ) ); ?></h2>
				<?php if ( $body ) : ?><p class="bole-service-block__body"><?php echo esc_html( $body ); ?></p><?php endif; ?>
				<a class="bole-btn bole-btn--primary bole-service-block__link" href="<?php echo esc_url( thub_bole_link( '#quote' ) ); ?>">Get a quote</a>
			</div>
			<?php if ( ! empty( $features ) ) : ?>
			<div style="flex:1 1 380px;min-width:0">
				<div class="bole-service-block__features">
					<?php foreach ( $features as $f ) : ?>
						<div class="bole-service-block__feature">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--wp--preset--color--brand-success)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0;margin-top:2px"><path d="M20 6L9 17l-5-5"/></svg>
							<span><?php echo esc_html( $f['text'] ?? '' ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</section>
<?php endforeach; wp_reset_postdata(); ?>
