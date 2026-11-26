<?php
/**
 * Grownesse Theme Footer
 *
 * @package Grownesse
 */
?>
<footer class="rt-footer-2">
    <div class="rt-container-xxl">
        <!-- Big CTA Header Section -->
        <div class="rt-footer-top-cta">
            <div class="rt-footer-heading-wrap">
                <h2 class="rt-text-style-h2 rt-color-white">
                    <?php esc_html_e('Inspiring brands to captivate & convert.', 'grownesse'); ?>
                </h2>
            </div>
            <div class="rt-footer-btn-wrap">
                <a href="<?php echo esc_url(home_url('/contact-one')); ?>" class="rt-button-main rt-button-border-white w-inline-block">
                    <div class="div-block-2">
                        <div class="rt-tag-text rt-text-color-white rt-1"><?php esc_html_e("Let's Collaborate", 'grownesse'); ?></div>
                        <div class="rt-tag-text rt-text-color-white rt-2"><?php esc_html_e("Let's Collaborate", 'grownesse'); ?></div>
                    </div>
                    <div class="rt-button-arrow-wrapper">
                        <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-first" />
                        <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-second" />
                    </div>
                    <div class="rt-button-overlay"></div>
                </a>
            </div>
        </div>

        <!-- 4-Column Navigation Grid -->
        <div class="rt-footer-links-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px; margin-top: 60px; padding-top: 40px; border-top: 1px solid var(--dark-bg-linr-color, #323232);">
            <!-- Col 1: Brand Info -->
            <div class="rt-footer-col">
                <div class="rt-text-style-h6 rt-color-white" style="margin-bottom: 20px;">Grownesse</div>
                <p style="color: var(--dark-off-color, #939393); font-size: 15px; line-height: 1.6; max-width: 280px;">
                    <?php esc_html_e('A modern digital agency crafting bespoke digital experiences, brand identities, and high-conversion web platforms.', 'grownesse'); ?>
                </p>
            </div>

            <!-- Col 2: Navigation Links -->
            <div class="rt-footer-col">
                <div style="color: var(--color-white, #fff); font-size: 16px; font-weight: 600; margin-bottom: 18px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <?php esc_html_e('Quick Links', 'grownesse'); ?>
                </div>
                <ul style="list-style: none; padding: 0; margin: 0; line-height: 2;">
                    <li><a href="<?php echo esc_url(home_url('/home-one')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('Home One', 'grownesse'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/about-one')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('About Agency', 'grownesse'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-one')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('Our Services', 'grownesse'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/portfolio-one')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('Portfolio Case Studies', 'grownesse'); ?></a></li>
                </ul>
            </div>

            <!-- Col 3: Company -->
            <div class="rt-footer-col">
                <div style="color: var(--color-white, #fff); font-size: 16px; font-weight: 600; margin-bottom: 18px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <?php esc_html_e('Explore', 'grownesse'); ?>
                </div>
                <ul style="list-style: none; padding: 0; margin: 0; line-height: 2;">
                    <li><a href="<?php echo esc_url(home_url('/team')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('Leadership & Team', 'grownesse'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/pricing')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('Pricing Packages', 'grownesse'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog-one')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('Insights & News', 'grownesse'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact-one')); ?>" style="color: var(--dark-off-color, #939393); text-decoration: none;"><?php esc_html_e('Client Inquiries', 'grownesse'); ?></a></li>
                </ul>
            </div>

            <!-- Col 4: Contact -->
            <div class="rt-footer-col">
                <div style="color: var(--color-white, #fff); font-size: 16px; font-weight: 600; margin-bottom: 18px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <?php esc_html_e('Direct Contact', 'grownesse'); ?>
                </div>
                <p style="color: var(--dark-off-color, #939393); font-size: 14px; margin-bottom: 8px;">
                    <strong><?php esc_html_e('Phone:', 'grownesse'); ?></strong> <a href="tel:8884567890" style="color: #ffebd7; text-decoration: none;">(888) 456 7890</a>
                </p>
                <p style="color: var(--dark-off-color, #939393); font-size: 14px; margin-bottom: 8px;">
                    <strong><?php esc_html_e('Email:', 'grownesse'); ?></strong> <a href="mailto:info@example.com" style="color: #ffebd7; text-decoration: none;">info@example.com</a>
                </p>
                <p style="color: var(--dark-off-color, #939393); font-size: 14px;">
                    <strong><?php esc_html_e('Address:', 'grownesse'); ?></strong> 410 Sandtown, California 94001, USA
                </p>
            </div>
        </div>

        <!-- Bottom Copyright Bar -->
        <div style="margin-top: 50px; padding-top: 25px; border-top: 1px solid var(--dark-bg-linr-color, #323232); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="color: #ffebd7; opacity: 0.7; font-size: 14px;">
                &copy; <?php echo esc_html(date('Y')); ?> Grownesse. <?php esc_html_e('All rights reserved.', 'grownesse'); ?>
            </div>
            <div style="display: flex; gap: 20px;">
                <a href="<?php echo esc_url(home_url('/contact-one')); ?>" style="color: var(--dark-off-color, #939393); font-size: 14px; text-decoration: none;"><?php esc_html_e('Privacy Policy', 'grownesse'); ?></a>
                <a href="<?php echo esc_url(home_url('/contact-one')); ?>" style="color: var(--dark-off-color, #939393); font-size: 14px; text-decoration: none;"><?php esc_html_e('Terms & Conditions', 'grownesse'); ?></a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
