<?php get_header();$sidebar=forma_blog_option('forma_article_sidebar'); ?>
<main id="main-content" tabindex="-1" class="wrap forma-content forma-article-layout-<?php echo esc_attr(forma_blog_option('forma_article_layout')); ?>">
<?php forma_blog_shell_start($sidebar);while(have_posts()){the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>><header class="entry-header pageintro" style="position:static;border:0;background:none"><div class="eyebrow"><?php $cats=get_the_category();if($cats){echo esc_html($cats[0]->name);} ?></div><h1><?php the_title(); ?></h1><div class="entry-meta"><?php echo esc_html(get_the_date()); ?> · <?php the_author_posts_link(); ?><?php edit_post_link(__('Modifica','forma-studio'),' · '); ?></div></header>
<?php if(has_post_thumbnail()&&!post_password_required()){ ?><div class="entry-image"><?php the_post_thumbnail('full'); ?></div><?php } ?>
<div class="entry-content"><?php the_content();wp_link_pages(array('before'=>'<nav class="pagination">','after'=>'</nav>')); ?></div><div class="entry-meta"><?php the_tags(); ?></div></article>
<?php forma_article_author_box(); ?><div class="forma-postnav"><?php the_post_navigation(array('prev_text'=>'← %title','next_text'=>'%title →')); ?></div>
<?php if(!post_password_required()){forma_related_articles(get_the_ID());}if(comments_open()||get_comments_number()){comments_template();}}
forma_blog_shell_end($sidebar); ?></main><?php get_footer(); ?>
