<?php
/**
 * The template for displaying single blog posts
 *
 * @package Grownesse
 */

get_header();
?>

<main id="primary" class="site-main">
<?php
while (have_posts()) :
    the_post();
?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('rt-blog-details-section'); ?>>
        <div class="rt-container-xl">
            <!-- Article Header -->
            <div class="rt-blog-header" style="padding: 120px 0 40px; text-align: center;">
                <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 15px;">
                    <?php the_category(', '); ?>
                </div>
                <h1 class="rt-text-style-h3" style="max-width: 900px; margin: 0 auto 25px;">
                    <?php the_title(); ?>
                </h1>
                <div class="rt-blog-meta" style="color: var(--body-color, #444659); opacity: 0.7; font-size: 15px; display: flex; justify-content: center; gap: 20px;">
                    <span><?php echo get_the_date(); ?></span>
                    <span>&bull;</span>
                    <span><?php the_author(); ?></span>
                </div>
            </div>

            <!-- Featured Image -->
            <?php if (has_post_thumbnail()) : ?>
            <div class="rt-blog-featured-media" style="margin: 30px auto 60px; max-width: 1100px; border-radius: 16px; overflow: hidden;">
                <?php the_post_thumbnail('full', array('class' => 'rt-auto-fit', 'style' => 'width: 100%; height: auto; display: block;')); ?>
            </div>
            <?php endif; ?>

            <!-- Article Content Body -->
            <div class="rt-blog-content" style="max-width: 800px; margin: 0 auto; color: var(--body-color, #444659); font-size: 18px; line-height: 1.8;">
                <?php the_content(); ?>
            </div>

            <!-- Post Navigation -->
            <div class="rt-post-nav" style="max-width: 800px; margin: 60px auto 0; padding-top: 40px; border-top: 1px solid var(--line-color, #d8d1c8); display: flex; justify-content: space-between;">
                <div class="nav-previous"><?php previous_post_link('&larr; %link'); ?></div>
                <div class="nav-next"><?php next_post_link('%link &rarr;'); ?></div>
            </div>
        </div>
    </article>
<?php
endwhile;
?>
</main>

<?php
get_footer();
