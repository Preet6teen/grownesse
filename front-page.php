<?php
/**
 * The template for displaying the front page
 *
 * @package Grownesse
 */

get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();
        $content = get_the_content();

        // If Elementor is active or page has content, display it directly
        if (!empty(trim($content)) || (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single'))) {
            the_content();
        } else {
            // Default Grownesse Homepage Layout
            ?>
            <main id="primary" class="site-main">
                <!-- Agency Hero -->
                <section class="rt-home-hero-v1">
                    <div class="rt-home-hero-wrapper rt-overflow-hidden">
                        <div class="rt-hero-top-main rt-position-relative">
                            <div class="rt-container-xxl rt-change-position">
                                <div style="padding: 100px 0 60px; text-align: center;">
                                    <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 20px;">
                                        <?php esc_html_e('Creative Design Agency', 'grownesse'); ?>
                                    </div>
                                    <h1 class="rt-text-style-h1 rt-color-white" style="max-width: 1000px; margin: 0 auto 30px; text-transform: uppercase; font-family: Anton, sans-serif; letter-spacing: -0.02em;">
                                        <?php esc_html_e('Crafting Bold Digital Futures', 'grownesse'); ?>
                                    </h1>
                                    <p style="color: #939393; font-size: 20px; max-width: 650px; margin: 0 auto 40px; line-height: 1.6;">
                                        <?php esc_html_e('We partner with forward-thinking brands to build industry-defining websites, digital products, and brand identities.', 'grownesse'); ?>
                                    </p>
                                    <div style="display: flex; justify-content: center; gap: 20px;">
                                        <a href="<?php echo esc_url(home_url('/portfolio-one')); ?>" class="rt-button-main rt-button-border-white w-inline-block">
                                            <div class="div-block-2">
                                                <div class="rt-tag-text rt-text-color-white rt-1"><?php esc_html_e('Explore Portfolio', 'grownesse'); ?></div>
                                                <div class="rt-tag-text rt-text-color-white rt-2"><?php esc_html_e('Explore Portfolio', 'grownesse'); ?></div>
                                            </div>
                                            <div class="rt-button-arrow-wrapper">
                                                <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-first" />
                                                <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-second" />
                                            </div>
                                            <div class="rt-button-overlay"></div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Interactive Services Section -->
                <section class="rt-service-v3 rt-chnage-padding-bottom rt-overflow-hidden" style="padding: 100px 0;">
                    <div class="rt-container-xl">
                        <div style="margin-bottom: 50px;">
                            <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 15px;"><?php esc_html_e('What We Do', 'grownesse'); ?></div>
                            <h2 class="rt-text-style-h3 rt-color-white"><?php esc_html_e('Services Engineered for Exponential Growth', 'grownesse'); ?></h2>
                        </div>
                        <div class="rt-service-list-wrapper">
                            <div class="rt-service-item is-active" style="padding: 35px 0; border-top: 1px solid var(--dark-bg-linr-color, #323232); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap;">
                                <div style="display: flex; gap: 30px; align-items: baseline;">
                                    <span class="rt-tag-text rt-chnage-orange" style="font-family: Anton, sans-serif; font-size: 24px;">01</span>
                                    <h3 class="rt-text-style-h5 rt-color-white" style="margin: 0;"><?php esc_html_e('Brand Strategy & Positioning', 'grownesse'); ?></h3>
                                </div>
                                <div style="max-width: 450px; color: #939393; font-size: 16px; line-height: 1.6;">
                                    <?php esc_html_e('Brand architecture, narrative frameworks, tone of voice, visual identity guidelines, and design systems.', 'grownesse'); ?>
                                </div>
                            </div>
                            <div class="rt-service-item" style="padding: 35px 0; border-top: 1px solid var(--dark-bg-linr-color, #323232); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap;">
                                <div style="display: flex; gap: 30px; align-items: baseline;">
                                    <span class="rt-tag-text rt-chnage-orange" style="font-family: Anton, sans-serif; font-size: 24px;">02</span>
                                    <h3 class="rt-text-style-h5 rt-color-white" style="margin: 0;"><?php esc_html_e('UI/UX & Interactive Design', 'grownesse'); ?></h3>
                                </div>
                                <div style="max-width: 450px; color: #939393; font-size: 16px; line-height: 1.6;">
                                    <?php esc_html_e('Digital product design, user research, wireframing, high-fidelity prototypes, and component libraries.', 'grownesse'); ?>
                                </div>
                            </div>
                            <div class="rt-service-item" style="padding: 35px 0; border-top: 1px solid var(--dark-bg-linr-color, #323232); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap;">
                                <div style="display: flex; gap: 30px; align-items: baseline;">
                                    <span class="rt-tag-text rt-chnage-orange" style="font-family: Anton, sans-serif; font-size: 24px;">03</span>
                                    <h3 class="rt-text-style-h5 rt-color-white" style="margin: 0;"><?php esc_html_e('Full-Stack Web Engineering', 'grownesse'); ?></h3>
                                </div>
                                <div style="max-width: 450px; color: #939393; font-size: 16px; line-height: 1.6;">
                                    <?php esc_html_e('Performant, accessible, and responsive WordPress and Elementor architectures tailored for scale.', 'grownesse'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Featured Projects Showcase -->
                <section class="rt-recent-project-sevtion" style="padding: 100px 0; background: #0d070a;">
                    <div class="rt-container-xl">
                        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px; flex-wrap: wrap; gap: 20px;">
                            <div>
                                <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 12px;"><?php esc_html_e('Selected Works', 'grownesse'); ?></div>
                                <h2 class="rt-text-style-h3 rt-color-white" style="margin: 0;"><?php esc_html_e('Recent Projects', 'grownesse'); ?></h2>
                            </div>
                            <a href="<?php echo esc_url(home_url('/portfolio-one')); ?>" class="rt-button-main rt-button-border-white w-inline-block">
                                <div class="div-block-2">
                                    <div class="rt-tag-text rt-text-color-white rt-1"><?php esc_html_e('View All Projects', 'grownesse'); ?></div>
                                    <div class="rt-tag-text rt-text-color-white rt-2"><?php esc_html_e('View All Projects', 'grownesse'); ?></div>
                                </div>
                                <div class="rt-button-arrow-wrapper">
                                    <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-first" />
                                    <img width="10" height="10" alt="Arrow" src="https://cdn.prod.website-files.com/67d12629bfd50e1239d22707/67d14c3a4a9145ae974ee018_button-arrow.svg" loading="lazy" class="rt-second" />
                                </div>
                                <div class="rt-button-overlay"></div>
                            </a>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
                            <div class="rt-project-card" style="border-radius: 16px; overflow: hidden; background: #12151a;">
                                <div style="height: 380px; overflow: hidden;">
                                    <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/68270f908015c825477d16f1_Mask%20group%20-%202025-05-16T154121.410.webp" alt="Smart Web" style="width: 100%; height: 100%; object-fit: cover; display: block;" loading="lazy" />
                                </div>
                                <div style="padding: 24px;">
                                    <div class="rt-tag-text rt-chnage-orange" style="font-size: 13px; margin-bottom: 8px;">Fintech Platform</div>
                                    <h3 class="rt-text-style-h6 rt-color-white"><a href="<?php echo esc_url(home_url('/portfolio-details')); ?>" style="color: #fff; text-decoration: none;">Smart Web UI Ecosystem</a></h3>
                                </div>
                            </div>
                            <div class="rt-project-card" style="border-radius: 16px; overflow: hidden; background: #12151a;">
                                <div style="height: 380px; overflow: hidden;">
                                    <img src="https://cdn.prod.website-files.com/67a1ba0a889270647730e779/68270f903f0c1116f7a9b119_Mask%20group%20-%202025-05-16T154129.199.webp" alt="Strategy Hub" style="width: 100%; height: 100%; object-fit: cover; display: block;" loading="lazy" />
                                </div>
                                <div style="padding: 24px;">
                                    <div class="rt-tag-text rt-chnage-orange" style="font-size: 13px; margin-bottom: 8px;">AI & Robotics</div>
                                    <h3 class="rt-text-style-h6 rt-color-white"><a href="<?php echo esc_url(home_url('/portfolio-details')); ?>" style="color: #fff; text-decoration: none;">Unbound Intelligence Platform</a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
            <?php
        }
    endwhile;
endif;

get_footer();
