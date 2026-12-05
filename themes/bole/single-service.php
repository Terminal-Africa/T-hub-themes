<?php
/**
 * Classic PHP template for a single Service post's own URL. Block templates
 * (templates/*.html) can't run PHP/ACF loops, so this stays a plain PHP
 * file. get_header()/get_footer() only pick up this theme's real header and
 * footer (parts/header.html, parts/footer.html) because header.php and
 * footer.php exist at the theme root and explicitly render them via
 * block_template_part() — without those two files, get_header()/get_footer()
 * find no PHP header/footer in this theme and silently fall back to
 * WordPress core's old unstyled compatibility markup instead.
 *
 * The homepage and the Services page show every service inline via the
 * Services List block; this page exists for direct links and search
 * results, in the same "one full section" visual style.
 */

get_header();

while ( have_posts() ) :
	the_post();
	$icon     = get_field( 'icon' ) ?: 'package';
	$body     = get_field( 'body' );
	$features = get_field( 'features' ) ?: [];
	?>
	<section class="bole-service-block">
		<div class="bole-service-block__row" style="flex-direction:row">
			<div style="flex:1 1 420px;min-width:0">
				<div class="bole-service-block__icon">
					<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--wp--preset--color--brand-accent-text)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr( thub_bole_service_icon_path( $icon ) ); ?>"/></svg>
				</div>
				<h1 class="bole-service-block__title"><?php the_title(); ?></h1>
				<?php if ( $body ) : ?><p class="bole-service-block__body"><?php echo esc_html( $body ); ?></p><?php endif; ?>
				<a class="bole-service-block__link" href="<?php echo esc_url( thub_bole_link( '#quote' ) ); ?>">Get a quote →</a>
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
	<?php
endwhile;

get_footer();
