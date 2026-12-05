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
	<div class="bole-footer__grid">
		<div>
			<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
				<strong style="font-size:18px"><?php bloginfo( 'name' ); ?></strong>
			<?php endif; ?>
			<?php if ( $tagline ) : ?><p class="bole-footer__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
			<?php if ( ! empty( $socials ) ) : ?>
				<div style="display:flex;gap:12px;margin-top:16px">
					<?php foreach ( $socials as $s ) : ?>
						<a href="<?php echo esc_url( $s['url'] ?? '#' ); ?>" style="font-size:13px;font-weight:600"><?php echo esc_html( $s['label'] ?? '' ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $services ) ) : ?>
		<div>
			<p class="bole-footer__col-title">Services</p>
			<div class="bole-footer__links">
				<?php foreach ( $services as $post ) : ?>
					<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>

		<?php if ( ! empty( $company_links ) ) : ?>
		<div>
			<p class="bole-footer__col-title">Company</p>
			<div class="bole-footer__links">
				<?php foreach ( $company_links as $link ) : ?>
					<a href="<?php echo esc_url( thub_bole_link( $link['url'] ?? '#' ) ); ?>"><?php echo esc_html( $link['label'] ?? '' ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>

		<?php if ( $phone || $email || $address ) : ?>
		<div>
			<p class="bole-footer__col-title">Get in touch</p>
			<div class="bole-footer__reach">
				<?php if ( $phone ) : ?><span><?php echo esc_html( $phone ); ?></span><?php endif; ?>
				<?php if ( $email ) : ?><span><?php echo esc_html( $email ); ?></span><?php endif; ?>
				<?php if ( $address ) : ?><span><?php echo esc_html( $address ); ?></span><?php endif; ?>
			</div>
		</div>
		<?php endif; ?>
	</div>

	<div class="bole-footer__bottom">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</span>
		<span>Powered by Terminal Africa</span>
	</div>
</footer>
