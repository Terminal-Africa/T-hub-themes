<?php
// Falls back to literal defaults, not just the field's ACF "default_value" —
// see blocks/hero/render.php for why that matters here.
$tagline       = get_field( 'tagline' ) ?: 'Local and international logistics.';
$company_links = get_field( 'company_links' );
if ( ! is_array( $company_links ) || empty( $company_links ) ) {
	$company_links = [
		[ 'label' => 'About us', 'url' => '/about/' ],
		[ 'label' => 'Track shipment', 'url' => '#track' ],
		[ 'label' => 'Get a quote', 'url' => '#quote' ],
		[ 'label' => 'Terms of use', 'url' => '/terms-of-use/' ],
		[ 'label' => 'Privacy policy', 'url' => '/privacy-policy/' ],
	];
}

$services = get_posts( [
	'post_type'      => 'service',
	'posts_per_page' => 6,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
] );

$phone   = thub_site_setting( 'phone' );
$email   = thub_site_setting( 'email' );
$address = thub_site_setting( 'address' );
$socials = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : null;
?>
<footer class="bole-footer">
	<div class="bole-footer__inner">
		<div class="bole-footer__brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php endif; ?>
			<span class="bole-footer__name"><?php bloginfo( 'name' ); ?></span>
			<?php if ( $tagline ) : ?><p class="bole-footer__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
		</div>

		<div class="bole-footer__grid">
			<?php if ( ! empty( $services ) ) : ?>
			<div>
				<p class="bole-footer__col-title"><?php esc_html_e( 'Services', 'bole' ); ?></p>
				<div class="bole-footer__links">
					<?php foreach ( $services as $post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>

			<?php if ( ! empty( $company_links ) ) : ?>
			<div>
				<p class="bole-footer__col-title"><?php esc_html_e( 'Company', 'bole' ); ?></p>
				<div class="bole-footer__links">
					<?php foreach ( $company_links as $link ) : ?>
						<a href="<?php echo esc_url( thub_bole_link( $link['url'] ?? '#' ) ); ?>"><?php echo esc_html( $link['label'] ?? '' ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>

			<?php if ( $phone || $email || $address ) : ?>
			<div>
				<p class="bole-footer__col-title"><?php esc_html_e( 'Get in touch', 'bole' ); ?></p>
				<div class="bole-footer__links">
					<?php if ( $phone ) : ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
					<?php if ( $email ) : ?><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a><?php endif; ?>
					<?php if ( $address ) : ?><span><?php echo esc_html( $address ); ?></span><?php endif; ?>
				</div>
			</div>
			<?php endif; ?>
		</div>

		<div class="bole-footer__bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'bole' ); ?> <?php esc_html_e( 'Powered by Terminal Africa', 'bole' ); ?></span>
			<?php if ( ! empty( $socials ) ) : ?>
				<div class="bole-footer__socials">
					<?php foreach ( $socials as $s ) : ?>
						<a href="<?php echo esc_url( $s['url'] ?? '#' ); ?>"><?php echo esc_html( $s['label'] ?? '' ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</footer>
