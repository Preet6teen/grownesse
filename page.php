<?php
/**
 * The template for displaying all pages
 *
 * Fully supports Elementor Page Builder, Theme Builder, and Gutenberg blocks.
 *
 * @package Grownesse
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    while (have_posts()) :
        the_post();
        the_content();

        // If comments are open or we have at least one comment, load up the comment template.
        if (comments_open() || get_comments_number()) :
            comments_template();
        endif;
    endwhile;
    ?>
</main>

<?php
get_footer();
