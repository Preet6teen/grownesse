<?php
/**
 * Grownesse Theme Functions and Definitions
 *
 * @package Grownesse
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

define('GROWNESSE_VERSION', '1.0.0');
define('GROWNESSE_DIR', get_template_directory());
define('GROWNESSE_URI', get_template_directory_uri());

/**
 * 1. Theme Setup
 */
function grownesse_theme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // Register Navigation Menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'grownesse'),
        'mega'    => esc_html__('Mega Menu', 'grownesse'),
        'footer'  => esc_html__('Footer Menu', 'grownesse'),
    ));

    // HTML5 markup support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Custom Logo
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Gutenberg Alignment
    add_theme_support('align-wide');
}
add_action('after_setup_theme', 'grownesse_theme_setup');

/**
 * 2. Enqueue Scripts and Styles
 */
function grownesse_enqueue_scripts() {
    // Google Fonts: Anton & Playfair Display
    wp_enqueue_style(
        'grownesse-google-fonts',
        'https://fonts.googleapis.com/css2?family=Anton&family=Noto+Sans+Glagolitic&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap',
        array(),
        null
    );

    // Main Grownesse Design System & Layout Stylesheet
    wp_enqueue_style(
        'grownesse-main-css',
        GROWNESSE_URI . '/css/grownesse.css',
        array(),
        GROWNESSE_VERSION
    );

    // WordPress Theme Root Stylesheet
    wp_enqueue_style(
        'grownesse-theme-style',
        get_stylesheet_uri(),
        array('grownesse-main-css'),
        GROWNESSE_VERSION
    );

    // jQuery (bundled with WP)
    wp_enqueue_script('jquery');

    // Webflow Interactions Runtime Bundle
    wp_enqueue_script(
        'grownesse-webflow-bundle',
        GROWNESSE_URI . '/js/webflow.bundle.js',
        array('jquery'),
        GROWNESSE_VERSION,
        true
    );

    // Grownesse Main Interactive Controller (Mega Menu, Drawer, Accordions, Hover)
    wp_enqueue_script(
        'grownesse-main-js',
        GROWNESSE_URI . '/js/main.js',
        array('jquery', 'grownesse-webflow-bundle'),
        GROWNESSE_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'grownesse_enqueue_scripts');

/**
 * 3. Custom Post Types for Portfolio, Team, and Services
 */
function grownesse_register_custom_post_types() {
    // Portfolio
    register_post_type('grownesse_portfolio', array(
        'labels' => array(
            'name'          => esc_html__('Portfolios', 'grownesse'),
            'singular_name' => esc_html__('Portfolio Project', 'grownesse'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'portfolio-details'),
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-portfolio',
        'show_in_rest' => true,
    ));

    // Team
    register_post_type('grownesse_team', array(
        'labels' => array(
            'name'          => esc_html__('Team Members', 'grownesse'),
            'singular_name' => esc_html__('Team Member', 'grownesse'),
        ),
        'public'       => true,
        'has_archive'  => false,
        'rewrite'      => array('slug' => 'team-details'),
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-groups',
        'show_in_rest' => true,
    ));

    // Services
    register_post_type('grownesse_service', array(
        'labels' => array(
            'name'          => esc_html__('Services', 'grownesse'),
            'singular_name' => esc_html__('Service', 'grownesse'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'service-details'),
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-admin-tools',
        'show_in_rest' => true,
    ));
}
add_action('init', 'grownesse_register_custom_post_types');

/**
 * 4. Elementor Custom Category and Widgets Integration
 */
if (file_exists(GROWNESSE_DIR . '/inc/elementor-widgets.php')) {
    require_once GROWNESSE_DIR . '/inc/elementor-widgets.php';
}
