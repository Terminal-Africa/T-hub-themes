<?php
if(!defined('ABSPATH')){exit;}
function forma_shop_heading(){if(!is_shop()){woocommerce_product_taxonomy_archive_header();return;} ?><div class="sectionhead forma-collection-heading"><div><h2 class="forma-collection-title"><?php echo esc_html(get_theme_mod('forma_shop_collection_title',__('Essentials to live with.','forma-studio'))); ?></h2></div><p><?php echo esc_html(get_theme_mod('forma_shop_collection_text',__('A collection designed to give your wardrobe character. Small gestures, thoughtful details.','forma-studio'))); ?></p></div><?php }
function forma_shop_card_start(){echo '<div class="forma-product-photo">';}
function forma_shop_photo_end(){global $product;woocommerce_template_loop_product_link_close();echo '<span class="forma-product-label">'.esc_html__('The collection','forma-studio').'</span>';woocommerce_template_loop_add_to_cart(array('class'=>'forma-product-plus button product_type_'.$product->get_type().($product->supports('ajax_add_to_cart')&&$product->is_purchasable()&&$product->is_in_stock()?' add_to_cart_button ajax_add_to_cart':'')));echo '</div><div class="forma-product-meta"><span>';$terms=get_the_terms($product->get_id(),'product_cat');$names=array();if($terms&&!is_wp_error($terms)){foreach($terms as $t){if($t->parent){$names[]=$t->name;}}if(!$names){$names[]=$terms[0]->name;}}echo esc_html(implode(' · ',$names));echo '</span><span class="price">'.wp_kses_post($product->get_price_html()).'</span></div>';}
function forma_shop_product_title(){echo '<h2 class="woocommerce-loop-product__title"><a href="'.esc_url(get_permalink()).'">'.esc_html(get_the_title()).'</a></h2>';}
function forma_shop_read_product(){echo '<a class="forma-product-read" href="'.esc_url(get_permalink()).'">'.esc_html__('Discover the product','forma-studio').' <span aria-hidden="true">↗</span></a>';}
function forma_shop_plus_text($html,$product,$args){if(isset($args['class'])&&strpos($args['class'],'forma-product-plus')!==false){$html=preg_replace('/>([^<]*)<\/a>/', '><span aria-hidden="true">+</span><span class="screen-reader-text">'.esc_html($product->add_to_cart_text()).'</span></a>', $html,1);}return $html;}
function forma_shop_hooks(){if(!class_exists('WooCommerce')){return;}remove_action('woocommerce_shop_loop_header','woocommerce_product_taxonomy_archive_header',10);add_action('woocommerce_shop_loop_header','forma_shop_heading',10);add_action('woocommerce_before_shop_loop_item','forma_shop_card_start',5);add_action('woocommerce_before_shop_loop_item_title','forma_shop_photo_end',20);remove_action('woocommerce_shop_loop_item_title','woocommerce_template_loop_product_title',10);add_action('woocommerce_shop_loop_item_title','forma_shop_product_title',10);remove_action('woocommerce_after_shop_loop_item_title','woocommerce_template_loop_price',10);remove_action('woocommerce_after_shop_loop_item','woocommerce_template_loop_product_link_close',5);remove_action('woocommerce_after_shop_loop_item','woocommerce_template_loop_add_to_cart',10);add_action('woocommerce_after_shop_loop_item','forma_shop_read_product',20);add_filter('woocommerce_loop_add_to_cart_link','forma_shop_plus_text',10,3);}
add_action('after_setup_theme','forma_shop_hooks',20);add_filter('loop_shop_columns',function(){return 3;});
function forma_shop_customizer( $c ) {
 if ( ! class_exists( 'WooCommerce' ) ) { return; }
 $c->add_section( 'forma_shop', array( 'title' => __( 'Forma: shop', 'forma-studio' ), 'priority' => 31 ) );
 $fields = array(
  'forma_shop_title' => array( __( 'Cover title', 'forma-studio' ), __( 'Surround yourself with what', 'forma-studio' ) ),
  'forma_shop_emphasis' => array( __( 'Italic word', 'forma-studio' ), __( 'feels like you.', 'forma-studio' ) ),
  'forma_shop_text' => array( __( 'Cover text', 'forma-studio' ), __( 'A selection of clothing and accessories with essential character. Honest lines, thoughtful details and the pleasure of choosing well.', 'forma-studio' ) ),
  'forma_shop_kicker' => array( __( 'Eyebrow text', 'forma-studio' ), __( 'Everyday objects. Timeless beauty.', 'forma-studio' ) ),
  'forma_shop_collection_title' => array( __( 'Collection title', 'forma-studio' ), __( 'Essentials to live with.', 'forma-studio' ) ),
 );
 foreach ( $fields as $key => $value ) {
  $is_description = 'forma_shop_text' === $key;
  $c->add_setting( $key, array( 'default' => $value[1], 'sanitize_callback' => $is_description ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
  $c->add_control( $key, array( 'section' => 'forma_shop', 'label' => $value[0], 'type' => $is_description ? 'textarea' : 'text' ) );
 }
 $c->add_setting( 'forma_shop_hero_image', array( 'sanitize_callback' => 'absint' ) );
 $c->add_control( new WP_Customize_Media_Control( $c, 'forma_shop_hero_image', array( 'section' => 'forma_shop', 'label' => __( 'Shop cover image', 'forma-studio' ), 'mime_type' => 'image' ) ) );
}
add_action('customize_register','forma_shop_customizer');
