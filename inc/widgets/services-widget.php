<?php
/**
 * Elementor Custom Services Interactive List Widget
 *
 * @package Grownesse
 */

if (!defined('ABSPATH')) {
    exit;
}

class Grownesse_Services_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'grownesse_services';
    }

    public function get_title() {
        return esc_html__('Agency Services Matrix', 'grownesse');
    }

    public function get_icon() {
        return 'eicon-bullet-list';
    }

    public function get_categories() {
        return array('grownesse-elements');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            array('label' => esc_html__('Services List', 'grownesse'))
        );

        $this->add_control(
            'badge',
            array(
                'label'   => esc_html__('Section Badge', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Core Capabilities', 'grownesse'),
            )
        );

        $this->add_control(
            'title',
            array(
                'label'   => esc_html__('Main Heading', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Transforming Visions Into High-Impact Digital Products', 'grownesse'),
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'service_num',
            array(
                'label'   => esc_html__('Number', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '01',
            )
        );

        $repeater->add_control(
            'service_title',
            array(
                'label'   => esc_html__('Service Name', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Brand Strategy & Identity',
            )
        );

        $repeater->add_control(
            'service_desc',
            array(
                'label'   => esc_html__('Description', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Defining distinctive visual languages, positioning systems, and design tokens that elevate brand equity.',
            )
        );

        $this->add_control(
            'services',
            array(
                'label'       => esc_html__('Services', 'grownesse'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'service_num'   => '01',
                        'service_title' => 'Brand Identity & Strategy',
                        'service_desc'  => 'Defining distinctive visual languages and design tokens that elevate market presence.',
                    ),
                    array(
                        'service_num'   => '02',
                        'service_title' => 'UI/UX & Product Design',
                        'service_desc'  => 'Designing seamless, responsive digital interfaces centered on user emotion and conversion.',
                    ),
                    array(
                        'service_num'   => '03',
                        'service_title' => 'Webflow & Full-Stack Engineering',
                        'service_desc'  => 'Building ultra-fast, accessible, and scalable digital platforms with precision animations.',
                    ),
                    array(
                        'service_num'   => '04',
                        'service_title' => 'Motion Graphics & 3D Visuals',
                        'service_desc'  => 'Captivating audiences through custom cinematic interactions, 3D assets, and micro-delights.',
                    ),
                ),
                'title_field' => '{{{ service_title }}}',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="rt-service-v3 rt-chnage-padding-bottom rt-overflow-hidden">
            <div class="rt-container-xl">
                <div style="margin-bottom: 50px;">
                    <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 12px;">
                        <?php echo esc_html($settings['badge']); ?>
                    </div>
                    <h2 class="rt-text-style-h4 rt-color-white" style="max-width: 800px;">
                        <?php echo esc_html($settings['title']); ?>
                    </h2>
                </div>

                <div class="rt-service-list-wrapper">
                    <?php foreach ($settings['services'] as $idx => $s) : ?>
                    <div class="rt-service-item <?php echo $idx === 0 ? 'is-active' : ''; ?>" style="padding: 35px 0; border-top: 1px solid var(--dark-bg-linr-color, #323232); display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
                        <div style="display: flex; gap: 30px; align-items: baseline;">
                            <span class="rt-tag-text rt-chnage-orange" style="font-family: Anton, sans-serif; font-size: 24px; min-width: 40px;">
                                <?php echo esc_html($s['service_num']); ?>
                            </span>
                            <h3 class="rt-text-style-h5 rt-color-white" style="margin: 0;">
                                <?php echo esc_html($s['service_title']); ?>
                            </h3>
                        </div>
                        <div style="max-width: 450px; color: #939393; font-size: 16px; line-height: 1.6;">
                            <?php echo esc_html($s['service_desc']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
