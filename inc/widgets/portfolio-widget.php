<?php
/**
 * Elementor Custom Portfolio Grid Widget
 *
 * @package Grownesse
 */

if (!defined('ABSPATH')) {
    exit;
}

class Grownesse_Portfolio_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'grownesse_portfolio';
    }

    public function get_title() {
        return esc_html__('Agency Portfolio Grid', 'grownesse');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return array('grownesse-elements');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            array('label' => esc_html__('Portfolio Items', 'grownesse'))
        );

        $this->add_control(
            'section_tag',
            array(
                'label'   => esc_html__('Section Tag', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('03 unique homepage', 'grownesse'),
            )
        );

        $this->add_control(
            'section_title',
            array(
                'label'   => esc_html__('Section Title', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Creative Homepage Layouts Crafted for Bold First Impressions', 'grownesse'),
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_title',
            array(
                'label'   => esc_html__('Title', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Project Showcase', 'grownesse'),
            )
        );

        $repeater->add_control(
            'item_image',
            array(
                'label'   => esc_html__('Thumbnail', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/682f1c16fb52a2de16585967_Homepage%20One1.webp',
                ),
            )
        );

        $repeater->add_control(
            'item_link',
            array(
                'label'   => esc_html__('Link URL', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => array('url' => '#'),
            )
        );

        $this->add_control(
            'items',
            array(
                'label'       => esc_html__('Items', 'grownesse'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'item_title' => 'Homepage one',
                        'item_image' => array('url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/682f1c16fb52a2de16585967_Homepage%20One1.webp'),
                    ),
                    array(
                        'item_title' => 'Homepage Two',
                        'item_image' => array('url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/680b63901bb0d32eeb838333_Home%20Two.webp'),
                    ),
                    array(
                        'item_title' => 'Homepage Three',
                        'item_image' => array('url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/6826e2d75dcbb5e8463a0da2_Mask%20group%20-%202025-05-16T123117.851.webp'),
                    ),
                ),
                'title_field' => '{{{ item_title }}}',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="landing-home-page-section">
            <div class="small-container">
                <div class="landing-home-main-subheading overflow-hidden">
                    <div class="rt-tag-text rt-chnage-orange">
                        <?php echo esc_html($settings['section_tag']); ?>
                    </div>
                </div>
                <div class="homepage-text-wrapper">
                    <div class="home-page-text-main">
                        <div class="rt-text-style-h5">
                            <?php echo esc_html($settings['section_title']); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="landing-home-container">
                <div class="landing-main-wrapper">
                    <?php foreach ($settings['items'] as $item) :
                        $url = !empty($item['item_link']['url']) ? $item['item_link']['url'] : '#';
                        $img = !empty($item['item_image']['url']) ? $item['item_image']['url'] : '';
                    ?>
                    <a href="<?php echo esc_url($url); ?>" class="landing-page-item w-inline-block">
                        <div class="landing-page-item-image">
                            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($item['item_title']); ?>" class="auto-fit responsive-image-full-width" loading="lazy" />
                            <div class="view-button-wrapper">
                                <div class="landing-view-button">
                                    <div class="rt-tag-text rt-color-white"><?php esc_html_e('View', 'grownesse'); ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="landing-page-item-text">
                            <div class="rt-heading-other-1-4 rt-all-center">
                                <?php echo esc_html($item['item_title']); ?>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
