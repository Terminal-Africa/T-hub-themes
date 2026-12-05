<?php
/**
 * @var array $block
 */
$link_label = get_field( 'link_label' ) ?: 'Get a quote today →';
$link_url   = get_field( 'link_url' ) ?: '#quote';
$text       = thub_site_setting( 'announcement_text', 'Shipping across Africa and beyond.' );
?>
<div class="bole-announcement">
	<span><?php echo esc_html( $text ); ?></span>
	<a href="<?php echo esc_url( thub_bole_link( $link_url ) ); ?>"><?php echo esc_html( $link_label ); ?></a>
</div>
