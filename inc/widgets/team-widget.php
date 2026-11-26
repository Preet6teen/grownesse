<?php
/**
 * Elementor Custom Team Grid Widget
 *
 * @package Grownesse
 */

if (!defined('ABSPATH')) {
    exit;
}

class Grownesse_Team_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'grownesse_team';
    }

    public function get_title() {
        return esc_html__('Agency Team Grid', 'grownesse');
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return array('grownesse-elements');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            array('label' => esc_html__('Team Members', 'grownesse'))
        );

        $this->add_control(
            'tag',
            array(
                'label'   => esc_html__('Eyebrow', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Our Creative Minds', 'grownesse'),
            )
        );

        $this->add_control(
            'title',
            array(
                'label'   => esc_html__('Section Heading', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Meet the Team Shaping Modern Digital Experiences', 'grownesse'),
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'name',
            array(
                'label'   => esc_html__('Member Name', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Riley Knox',
            )
        );

        $repeater->add_control(
            'role',
            array(
                'label'   => esc_html__('Role / Title', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Lead Art Director',
            )
        );

        $repeater->add_control(
            'photo',
            array(
                'label'   => esc_html__('Photo', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/680f620315afe0c285665289_Mask%20group%20-%202025-04-28T163939.128.webp',
                ),
            )
        );

        $repeater->add_control(
            'link',
            array(
                'label'   => esc_html__('Profile Link', 'grownesse'),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => array('url' => '#'),
            )
        );

        $this->add_control(
            'members',
            array(
                'label'       => esc_html__('Members', 'grownesse'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'name' => 'Riley Knox',
                        'role' => 'Lead Art Director',
                        'photo' => array('url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/680f620315afe0c285665289_Mask%20group%20-%202025-04-28T163939.128.webp'),
                    ),
                    array(
                        'name' => 'Ethan Brooks',
                        'role' => 'Principal UX Strategist',
                        'photo' => array('url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/67ff350357bf51cc45c3d133_img%20-%202025-04-16T101121.941.webp'),
                    ),
                    array(
                        'name' => 'Joseph Carroll',
                        'role' => 'Creative Technologist',
                        'photo' => array('url' => 'https://cdn.prod.website-files.com/67a1ba0a889270647730e779/680f617799b70cb8ce85d284_Mask%20group%20-%202025-04-28T163710.048.webp'),
                    ),
                ),
                'title_field' => '{{{ name }}}',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="rt-home-team" style="padding: 100px 0;">
            <div class="rt-container-xl">
                <div style="margin-bottom: 50px; text-align: center;">
                    <div class="rt-tag-text rt-chnage-orange" style="margin-bottom: 15px;">
                        <?php echo esc_html($settings['tag']); ?>
                    </div>
                    <h2 class="rt-text-style-h4 rt-color-white" style="max-width: 800px; margin: 0 auto;">
                        <?php echo esc_html($settings['title']); ?>
                    </h2>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                    <?php foreach ($settings['members'] as $m) :
                        $img = !empty($m['photo']['url']) ? $m['photo']['url'] : '';
                        $url = !empty($m['link']['url']) ? $m['link']['url'] : '#';
                    ?>
                    <div class="rt-team-card" style="border: 1px solid var(--dark-bg-linr-color, #323232); border-radius: 16px; overflow: hidden; background: #181927;">
                        <div style="height: 340px; overflow: hidden;">
                            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($m['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;" loading="lazy" />
                        </div>
                        <div style="padding: 24px; text-align: center;">
                            <h3 style="color: #fff; font-size: 22px; margin: 0 0 6px;">
                                <a href="<?php echo esc_url($url); ?>" style="color: #fff; text-decoration: none;">
                                    <?php echo esc_html($m['name']); ?>
                                </a>
                            </h3>
                            <div style="color: #ffebd7; font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <?php echo esc_html($m['role']); ?>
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
