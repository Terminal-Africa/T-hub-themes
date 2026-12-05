<?php
/**
 * Classic PHP header — exists only so single-service.php's get_header() call
 * has something to find.
 *
 * Without this file, get_header() finds no header.php in this (block) theme
 * and silently falls back to WordPress core's old built-in compatibility
 * header — a bare, unstyled "Site Name" heading with no nav, no CSS, and a
 * generic "Powered by WordPress" footer to match. That's the "wonky" single
 * service page: the theme's real header (announcement bar, logo, nav,
 * header buttons) never ran at all.
 *
 * block_template_part() is the core function for exactly this situation —
 * it renders this theme's own parts/header.html inside a classic PHP
 * template, so single-service.php gets the real site header instead of
 * core's fallback.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php block_template_part( 'header' ); ?>
