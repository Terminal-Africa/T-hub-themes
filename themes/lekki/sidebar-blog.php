<?php if(!defined('ABSPATH')){exit;} ?>
<aside class="forma-blog-sidebar" aria-label="<?php esc_attr_e('Sidebar del blog','forma-studio'); ?>">
<?php if(is_active_sidebar('blog-sidebar')){dynamic_sidebar('blog-sidebar');}else{ ?>
<section class="widget"><h2 class="widget-title"><?php esc_html_e('Cerca una storia','forma-studio'); ?></h2><?php get_search_form(); ?></section>
<section class="widget"><h2 class="widget-title"><?php esc_html_e('Esplora le categorie','forma-studio'); ?></h2><ul><?php wp_list_categories(array('title_li'=>'','show_count'=>true,'hide_empty'=>true)); ?></ul></section>
<section class="widget"><h2 class="widget-title"><?php esc_html_e('Dal journal','forma-studio'); ?></h2><ul><?php $recent=wp_get_recent_posts(array('numberposts'=>4,'post_type'=>'post','post_status'=>'publish','has_password'=>false));foreach($recent as $item){ ?><li><a href="<?php echo esc_url(get_permalink($item['ID'])); ?>"><?php echo esc_html($item['post_title']); ?></a></li><?php } ?></ul></section>
<?php } ?>
</aside>
