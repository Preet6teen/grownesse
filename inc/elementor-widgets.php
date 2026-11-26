<?php
/**
 * Elementor Custom Widgets Manager
 *
 * @package Grownesse
 */

if (!defined('ABSPATH')) {
    exit;
}

class Grownesse_Elementor_Widgets {

    private static $instance = null;

    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        add_action('elementor/elements/categories_registered', array($this, 'register_categories'));
        add_action('elementor/widgets/register', array($this, 'register_widgets'));
    }

    /**
     * Register Grownesse Category
     */
    public function register_categories($elements_manager) {
        $elements_manager->add_category(
            'grownesse-elements',
            array(
                'title' => esc_html__('Grownesse Elements', 'grownesse'),
                'icon'  => 'fa fa-plug',
            )
        );
    }

    /**
     * Register Custom Widgets
     */
    public function register_widgets($widgets_manager) {
        require_once GROWNESSE_DIR . '/inc/widgets/hero-widget.php';
        require_once GROWNESSE_DIR . '/inc/widgets/portfolio-widget.php';
        require_once GROWNESSE_DIR . '/inc/widgets/services-widget.php';
        require_once GROWNESSE_DIR . '/inc/widgets/team-widget.php';
        require_once GROWNESSE_DIR . '/inc/widgets/testimonials-widget.php';

        $widgets_manager->register(new \Grownesse_Hero_Widget());
        $widgets_manager->register(new \Grownesse_Portfolio_Widget());
        $widgets_manager->register(new \Grownesse_Services_Widget());
        $widgets_manager->register(new \Grownesse_Team_Widget());
        $widgets_manager->register(new \Grownesse_Testimonials_Widget());
    }
}

// Hook into Elementor
add_action('init', function () {
    if (did_action('elementor/loaded')) {
        Grownesse_Elementor_Widgets::instance();
    }
});
