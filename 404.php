<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Grownesse
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="rt-utility-page-wrap" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 100px 20px;">
        <div class="rt-utility-page-content" style="max-width: 600px;">
            <div class="rt-tag-text rt-chnage-orange" style="font-size: 140px; line-height: 1; font-family: Anton, sans-serif; margin-bottom: 20px;">
                404
            </div>
            <h2 class="rt-text-style-h4" style="margin-bottom: 20px;">
                <?php esc_html_e('Page Not Found', 'grownesse'); ?>
            </h2>
            <p style="color: var(--body-color, #444659); font-size: 18px; margin-bottom: 35px; line-height: 1.6;">
                <?php esc_html_e('The page you are looking for doesn’t exist or has been moved. Explore our latest work or return to the homepage.', 'grownesse'); ?>
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="rt-button-main rt-button-border-white w-inline-block">
                <div class="div-block-2">
                    <div class="rt-tag-text rt-text-color-white rt-1"><?php esc_html_e('Back to Home', 'grownesse'); ?></div>
                    <div class="rt-tag-text rt-text-color-white rt-2"><?php esc_html_e('Back to Home', 'grownesse'); ?></div>
                </div>
                <div class="rt-button-arrow-wrapper">
                    <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-first" />
                    <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-second" />
                </div>
                <div class="rt-button-overlay"></div>
            </a>
        </div>
    </section>
</main>

<?php
get_footer();
