<?php
if(!defined('ABSPATH')){exit;}
function forma_quality_assets(){
 wp_enqueue_style('forma-quality',get_template_directory_uri().'/assets/quality.css',array('forma-design'),wp_get_theme()->get('Version'));
 wp_localize_script('forma','formaNavigation',array('submenu'=>__('Apri o chiudi il sottomenu','forma-studio')));
}
add_action('wp_enqueue_scripts','forma_quality_assets',50);
