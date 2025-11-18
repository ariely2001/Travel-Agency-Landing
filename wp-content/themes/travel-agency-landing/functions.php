<?php
/**
 * Travel Agency Landing Theme Functions
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Include template tags
require get_template_directory() . '/template-tags.php';

/**
 * Theme Setup
 */
function travel_agency_landing_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    
    // Enable support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Enable support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    
    // Set up the WordPress core custom background feature
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    ));
    
    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'travel-agency-landing'),
        'footer'  => esc_html__('Footer Menu', 'travel-agency-landing'),
    ));
}
add_action('after_setup_theme', 'travel_agency_landing_setup');

/**
 * Enqueue scripts and styles
 */
function travel_agency_landing_scripts() {
    // Main stylesheet
    wp_enqueue_style(
        'travel-agency-landing-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
    
    // Additional main CSS from assets
    wp_enqueue_style(
        'travel-agency-landing-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('travel-agency-landing-style'),
        wp_get_theme()->get('Version')
    );
    
    // RTL stylesheet
    if (is_rtl()) {
        wp_enqueue_style(
            'travel-agency-landing-rtl',
            get_template_directory_uri() . '/assets/css/rtl.css',
            array('travel-agency-landing-main'),
            wp_get_theme()->get('Version')
        );
    }
    
    // Main JavaScript file
    wp_enqueue_script(
        'travel-agency-landing-navigation',
        get_template_directory_uri() . '/assets/js/navigation.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'travel_agency_landing_scripts');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet
 */
function travel_agency_landing_content_width() {
    $GLOBALS['content_width'] = apply_filters('travel_agency_landing_content_width', 1200);
}
add_action('after_setup_theme', 'travel_agency_landing_content_width', 0);

/**
 * Customizer additions
 */
function travel_agency_landing_customize_register($wp_customize) {
    // Add customizer options here if needed
}
add_action('customize_register', 'travel_agency_landing_customize_register');