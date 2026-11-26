<?php
/**
 * The main template file
 *
 * @package Grownesse
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="rt-blog-feed-section" style="padding: 120px 0 80px;">
        <div class="rt-container-xl">
            <div style="text-align: center; margin-bottom: 60px;">
                <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 15px;">
                    <?php esc_html_e('Our Journal', 'grownesse'); ?>
                </div>
                <h1 class="rt-text-style-h3">
                    <?php esc_html_e('Latest Insights & News', 'grownesse'); ?>
                </h1>
            </div>

            <div class="rt-blog-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 40px;">
                <?php
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('rt-blog-card'); ?> style="border: 1px solid var(--line-color, #d8d1c8); border-radius: 16px; overflow: hidden; display: flex; flex-direction: column;">
                        <?php if (has_post_thumbnail()) : ?>
                        <div style="height: 240px; overflow: hidden;">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium_large', array('class' => 'rt-auto-fit', 'style' => 'width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease;')); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                        <div style="padding: 24px; flex-grow: 1; display: flex; flex-direction: column;">
                            <div style="font-size: 13px; color: #ff7a45; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">
                                <?php the_category(', '); ?>
                            </div>
                            <h3 style="font-size: 20px; margin-bottom: 12px; line-height: 1.3;">
                                <a href="<?php the_permalink(); ?>" style="color: var(--heading-color, #181927); text-decoration: none;">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            <div style="font-size: 15px; color: var(--heading-color, #181927); opacity: 0.85; line-height: 1.6; margin-bottom: 20px; flex-grow: 1;">
                                <?php the_excerpt(); ?>
                            </div>
                            <div style="font-size: 13px; color: #999;">
                                <?php echo get_the_date(); ?>
                            </div>
                        </div>
                    </article>
                <?php
                    endwhile;

                    the_posts_pagination(array(
                        'prev_text' => '&larr; Prev',
                        'next_text' => 'Next &rarr;',
                    ));
                else :
                    echo '<p>' . esc_html__('No articles found.', 'grownesse') . '</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
