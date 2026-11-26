<?php
/**
 * Elementor Custom Hero Widget
 *
 * @package Grownesse
 */

if (!defined('ABSPATH')) {
    exit;
}

class Grownesse_Hero_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'grownesse_hero';
    }

    public function get_title() {
        return esc_html__('Agency Hero Banner', 'grownesse');
    }

    public function get_icon() {
        return 'eicon-banner';
    }

    public function get_categories() {
        return array('grownesse-elements');
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            array(
                'label' => esc_html__('Hero Content', 'grownesse'),
            )
        );

        $this->add_control(
            'eyebrow',
            array(
                'label'       => esc_html__('Eyebrow / Badge Text', 'grownesse'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('creative agency website template', 'grownesse'),
                'label_block' => true,
            )
        );

        $this->add_control(
            'subheading',
            array(
                'label'       => esc_html__('Description', 'grownesse'),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__('Using year-over-year design approaches and latest techs, we will ensure that your new website will accessible, and treads lightly.', 'grownesse'),
            )
        );

        $this->add_control(
            'button_text',
            array(
                'label'   => esc_html__('Button Label', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Explore Demos', 'grownesse'),
            )
        );

        $this->add_control(
            'button_url',
            array(
                'label'       => esc_html__('Button URL', 'grownesse'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://your-link.com',
                'default'     => array(
                    'url' => '#Home-Page',
                ),
            )
        );

        $this->add_control(
            'banner_image',
            array(
                'label'   => esc_html__('Center Hero Mockup Image', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/681c4b3dd6cc2020aa5fe3cf_banner%20img.webp',
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $btn_url = !empty($settings['button_url']['url']) ? $settings['button_url']['url'] : '#';
        $img_url = !empty($settings['banner_image']['url']) ? $settings['banner_image']['url'] : 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/681c4b3dd6cc2020aa5fe3cf_banner%20img.webp';
        ?>
        <section class="landing-banner-section rt-overflow-hidden">
            <div class="landing-banner-content-wrapper">
                <div class="w-layout-blockcontainer landing-banner-container w-container">
                    <div class="w-layout-vflex landing-banner-main-wrapper">
                        <div class="w-layout-vflex landing-text overflow-hidden">
                            <div class="overflow-hidden">
                                <div class="landing-page-heading-wrapper rt-overflow-hidden">
                                    <div class="rt-text-style-h4 rt-color-white">
                                        <?php echo esc_html($settings['eyebrow']); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="landing-hero-paragraph rt-overflow-hidden">
                                <div class="chnage-color-white text-align-center-2 chnage-color-grey">
                                    <?php echo esc_html($settings['subheading']); ?>
                                </div>
                            </div>
                            <div>
                                <div class="button-main-wrapper">
                                    <a href="<?php echo esc_url($btn_url); ?>" class="rt-button-main rt-button-border-white w-inline-block">
                                        <div class="div-block-2">
                                            <div class="rt-tag-text rt-text-color-white rt-1"><?php echo esc_html($settings['button_text']); ?></div>
                                            <div class="rt-tag-text rt-text-color-white rt-2"><?php echo esc_html($settings['button_text']); ?></div>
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

                <!-- Floating Side Panels and Center Graphic -->
                <div class="rt-landing-banner-image-wrapper">
                    <div class="w-layout-hflex banner-left-panel">
                        <div class="type-panel-two"></div>
                        <div>
                            <div class="selector-panel"></div>
                            <div class="page-panel"></div>
                        </div>
                    </div>
                    <div class="landing-banner-image-wrapper">
                        <div class="about-image-wrapper">
                            <img width="800" height="455" alt="banner img" src="<?php echo esc_url($img_url); ?>" class="rt-auto-fit rt-main-desktop-off rt-desktop-full-width" />
                            <div class="div-block-476"></div>
                        </div>
                    </div>
                    <div class="w-layout-hflex banner-right-panel-image-wrapper">
                        <div class="margin-bottom-twenty style-panel"></div>
                        <div class="shop-screen"></div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
