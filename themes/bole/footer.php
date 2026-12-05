<?php
/**
 * Classic PHP footer — pairs with header.php. See that file's docblock for
 * why this exists: without it, get_footer() in single-service.php falls
 * back to WordPress core's old compatibility footer ("Powered by
 * WordPress") instead of this theme's own parts/footer.html.
 */
?>
<?php block_template_part( 'footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
