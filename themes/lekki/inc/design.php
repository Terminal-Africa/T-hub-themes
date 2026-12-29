<?php
/** Validated design settings for Forma Studio. */
if(!defined('ABSPATH')){exit;}
function forma_design_fields(){
 $fields=array(
 'forma_ink'=>array('palette',__('Text and heading color','forma-studio'),'color','#1e0f00'),
 'forma_paper'=>array('palette',__('Main background','forma-studio'),'color','#f4eee8'),
 'forma_muted'=>array('palette',__('Secondary text','forma-studio'),'color','#3a3931'),
 'forma_line'=>array('palette',__('Borders and dividers','forma-studio'),'color','#f4ccab'),
 'forma_lime'=>array('palette',__('Accent color','forma-studio'),'color','#fd6902'),
 'forma_surface'=>array('palette',__('Section background','forma-studio'),'color','#f4e2d4'),
 'forma_btn_bg'=>array('palette',__('Primary button background','forma-studio'),'color','#fd6902'),
 'forma_btn_text'=>array('palette',__('Primary button text','forma-studio'),'color','#ffffff'),
 'forma_btn_outline'=>array('palette',__('Secondary (outline) button color','forma-studio'),'color','#1e0f00'),
 'forma_body_font'=>array('typography',__('Body font','forma-studio'),'select','dm',array('dm'=>'DM Sans','manrope'=>'Manrope','hind'=>'Hind','jakarta'=>'Plus Jakarta Sans','inter'=>'Inter','system'=>__('System','forma-studio'),'georgia'=>'Georgia')),
 'forma_heading_font'=>array('typography',__('Heading font','forma-studio'),'select','manrope',array('dm'=>'DM Sans','manrope'=>'Manrope','hind'=>'Hind','jakarta'=>'Plus Jakarta Sans','inter'=>'Inter','system'=>__('System','forma-studio'),'georgia'=>'Georgia')),
 'forma_body_size'=>array('typography',__('Base text size (px)','forma-studio'),'range',16,array(12,20,1)),
 'forma_heading_size'=>array('typography',__('Cover heading size (px)','forma-studio'),'range',82,array(48,112,2)),
 'forma_site_width'=>array('layout',__('Maximum site width (px)','forma-studio'),'range',1420,array(1120,1920,20)),
 'forma_button_radius'=>array('layout',__('Button corner radius (px)','forma-studio'),'range',8,array(0,30,1)),
 'forma_card_radius'=>array('layout',__('Card and panel corner radius (px)','forma-studio'),'range',8,array(0,32,1)),
 'forma_header_layout'=>array('header',__('Header layout','forma-studio'),'select','inline',array('inline'=>__('Logo on the left, inline menu','forma-studio'),'centered'=>__('Centered logo and menu','forma-studio'))),
 'forma_header_style'=>array('header',__('Header colours','forma-studio'),'select','light',array('light'=>__('Light (background colour)','forma-studio'),'dark'=>__('Dark (text colour as background)','forma-studio'))),
 'forma_header_sticky'=>array('header',__('Keep header visible while scrolling','forma-studio'),'checkbox',true),
 'forma_logo_width'=>array('header',__('Maximum logo image width (px)','forma-studio'),'range',180,array(80,300,10)),
 'forma_header_cta'=>array('header',__('Show contact button','forma-studio'),'checkbox',false),
 'forma_header_cta_label'=>array('header',__('Contact button text','forma-studio'),'text',__('Let\'s talk','forma-studio')),
 'forma_footer_layout'=>array('footer',__('Footer layout','forma-studio'),'select','columns',array('columns'=>__('Logo and menu in columns','forma-studio'),'centered'=>__('Centered content','forma-studio'))),
 'forma_footer_style'=>array('footer',__('Footer colours','forma-studio'),'select','light',array('light'=>__('Light (background colour)','forma-studio'),'dark'=>__('Dark (text colour as background)','forma-studio'))),
 'forma_footer_widgets'=>array('footer',__('Show footer widget area','forma-studio'),'checkbox',true),
 'forma_footer_tagline'=>array('footer',__('Show site description','forma-studio'),'checkbox',true),
 'forma_footer_text'=>array('footer',__('Footer introduction','forma-studio'),'textarea',''),
 'forma_footer_email'=>array('footer',__('Contact email','forma-studio'),'email',''),
 'forma_footer_phone'=>array('footer',__('Contact phone number','forma-studio'),'text',''),
 'forma_footer_copyright'=>array('footer',__('Copyright: use {anno} and {sito}','forma-studio'),'text','© {anno} {sito}'),
 'forma_footer_credit'=>array('footer',__('Show Design by Forma credit','forma-studio'),'checkbox',false),
 'forma_social_instagram'=>array('footer',__('Instagram: full URL','forma-studio'),'url',''),
 'forma_social_facebook'=>array('footer',__('Facebook: full URL','forma-studio'),'url',''),
 'forma_social_linkedin'=>array('footer',__('LinkedIn: full URL','forma-studio'),'url',''),
 'forma_social_youtube'=>array('footer',__('YouTube: full URL','forma-studio'),'url',''),
 );
 /* Child themes (like Bole) change the starting values with this filter: array( 'forma_ink' => '#000000', ... ). */
 foreach((array)apply_filters('lekki_design_defaults',array()) as $key=>$value){if(isset($fields[$key])){$fields[$key][3]=$value;}}
 return $fields;
}
function forma_design_choice($value,$setting){$defs=forma_design_fields();$def=$defs[$setting->id]??null;return $def&&is_string($value)&&isset($def[4][$value])?$value:($def[3]??'');}
function forma_design_number($value,$setting){$def=forma_design_fields()[$setting->id]??null;if(!$def){return 0;}if(!is_numeric($value)){return $def[3];}return max($def[4][0],min($def[4][1],(int)$value));}
function forma_design_customize($c){
 $c->add_panel('forma_design',array('title'=>__('Lekki: design','forma-studio'),'description'=>__('Global appearance for your blog, landing page and shop. Defaults preserve the Forma design.','forma-studio'),'priority'=>28));
 foreach(array('palette'=>__('Color palette','forma-studio'),'typography'=>__('Fonts and sizes','forma-studio'),'layout'=>__('Layout and buttons','forma-studio'),'header'=>__('Header and navigation','forma-studio'),'footer'=>__('Footer, contact details and social links','forma-studio')) as $id=>$title){$c->add_section('forma_design_'.$id,array('title'=>$title,'panel'=>'forma_design'));}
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
 $fonts=array('dm'=>"'DM Sans',sans-serif",'manrope'=>"'Manrope',sans-serif",'system'=>"system-ui,-apple-system,'Segoe UI',sans-serif",'georgia'=>"Georgia,'Times New Roman',serif",'hind'=>"'Hind',sans-serif",'jakarta'=>"'Plus Jakarta Sans','Segoe UI',sans-serif",'inter'=>"Inter,'Segoe UI',sans-serif");
 $css=':root{';foreach(array('ink','paper','muted','line','lime','surface') as $name){$css.='--'.$name.':'.forma_design_value('forma_'.$name).';';}foreach(array('btn_bg'=>'btn-bg','btn_text'=>'btn-text','btn_outline'=>'btn-outline') as $key=>$var){$css.='--'.$var.':'.forma_design_value('forma_'.$key).';';}
 $css.='--forma-body-font:'.$fonts[forma_design_value('forma_body_font')].';--forma-heading-font:'.$fonts[forma_design_value('forma_heading_font')].';--forma-button-radius:'.forma_design_value('forma_button_radius').'px;--forma-card-radius:'.forma_design_value('forma_card_radius').'px;--forma-logo-width:'.forma_design_value('forma_logo_width').'px;}';
 if(forma_design_value('forma_body_size')!==14){$scale=forma_design_value('forma_body_size')/14;$css.='body{font-size:'.forma_design_value('forma_body_size').'px}.intro,.forma-landing .intro,.forma-landing-about p:not(.eyebrow),.forma-landing-services p:not(.eyebrow),.forma-landing-method p:not(.eyebrow){font-size:'.round(14*$scale,2).'px}.entry-content{font-size:'.round(17*$scale,2).'px}';}
 if(forma_design_value('forma_heading_size')!==82){$size=forma_design_value('forma_heading_size');$css.='body .hero h1,body.home .hero h1,body .forma-landing-hero h1,body .thub-hero h1,body .entry-header h1{font-size:clamp(40px,6vw,'.$size.'px)}';}
 if(forma_design_value('forma_site_width')!==1420){$css.='body .wrap{max-width:'.forma_design_value('forma_site_width').'px;}';}
 return $css;
}
function forma_design_assets(){wp_enqueue_style('forma-design',get_template_directory_uri().'/assets/design.css',array('forma'),wp_get_theme()->get('Version'));wp_add_inline_style('forma-design',forma_design_css());}
add_action('wp_enqueue_scripts','forma_design_assets',40);
function forma_design_fonts(){
 $selected=array(forma_design_value('forma_body_font'),forma_design_value('forma_heading_font'));$css='';
 foreach(array('dm'=>array('DM Sans','dm-sans.ttf'),'manrope'=>array('Manrope','manrope.ttf'),'jakarta'=>array('Plus Jakarta Sans','plus-jakarta-sans.ttf'),'inter'=>array('Inter','inter.ttf')) as $key=>$font){if(in_array($key,$selected,true)){$css.="@font-face{font-family:'".$font[0]."';font-style:normal;font-weight:200 800;font-display:swap;src:url('".esc_url(get_template_directory_uri().'/assets/fonts/'.$font[1])."') format('truetype');}";}}
 if(in_array('hind',$selected,true)){wp_enqueue_style('lekki-hind','https://fonts.googleapis.com/css2?family=Hind:wght@400;500;600;700&display=swap',array(),null);}
 if($css){wp_register_style('forma-fonts',false,array(),wp_get_theme()->get('Version'));wp_enqueue_style('forma-fonts');wp_add_inline_style('forma-fonts',$css);}
}
add_action('wp_enqueue_scripts','forma_design_fonts',5);
function forma_design_body_classes($classes){$classes[]='forma-header-'.forma_design_value('forma_header_layout');$classes[]='forma-footer-'.forma_design_value('forma_footer_layout');$classes[]='thub-header-'.forma_design_value('forma_header_style');$classes[]='thub-footer-'.forma_design_value('forma_footer_style');if(!get_theme_mod('forma_header_sticky',true)){$classes[]='forma-header-static';}return $classes;}
add_filter('body_class','forma_design_body_classes');
function forma_design_copyright(){return strtr(get_theme_mod('forma_footer_copyright','© {anno} {sito}'),array('{anno}'=>wp_date('Y'),'{sito}'=>get_bloginfo('name')));}
