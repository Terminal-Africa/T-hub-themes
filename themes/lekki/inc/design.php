<?php
/** Validated design settings for Forma Studio. */
if(!defined('ABSPATH')){exit;}
function forma_design_fields(){
 return array(
 'forma_ink'=>array('palette',__('Colore testo e titoli','forma-studio'),'color','#203e35'),
 'forma_paper'=>array('palette',__('Sfondo principale','forma-studio'),'color','#f6f5ef'),
 'forma_muted'=>array('palette',__('Testo secondario','forma-studio'),'color','#596653'),
 'forma_line'=>array('palette',__('Bordi e separatori','forma-studio'),'color','#d7dcd0'),
 'forma_lime'=>array('palette',__('Colore accento','forma-studio'),'color','#dbe9ab'),
 'forma_surface'=>array('palette',__('Sfondo delle sezioni','forma-studio'),'color','#e9ecdf'),
 'forma_body_font'=>array('typography',__('Font del testo','forma-studio'),'select','dm',array('dm'=>'DM Sans','manrope'=>'Manrope','system'=>__('Sistema','forma-studio'),'georgia'=>'Georgia')),
 'forma_heading_font'=>array('typography',__('Font dei titoli','forma-studio'),'select','manrope',array('manrope'=>'Manrope','dm'=>'DM Sans','system'=>__('Sistema','forma-studio'),'georgia'=>'Georgia')),
 'forma_body_size'=>array('typography',__('Dimensione testo di base (px)','forma-studio'),'range',14,array(12,20,1)),
 'forma_heading_size'=>array('typography',__('Dimensione titoli di copertina (px)','forma-studio'),'range',82,array(48,112,2)),
 'forma_site_width'=>array('layout',__('Larghezza massima sito (px)','forma-studio'),'range',1420,array(1120,1920,20)),
 'forma_button_radius'=>array('layout',__('Arrotondamento pulsanti (px)','forma-studio'),'range',0,array(0,24,1)),
 'forma_header_layout'=>array('header',__('Disposizione header','forma-studio'),'select','inline',array('inline'=>__('Logo a sinistra, menu in linea','forma-studio'),'centered'=>__('Logo e menu centrati','forma-studio'))),
 'forma_header_sticky'=>array('header',__('Mantieni header visibile durante lo scorrimento','forma-studio'),'checkbox',true),
 'forma_logo_width'=>array('header',__('Larghezza massima logo immagine (px)','forma-studio'),'range',180,array(80,300,10)),
 'forma_header_cta'=>array('header',__('Mostra pulsante di contatto','forma-studio'),'checkbox',false),
 'forma_header_cta_label'=>array('header',__('Testo pulsante di contatto','forma-studio'),'text',__('Parliamone','forma-studio')),
 'forma_footer_layout'=>array('footer',__('Disposizione footer','forma-studio'),'select','columns',array('columns'=>__('Logo e menu su colonne','forma-studio'),'centered'=>__('Contenuti centrati','forma-studio'))),
 'forma_footer_widgets'=>array('footer',__('Mostra area widget del footer','forma-studio'),'checkbox',true),
 'forma_footer_tagline'=>array('footer',__('Mostra descrizione del sito','forma-studio'),'checkbox',true),
 'forma_footer_text'=>array('footer',__('Testo di presentazione nel footer','forma-studio'),'textarea',''),
 'forma_footer_email'=>array('footer',__('Email di contatto','forma-studio'),'email',''),
 'forma_footer_phone'=>array('footer',__('Telefono di contatto','forma-studio'),'text',''),
 'forma_footer_copyright'=>array('footer',__('Copyright: usa {anno} e {sito}','forma-studio'),'text','© {anno} {sito}'),
 'forma_footer_credit'=>array('footer',__('Mostra credito Design Forma','forma-studio'),'checkbox',false),
 'forma_social_instagram'=>array('footer',__('Instagram: URL completo','forma-studio'),'url',''),
 'forma_social_facebook'=>array('footer',__('Facebook: URL completo','forma-studio'),'url',''),
 'forma_social_linkedin'=>array('footer',__('LinkedIn: URL completo','forma-studio'),'url',''),
 'forma_social_youtube'=>array('footer',__('YouTube: URL completo','forma-studio'),'url',''),
 );
}
function forma_design_choice($value,$setting){$defs=forma_design_fields();$def=$defs[$setting->id]??null;return $def&&is_string($value)&&isset($def[4][$value])?$value:($def[3]??'');}
function forma_design_number($value,$setting){$def=forma_design_fields()[$setting->id]??null;if(!$def){return 0;}if(!is_numeric($value)){return $def[3];}return max($def[4][0],min($def[4][1],(int)$value));}
function forma_design_customize($c){
 $c->add_panel('forma_design',array('title'=>__('Forma: design','forma-studio'),'description'=>__('Aspetto globale di blog, landing e negozio. I valori iniziali mantengono il design Forma.','forma-studio'),'priority'=>28));
 foreach(array('palette'=>__('Palette colori','forma-studio'),'typography'=>__('Font e dimensioni','forma-studio'),'layout'=>__('Layout e pulsanti','forma-studio'),'header'=>__('Header e navigazione','forma-studio'),'footer'=>__('Footer, contatti e social','forma-studio')) as $id=>$title){$c->add_section('forma_design_'.$id,array('title'=>$title,'panel'=>'forma_design'));}
 foreach(forma_design_fields() as $id=>$def){
  $type=$def[2];$callbacks=array('color'=>'sanitize_hex_color','select'=>'forma_design_choice','range'=>'forma_design_number','checkbox'=>'rest_sanitize_boolean','url'=>'esc_url_raw','email'=>'sanitize_email','textarea'=>'sanitize_textarea_field');$callback=isset($callbacks[$type])?$callbacks[$type]:'sanitize_text_field';
  $c->add_setting($id,array('default'=>$def[3],'sanitize_callback'=>$callback,'transport'=>'refresh'));
  $c->remove_control($id);$args=array('section'=>'forma_design_'.$def[0],'label'=>$def[1],'type'=>$type);
  if($type==='select'){$args['choices']=$def[4];}if($type==='range'){$args['input_attrs']=array('min'=>$def[4][0],'max'=>$def[4][1],'step'=>$def[4][2]);}
  if($type==='color'){$c->add_control(new WP_Customize_Color_Control($c,$id,$args));}else{$c->add_control($id,$args);}
 }
 foreach(array('forma_brand','forma_contact_url') as $id){$control=$c->get_control($id);if($control){$control->section='forma_design_header';}}
}
add_action('customize_register','forma_design_customize',40);
function forma_design_value($key){$fields=forma_design_fields();$def=$fields[$key];$value=get_theme_mod($key,$def[3]);if($def[2]==='select'){return is_string($value)&&isset($def[4][$value])?$value:$def[3];}if($def[2]==='range'){return is_numeric($value)?max($def[4][0],min($def[4][1],(int)$value)):$def[3];}if($def[2]==='color'){return is_string($value)?(sanitize_hex_color($value)?:$def[3]):$def[3];}return $value;}
function forma_design_css(){
 $fonts=array('dm'=>"'DM Sans',sans-serif",'manrope'=>"'Manrope',sans-serif",'system'=>"system-ui,-apple-system,'Segoe UI',sans-serif",'georgia'=>"Georgia,'Times New Roman',serif");
 $css=':root{';foreach(array('ink','paper','muted','line','lime','surface') as $name){$css.='--'.$name.':'.forma_design_value('forma_'.$name).';';}
 $css.='--forma-body-font:'.$fonts[forma_design_value('forma_body_font')].';--forma-heading-font:'.$fonts[forma_design_value('forma_heading_font')].';--forma-button-radius:'.forma_design_value('forma_button_radius').'px;--forma-logo-width:'.forma_design_value('forma_logo_width').'px;}';
 if(forma_design_value('forma_body_size')!==14){$scale=forma_design_value('forma_body_size')/14;$css.='body{font-size:'.forma_design_value('forma_body_size').'px}.intro,.forma-landing .intro,.forma-landing-about p:not(.eyebrow),.forma-landing-services p:not(.eyebrow),.forma-landing-method p:not(.eyebrow){font-size:'.round(14*$scale,2).'px}.entry-content{font-size:'.round(17*$scale,2).'px}';}
 if(forma_design_value('forma_heading_size')!==82){$size=forma_design_value('forma_heading_size');$css.='body .hero h1,body.home .hero h1,body .forma-landing-hero h1,body .entry-header h1{font-size:clamp(40px,6vw,'.$size.'px)}';}
 if(forma_design_value('forma_site_width')!==1420){$css.='body .wrap{max-width:'.forma_design_value('forma_site_width').'px;}';}
 return $css;
}
function forma_design_assets(){wp_enqueue_style('forma-design',get_template_directory_uri().'/assets/design.css',array('forma'),wp_get_theme()->get('Version'));wp_add_inline_style('forma-design',forma_design_css());}
add_action('wp_enqueue_scripts','forma_design_assets',40);
function forma_design_fonts(){
 $selected=array(forma_design_value('forma_body_font'),forma_design_value('forma_heading_font'));$css='';
 foreach(array('dm'=>array('DM Sans','dm-sans.ttf'),'manrope'=>array('Manrope','manrope.ttf')) as $key=>$font){if(in_array($key,$selected,true)){$css.="@font-face{font-family:'".$font[0]."';font-style:normal;font-weight:200 800;font-display:swap;src:url('".esc_url(get_template_directory_uri().'/assets/fonts/'.$font[1])."') format('truetype');}";}}
 if($css){wp_register_style('forma-fonts',false,array(),wp_get_theme()->get('Version'));wp_enqueue_style('forma-fonts');wp_add_inline_style('forma-fonts',$css);}
}
add_action('wp_enqueue_scripts','forma_design_fonts',5);
function forma_design_body_classes($classes){$classes[]='forma-header-'.forma_design_value('forma_header_layout');$classes[]='forma-footer-'.forma_design_value('forma_footer_layout');if(!get_theme_mod('forma_header_sticky',true)){$classes[]='forma-header-static';}return $classes;}
add_filter('body_class','forma_design_body_classes');
function forma_design_copyright(){return strtr(get_theme_mod('forma_footer_copyright','© {anno} {sito}'),array('{anno}'=>wp_date('Y'),'{sito}'=>get_bloginfo('name')));}
