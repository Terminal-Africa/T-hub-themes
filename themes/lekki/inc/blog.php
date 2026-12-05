<?php
/** Blog and article presentation. */
if(!defined('ABSPATH')){exit;}
function forma_blog_fields(){return array(
 'forma_blog_layout'=>array(__('Presentazione articoli','forma-studio'),'select','grid',array('grid'=>__('Griglia','forma-studio'),'list'=>__('Elenco','forma-studio'))),
 'forma_blog_columns'=>array(__('Colonne della griglia su desktop','forma-studio'),'select','3',array('2'=>__('Due colonne','forma-studio'),'3'=>__('Tre colonne','forma-studio'))),
 'forma_blog_sidebar'=>array(__('Sidebar del blog e degli archivi','forma-studio'),'select','off',array('off'=>__('Nessuna','forma-studio'),'right'=>__('A destra','forma-studio'),'left'=>__('A sinistra','forma-studio'))),
 'forma_article_layout'=>array(__('Modello articolo','forma-studio'),'select','editorial',array('editorial'=>__('Editoriale, copertina ampia','forma-studio'),'compact'=>__('Compatto, contenuto centrato','forma-studio'))),
 'forma_article_sidebar'=>array(__('Sidebar negli articoli','forma-studio'),'select','off',array('off'=>__('Nessuna','forma-studio'),'right'=>__('A destra','forma-studio'),'left'=>__('A sinistra','forma-studio'))),
 'forma_article_author'=>array(__('Mostra il riquadro autore','forma-studio'),'checkbox',false),
 'forma_article_related'=>array(__('Mostra gli articoli correlati','forma-studio'),'checkbox',true),
 'forma_article_related_count'=>array(__('Numero massimo di articoli correlati','forma-studio'),'select','3',array('2'=>__('Due','forma-studio'),'3'=>__('Tre','forma-studio'),'4'=>__('Quattro','forma-studio'))),
 );}
function forma_blog_sanitize_choice($value,$setting){$def=forma_blog_fields()[$setting->id]??null;return $def&&is_scalar($value)&&isset($def[3][(string)$value])?(string)$value:($def[2]??'');}
function forma_blog_option($id){$def=forma_blog_fields()[$id];$value=get_theme_mod($id,$def[2]);if($def[1]==='checkbox'){return rest_sanitize_boolean($value);}return is_scalar($value)&&isset($def[3][(string)$value])?(string)$value:$def[2];}
function forma_blog_customize($c){$c->add_section('forma_blog',array('title'=>__('Forma: blog e articoli','forma-studio'),'priority'=>32,'description'=>__('La sidebar si gestisce in Aspetto → Widget → Sidebar blog. I correlati mostrano soltanto articoli pubblicati nelle stesse categorie.','forma-studio')));foreach(forma_blog_fields() as $id=>$def){$c->add_setting($id,array('default'=>$def[2],'sanitize_callback'=>$def[1]==='checkbox'?'rest_sanitize_boolean':'forma_blog_sanitize_choice'));$args=array('section'=>'forma_blog','label'=>$def[0],'type'=>$def[1]);if($def[1]==='select'){$args['choices']=$def[3];}$c->add_control($id,$args);}}
add_action('customize_register','forma_blog_customize');
function forma_blog_widgets(){register_sidebar(array('name'=>__('Sidebar blog','forma-studio'),'id'=>'blog-sidebar','description'=>__('Widget per blog, archivi e articoli. Attiva la sidebar in Personalizza → Forma: blog e articoli.','forma-studio'),'before_widget'=>'<section id="%1$s" class="widget %2$s">','after_widget'=>'</section>','before_title'=>'<h2 class="widget-title">','after_title'=>'</h2>'));}
add_action('widgets_init','forma_blog_widgets');
function forma_blog_assets(){if(is_home()||is_search()||is_singular('post')||(is_archive()&&(!function_exists('is_woocommerce')||!is_woocommerce()))){wp_enqueue_style('forma-blog',get_template_directory_uri().'/assets/blog.css',array('forma'),wp_get_theme()->get('Version'));}}
add_action('wp_enqueue_scripts','forma_blog_assets',30);
function forma_blog_shell_start($sidebar='off'){if(!in_array($sidebar,array('off','left','right'),true)){$sidebar='off';}echo '<div class="forma-blog-shell'.($sidebar!=='off'?' forma-blog-with-sidebar forma-sidebar-'.$sidebar:'').'"><div class="forma-blog-main">';}
function forma_blog_shell_end($sidebar='off'){echo '</div>';if(in_array($sidebar,array('left','right'),true)){get_sidebar('blog');}echo '</div>';}
function forma_blog_listing(){
 $sidebar=forma_blog_option('forma_blog_sidebar');forma_blog_shell_start($sidebar);
 if(have_posts()){echo '<div class="grid forma-post-grid forma-post-grid--'.esc_attr(forma_blog_option('forma_blog_layout')).' forma-columns-'.esc_attr(forma_blog_option('forma_blog_columns')).'">';while(have_posts()){the_post();forma_card();}echo '</div>';the_posts_pagination();}else{get_template_part('template-parts/none');}
 forma_blog_shell_end($sidebar);
}
function forma_related_query_args($post_id){return array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>(int)forma_blog_option('forma_article_related_count'),'post__not_in'=>array(absint($post_id)),'category__in'=>wp_get_post_categories($post_id),'ignore_sticky_posts'=>true,'no_found_rows'=>true,'has_password'=>false,'orderby'=>'date','order'=>'DESC');}
function forma_related_articles($post_id){
 if(!forma_blog_option('forma_article_related')){return;}$args=forma_related_query_args($post_id);if(!$args['category__in']){return;}$related=new WP_Query($args);if(!$related->have_posts()){return;}
 echo '<section class="forma-related-articles" aria-labelledby="forma-related-title"><div class="eyebrow">'.esc_html__('Continua a esplorare','forma-studio').'</div><h2 id="forma-related-title">'.esc_html__('Altre storie, nuove prospettive.','forma-studio').'</h2><div class="grid forma-related-grid">';while($related->have_posts()){$related->the_post();forma_card();}echo '</div></section>';wp_reset_postdata();
}
function forma_article_author_box(){
 if(!forma_blog_option('forma_article_author')||post_password_required()){return;}$author=(int)get_the_author_meta('ID');$name=get_the_author_meta('display_name',$author);$description=get_the_author_meta('description',$author);?>
 <section class="forma-author-box" aria-label="<?php esc_attr_e('Informazioni sull’autore','forma-studio'); ?>"><?php echo get_avatar($author,72,'',sprintf(__('Avatar di %s','forma-studio'),$name)); ?><div><div class="eyebrow"><?php esc_html_e('L’autore','forma-studio'); ?></div><h2><?php echo esc_html($name); ?></h2><?php if($description){ ?><p><?php echo esc_html($description); ?></p><?php } ?><a class="textlink" href="<?php echo esc_url(get_author_posts_url($author)); ?>"><?php esc_html_e('Tutti gli articoli','forma-studio'); ?> ↗</a></div></section><?php
}
