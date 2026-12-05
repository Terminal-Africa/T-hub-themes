<?php
/** Theme setup and integrations. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function forma_setup() {
 load_theme_textdomain( 'forma-studio', get_template_directory() . '/languages' );
 add_theme_support( 'title-tag' ); add_theme_support( 'automatic-feed-links' ); add_theme_support( 'post-thumbnails' );
 add_theme_support( 'custom-logo', array( 'height'=>90, 'width'=>260, 'flex-height'=>true, 'flex-width'=>true ) );
 add_theme_support( 'html5', array('search-form','comment-form','comment-list','gallery','caption','style','script') );
 add_theme_support( 'align-wide' ); add_theme_support( 'responsive-embeds' ); add_theme_support( 'editor-styles' ); add_editor_style( 'editor-style.css' );
 add_theme_support( 'woocommerce', array('product_grid'=>array('default_columns'=>3,'min_columns'=>1,'max_columns'=>4)) );
 foreach (array('zoom','lightbox','slider') as $feature) { add_theme_support('wc-product-gallery-'.$feature); }
 register_nav_menus( array('primary'=>__('Main menu','forma-studio'),'footer'=>__('Footer menu','forma-studio')) );
 $GLOBALS['content_width'] = 800;
}
add_action('after_setup_theme','forma_setup');
function forma_assets() {
 $theme=wp_get_theme(get_template()); wp_enqueue_style('forma',get_template_directory_uri().'/style.css',array(),$theme->get('Version'));
 if(is_child_theme()){wp_enqueue_style('forma-child',get_stylesheet_uri(),array('forma'),wp_get_theme()->get('Version'));}
 if ( ! function_exists('is_amp_endpoint') || ! is_amp_endpoint() ) { wp_enqueue_script('forma',get_template_directory_uri().'/assets/theme.js',array(),$theme->get('Version'),true); }
 if (is_singular() && comments_open() && get_option('thread_comments')) { wp_enqueue_script('comment-reply'); }
 $ink=sanitize_hex_color(get_theme_mod('forma_ink','#362206')); $paper=sanitize_hex_color(get_theme_mod('forma_paper','#f6f5f0'));
 if ($ink && $paper) { wp_add_inline_style('forma',':root{--ink:'.$ink.';--paper:'.$paper.';}'); }
}
add_action('wp_enqueue_scripts','forma_assets');
function forma_widgets() {
 register_sidebar(array('name'=>__('Footer','forma-studio'),'id'=>'footer','before_widget'=>'<section id="%1$s" class="widget %2$s">','after_widget'=>'</section>','before_title'=>'<h2 class="widget-title">','after_title'=>'</h2>'));
}
add_action('widgets_init','forma_widgets');
function forma_fallback_menu() { echo '<ul class="forma-menu"><li><a href="'.esc_url(home_url('/')).'">'.esc_html__('Home','forma-studio').'</a></li><li class="menu-item-has-children"><a href="#forma-projects">'.esc_html__('Explore','forma-studio').'</a><ul class="sub-menu">'; echo str_replace('class="children"','class="sub-menu"',wp_list_pages(array('title_li'=>'','depth'=>0,'echo'=>false))); echo '</ul></li><li><a href="'.esc_url(home_url('/#forma-approach')).'">'.esc_html__('Our approach','forma-studio').'</a></li><li><a href="'.esc_url(home_url('/#forma-journal')).'">'.esc_html__('Journal','forma-studio').'</a></li></ul>'; }
function forma_customizer($wp_customize) {
 $wp_customize->add_section('forma_home',array('title'=>__('Lekki: home cover (blog layout)','forma-studio'),'priority'=>30));
 $fields=array('forma_hero_title'=>array(__('Cover title','forma-studio'),__('Ideas take a new shape.','forma-studio'),'text','sanitize_text_field'),'forma_hero_text'=>array(__('Cover text','forma-studio'),__('Stories, ideas and fresh perspectives. A place for what matters.','forma-studio'),'textarea','sanitize_textarea_field'),'forma_hero_button'=>array(__('Button text','forma-studio'),__('Explore the journal','forma-studio'),'text','sanitize_text_field'),'forma_hero_url'=>array(__('Button link (optional)','forma-studio'),'','url','esc_url_raw'));
 foreach($fields as $key=>$field) { $wp_customize->add_setting($key,array('default'=>$field[1],'sanitize_callback'=>$field[3])); $wp_customize->add_control($key,array('section'=>'forma_home','label'=>$field[0],'type'=>$field[2])); }
 $wp_customize->add_setting('forma_hero_image',array('sanitize_callback'=>'absint'));
 $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize,'forma_hero_image',array('section'=>'forma_home','label'=>__('Cover image','forma-studio'),'mime_type'=>'image')));
 foreach(array('forma_ink'=>array(__('Text color','forma-studio'),'#362206'),'forma_paper'=>array(__('Background color','forma-studio'),'#f6f5f0')) as $key=>$value) { $wp_customize->add_setting($key,array('default'=>$value[1],'sanitize_callback'=>'sanitize_hex_color')); $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,$key,array('section'=>'forma_home','label'=>$value[0]))); }
}
add_action('customize_register','forma_customizer');
function forma_card() { get_template_part('template-parts/card'); }
function forma_wc_start(){echo '<main id="main-content" tabindex="-1">';if(is_shop()&&!is_paged()&&!is_search()&&!is_filtered()){get_template_part('template-parts/shop-hero');}echo '<div id="forma-collection" class="wrap forma-content">';}
function forma_wc_end(){echo '</div></main>';}
function forma_wc_integration(){
 remove_action('woocommerce_before_main_content','woocommerce_output_content_wrapper',10); remove_action('woocommerce_after_main_content','woocommerce_output_content_wrapper_end',10);
 add_action('woocommerce_before_main_content','forma_wc_start',10); add_action('woocommerce_after_main_content','forma_wc_end',10); remove_action('woocommerce_sidebar','woocommerce_get_sidebar',10);
}
add_action('after_setup_theme','forma_wc_integration');

function forma_studio_fields( $c ) {
 $fields = array(
  'forma_brand' => array( __( 'Text brand', 'forma-studio' ), '' ),
  'forma_kicker' => array( __( 'Cover eyebrow text', 'forma-studio' ), __( 'Thoughtful design. Clear visions.', 'forma-studio' ) ),
  'forma_cta_title' => array( __( 'Closing call to action title', 'forma-studio' ), __( 'Good things start with a conversation.', 'forma-studio' ) ),
  'forma_contact_url' => array( __( 'Contact URL', 'forma-studio' ), '' ),
  'forma_approach_title' => array( __( 'Approach title', 'forma-studio' ), __( 'Beauty works when it has a story to tell.', 'forma-studio' ) ),
 );
 foreach ( $fields as $key => $value ) {
  $is_url = 'forma_contact_url' === $key;
  $c->add_setting( $key, array( 'default' => $value[1], 'sanitize_callback' => $is_url ? 'esc_url_raw' : 'sanitize_text_field' ) );
  $c->add_control( $key, array( 'section' => 'forma_home', 'label' => $value[0], 'type' => $is_url ? 'url' : 'text' ) );
 }
}
add_action( 'customize_register', 'forma_studio_fields' );

require_once get_template_directory().'/inc/shop.php';

function forma_landing_pattern(){register_block_pattern('forma/landing-completa',array('title'=>__('Complete Forma landing page','forma-studio'),'description'=>__('Cover, introduction, services, approach and contact details. All sections are editable.','forma-studio'),'categories'=>array('featured'),'content'=>forma_landing_pattern_content()));}
add_action('init','forma_landing_pattern');

require_once get_template_directory().'/inc/welcome.php';

function forma_commerce_page_assets(){if(function_exists('is_woocommerce') && (is_product() || is_cart() || is_checkout() || is_account_page())){wp_enqueue_style('forma-commerce',get_template_directory_uri().'/assets/commerce.css',array('forma'),wp_get_theme()->get('Version'));}}
add_action('wp_enqueue_scripts','forma_commerce_page_assets',20);

require_once get_template_directory().'/inc/design.php';

require_once get_template_directory().'/inc/blog.php';

require_once get_template_directory().'/inc/quality.php';

function forma_landing_pattern_content(){
 $file='landing-content-en.html';
 return file_get_contents(get_template_directory().'/patterns/'.$file);
}
require_once get_template_directory().'/inc/thub.php';
