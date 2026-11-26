<?php
/**
 * The template for displaying single portfolio case studies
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
    <section class="rt-portfolio-details-hero" style="padding: 130px 0 60px; background: var(--primary-color, #12151a); color: #fff;">
        <div class="rt-container-xl">
            <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 20px;">
                <?php esc_html_e('Case Study', 'grownesse'); ?>
            </div>
            <h1 class="rt-text-style-h3 rt-color-white" style="margin-bottom: 40px;">
                <?php the_title(); ?>
            </h1>

            <div class="rt-project-meta-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 30px; padding: 30px 0; border-top: 1px solid var(--dark-bg-linr-color, #323232); border-bottom: 1px solid var(--dark-bg-linr-color, #323232);">
                <div>
                    <div style="color: #939393; font-size: 13px; text-transform: uppercase;"><?php esc_html_e('Client', 'grownesse'); ?></div>
                    <div style="font-size: 16px; font-weight: 600; margin-top: 5px;">Smart Web Studio</div>
                </div>
                <div>
                    <div style="color: #939393; font-size: 13px; text-transform: uppercase;"><?php esc_html_e('Service', 'grownesse'); ?></div>
                    <div style="font-size: 16px; font-weight: 600; margin-top: 5px;">Branding & UI/UX</div>
                </div>
                <div>
                    <div style="color: #939393; font-size: 13px; text-transform: uppercase;"><?php esc_html_e('Year', 'grownesse'); ?></div>
                    <div style="font-size: 16px; font-weight: 600; margin-top: 5px;">2026</div>
                </div>
                <div>
                    <div style="color: #939393; font-size: 13px; text-transform: uppercase;"><?php esc_html_e('Website', 'grownesse'); ?></div>
                    <div style="font-size: 16px; font-weight: 600; margin-top: 5px;"><a href="#" style="color: #ffebd7;">Live Preview &rarr;</a></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Project Media & Description -->
    <section class="rt-portfolio-details-body" style="padding: 80px 0;">
        <div class="rt-container-xl">
            <?php if (has_post_thumbnail()) : ?>
            <div style="margin-bottom: 60px; border-radius: 20px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.1);">
                <?php the_post_thumbnail('full', array('class' => 'rt-auto-fit', 'style' => 'width: 100%; height: auto; display: block;')); ?>
            </div>
            <?php endif; ?>

            <div class="rt-portfolio-content" style="max-width: 900px; margin: 0 auto; font-size: 18px; line-height: 1.8; color: #fff;">
                <?php the_content(); ?>
            </div>
        </div>
    </section>
<?php
endwhile;
?>
</main>

<?php
get_footer();
