<?php
/**
 * Template Name: Landing Forma
 * Template Post Type: page
 * Dedicated landing layout. Sections are standard editable WordPress blocks.
 */
get_header(); ?>
<main id="main-content" tabindex="-1" class="forma-landing">
<?php while(have_posts()){the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class('forma-landing-page'); ?>>
<?php if(trim(get_the_content())){the_content();}else{ ?>
<div class="wrap section"><h1><?php the_title(); ?></h1><p><?php esc_html_e('Add sections to your landing page in the editor: open Patterns and search for Complete Forma landing page.','forma-studio'); ?></p></div>
<?php }wp_link_pages(); ?>
</article><?php } ?>
</main>
<?php get_footer(); ?>
