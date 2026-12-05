<?php
/** Setup instructions for Forma Studio. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function forma_welcome_menu() {
	add_theme_page(
		__( 'Benvenuto in Forma', 'forma-studio' ),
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
		<h1><?php esc_html_e( 'Benvenuto in Forma', 'forma-studio' ); ?></h1>
		<p><?php esc_html_e( 'Scegli come impostare la pagina iniziale del tuo sito.', 'forma-studio' ); ?></p>
		<ul class="ul-disc">
			<li><strong>Blog.</strong> <?php esc_html_e( 'In Impostazioni → Lettura, scegli «Gli ultimi articoli».', 'forma-studio' ); ?></li>
			<li><strong>Landing.</strong> <?php esc_html_e( 'Crea una pagina con il modello Landing, inserisci il pattern «Landing Forma completa» e seleziona la pagina in Impostazioni → Lettura.', 'forma-studio' ); ?></li>
			<li><strong>Shop.</strong> <?php esc_html_e( 'Se usi WooCommerce, puoi selezionare la pagina Negozio come homepage in Impostazioni → Lettura.', 'forma-studio' ); ?></li>
		</ul>
		<p>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>"><?php esc_html_e( 'Impostazioni di lettura', 'forma-studio' ); ?></a>
			<?php endif; ?>
			<a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Menu', 'forma-studio' ); ?></a>
			<a class="button" href="<?php echo esc_url( wp_customize_url() ); ?>"><?php esc_html_e( 'Personalizza', 'forma-studio' ); ?></a>
		</p>
	</div>
	<?php
}
