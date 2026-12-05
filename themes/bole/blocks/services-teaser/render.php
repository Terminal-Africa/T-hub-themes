<?php
/**
 * Compact services grid for the homepage — one small card per service
 * (icon, title, short body, "Learn more" link into the Services page).
 * Content comes straight from the Service CPT, the same source the full
 * Services page itself reads from, so nothing has to be entered twice.
 *
 * The Services page has its own block (services-list) for the full,
 * one-section-per-service layout — this is a separate, shorter block built
 * for the homepage teaser instead.
 */

$heading = get_field( 'heading' ) ?: 'Everything it takes to move your goods';
$intro   = get_field( 'intro' ) ?: 'From the first question to the final doorstep, one team handles your shipment.';

$services = get_posts( [
	'post_type'      => 'service',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
] );
?>
<section class="bole-services-teaser">
	<div class="bole-services-teaser__header">
		<?php if ( $heading ) : ?><h2 class="bole-services-teaser__heading"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		<?php if ( $intro ) : ?><p class="bole-services-teaser__intro"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
	</div>

	<?php if ( empty( $services ) ) : ?>
		<p style="color:var(--wp--preset--color--neutral-text)">
			No services published yet — add some under <strong>Services &rsaquo; Add New</strong> in wp-admin and they'll appear here automatically.
		</p>
	<?php else : ?>
	<div class="bole-services-teaser__grid">
		<?php foreach ( $services as $post ) :
			$icon = get_field( 'icon', $post->ID ) ?: 'package';
			$body = get_field( 'body', $post->ID );
			?>
			<div class="bole-services-teaser__card">
				<div class="bole-services-teaser__icon">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--wp--preset--color--brand-accent-text)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr( thub_bole_service_icon_path( $icon ) ); ?>"/></svg>
				</div>
				<h3 class="bole-services-teaser__title"><?php echo esc_html( get_the_title( $post ) ); ?></h3>
				<?php if ( $body ) : ?><p class="bole-services-teaser__body"><?php echo esc_html( $body ); ?></p><?php endif; ?>
				<a class="bole-services-teaser__link" href="<?php echo esc_url( home_url( '/services/#' . $post->post_name ) ); ?>">Learn more →</a>
			</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</section>
