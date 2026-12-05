<?php
/** Setup instructions for Forma Studio. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function forma_welcome_menu() {
	add_theme_page(
		__( 'Welcome to Forma', 'forma-studio' ),
		__( 'Forma Studio', 'forma-studio' ),
		'edit_theme_options',
		'forma-studio',
		'forma_welcome_screen'
	);
}
add_action( 'admin_menu', 'forma_welcome_menu' );

function forma_welcome_mode() {
	if ( 'posts' === get_option( 'show_on_front' ) ) {
		return 'blog';
	}
	$front_page = (int) get_option( 'page_on_front' );
	if ( function_exists( 'wc_get_page_id' ) && $front_page === wc_get_page_id( 'shop' ) ) {
		return 'shop';
	}
	if ( $front_page && 'template-landing.php' === get_page_template_slug( $front_page ) ) {
		return 'landing';
	}
	return 'custom';
}

function forma_welcome_screen() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	?>
	<div class="wrap forma-setup">
		<h1><?php esc_html_e( 'Welcome to Forma', 'forma-studio' ); ?></h1>
		<p><?php esc_html_e( 'Choose how to set up your homepage.', 'forma-studio' ); ?></p>
		<ul class="ul-disc">
			<li><strong>Blog.</strong> <?php esc_html_e( 'In Settings → Reading, choose “Your latest posts”.', 'forma-studio' ); ?></li>
			<li><strong>Landing.</strong> <?php esc_html_e( 'Create a page with the Landing template, insert the “Complete Forma landing” pattern, and select the page in Settings → Reading.', 'forma-studio' ); ?></li>
			<li><strong>Shop.</strong> <?php esc_html_e( 'If you use WooCommerce, you can select the Shop page as your homepage in Settings → Reading.', 'forma-studio' ); ?></li>
		</ul>
		<p>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>"><?php esc_html_e( 'Reading settings', 'forma-studio' ); ?></a>
			<?php endif; ?>
			<a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Menus', 'forma-studio' ); ?></a>
			<a class="button" href="<?php echo esc_url( wp_customize_url() ); ?>"><?php esc_html_e( 'Customize', 'forma-studio' ); ?></a>
		</p>
	</div>
	<?php
}
