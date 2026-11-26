<?php
/**
 * Elementor Custom Testimonials Widget
 *
 * @package Grownesse
 */

if (!defined('ABSPATH')) {
    exit;
}

class Grownesse_Testimonials_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'grownesse_testimonials';
    }

    public function get_title() {
        return esc_html__('Agency Testimonials', 'grownesse');
    }

    public function get_icon() {
        return 'eicon-testimonial';
    }

    public function get_categories() {
        return array('grownesse-elements');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            array('label' => esc_html__('Client Reviews', 'grownesse'))
        );

        $this->add_control(
            'badge',
            array(
                'label'   => esc_html__('Badge', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Client Stories', 'grownesse'),
            )
        );

        $this->add_control(
            'heading',
            array(
                'label'   => esc_html__('Headline', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Trusted by Visionary Founders & High-Growth Companies', 'grownesse'),
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'quote',
            array(
                'label'   => esc_html__('Testimonial Quote', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Grownesse completely redefined our digital presence. The new web experience boosted our demo conversion rate by 64% within the first quarter.',
            )
        );

        $repeater->add_control(
            'client_name',
            array(
                'label'   => esc_html__('Client Name', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Marcus Vance',
            )
        );

        $repeater->add_control(
            'client_title',
            array(
                'label'   => esc_html__('Company / Role', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'CEO, Studio Hype',
            )
        );

        $this->add_control(
            'testimonials',
            array(
                'label'       => esc_html__('Reviews', 'grownesse'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'quote'        => 'Grownesse completely redefined our digital presence. The new web experience boosted our demo conversion rate by 64% within the first quarter.',
                        'client_name'  => 'Marcus Vance',
                        'client_title' => 'CEO, Studio Hype',
                    ),
                    array(
                        'quote'        => 'The visual aesthetics, typography, and micro-interactions exceeded our expectations. Truly a top-tier design team.',
                        'client_name'  => 'Elena Rostova',
                        'client_title' => 'Product Director, Kairo Labs',
                    ),
                ),
                'title_field' => '{{{ client_name }}}',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="rt-home-testimonial" style="padding: 100px 0; background: #0d070a; color: #fff;">
            <div class="rt-container-xl">
                <div style="text-align: center; margin-bottom: 60px;">
                    <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 15px;">
                        <?php echo esc_html($settings['badge']); ?>
                    </div>
                    <h2 class="rt-text-style-h4 rt-color-white" style="max-width: 850px; margin: 0 auto;">
                        <?php echo esc_html($settings['heading']); ?>
                    </h2>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
                    <?php foreach ($settings['testimonials'] as $t) : ?>
                    <div style="padding: 40px; border-radius: 16px; background: #12151a; border: 1px solid var(--dark-bg-linr-color, #323232); display: flex; flex-direction: column; justify-content: space-between;">
                        <p style="font-size: 18px; line-height: 1.7; color: #fff; margin-bottom: 30px; font-style: italic;">
                            &ldquo;<?php echo esc_html($t['quote']); ?>&rdquo;
                        </p>
                        <div>
                            <div style="font-size: 17px; font-weight: 600; color: #ffebd7;">
                                <?php echo esc_html($t['client_name']); ?>
                            </div>
                            <div style="font-size: 14px; color: #fff; opacity: 0.85; margin-top: 4px;">
                                <?php echo esc_html($t['client_title']); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
