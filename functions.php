<?php

/**
 * Theme Setup
 */
function webhook_forms_theme_setup() {
    // Load theme textdomain
    load_theme_textdomain('webhook-forms', get_template_directory() . '/languages');
    
    // Add theme support
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'webhook_forms_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function webhook_forms_enqueue_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style('webhook-forms-style', get_stylesheet_uri());
    
    // Enqueue forms JavaScript
    wp_enqueue_script(
        'webhook-forms-script',
        get_template_directory_uri() . '/assets/js/forms.js',
        array('jquery'),
        '1.0.0',
        true
    );
    
    // Localize script with fallback messages and webhook URLs
    wp_localize_script('webhook-forms-script', 'webhookForms', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('webhook_forms_nonce'),
        'messages' => array(
            'success' => __('Thank you! Your submission has been received.', 'webhook-forms'),
            'error' => __('Sorry, there was an error submitting your form. Please try again.', 'webhook-forms'),
            'validation' => __('Please fill in all required fields correctly.', 'webhook-forms'),
        ),
        'webhooks' => array(
            'quick_search' => get_theme_mod('quick_search_webhook_url', ''),
            'flight_finder' => get_theme_mod('flight_finder_webhook_url', ''),
            'hotel_tour_filters' => get_theme_mod('hotel_tour_filters_webhook_url', ''),
            'contact_form' => get_theme_mod('contact_form_webhook_url', ''),
        ),
    ));
}
add_action('wp_enqueue_scripts', 'webhook_forms_enqueue_scripts');

/**
 * Customizer Settings
 */
function webhook_forms_customize_register($wp_customize) {
    
    // Webhook Forms Section
    $wp_customize->add_section('webhook_forms_section', array(
        'title' => __('Webhook Forms', 'webhook-forms'),
        'description' => __('Configure webhook endpoints for form submissions', 'webhook-forms'),
        'priority' => 30,
    ));
    
    // Quick Search Webhook URL
    $wp_customize->add_setting('quick_search_webhook_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'refresh',
    ));
    
    $wp_customize->add_control('quick_search_webhook_url', array(
        'label' => __('Quick Search Webhook URL', 'webhook-forms'),
        'description' => __('n8n webhook endpoint for quick search form', 'webhook-forms'),
        'section' => 'webhook_forms_section',
        'type' => 'url',
    ));
    
    // Flight Finder Webhook URL
    $wp_customize->add_setting('flight_finder_webhook_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'refresh',
    ));
    
    $wp_customize->add_control('flight_finder_webhook_url', array(
        'label' => __('Flight Finder Webhook URL', 'webhook-forms'),
        'description' => __('n8n webhook endpoint for flight finder form', 'webhook-forms'),
        'section' => 'webhook_forms_section',
        'type' => 'url',
    ));
    
    // Hotel/Tour Filters Webhook URL
    $wp_customize->add_setting('hotel_tour_filters_webhook_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'refresh',
    ));
    
    $wp_customize->add_control('hotel_tour_filters_webhook_url', array(
        'label' => __('Hotel/Tour Filters Webhook URL', 'webhook-forms'),
        'description' => __('n8n webhook endpoint for hotel/tour filters form', 'webhook-forms'),
        'section' => 'webhook_forms_section',
        'type' => 'url',
    ));
    
    // Contact Form Webhook URL
    $wp_customize->add_setting('contact_form_webhook_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport' => 'refresh',
    ));
    
    $wp_customize->add_control('contact_form_webhook_url', array(
        'label' => __('Contact Form Webhook URL', 'webhook-forms'),
        'description' => __('n8n webhook endpoint for contact form', 'webhook-forms'),
        'section' => 'webhook_forms_section',
        'type' => 'url',
    ));
}
add_action('customize_register', 'webhook_forms_customize_register');

/**
 * Register Menu
 */
function webhook_forms_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'webhook-forms'),
    ));
}
add_action('init', 'webhook_forms_register_menus');

/**
 * Sidebar Widget Area
 */
function webhook_forms_widgets_init() {
    register_sidebar(array(
        'name' => __('Primary Sidebar', 'webhook-forms'),
        'id' => 'sidebar-1',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'webhook_forms_widgets_init');

/**
 * AJAX Handler for Form Submissions (Fallback)
 */
function webhook_forms_ajax_handler() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'webhook_forms_nonce')) {
        wp_die('Security check failed');
    }
    
    $form_type = sanitize_text_field($_POST['form_type']);
    $webhook_url = get_theme_mod($form_type . '_webhook_url', '');
    
    if (empty($webhook_url)) {
        wp_send_json_error(array(
            'message' => __('Webhook URL not configured', 'webhook-forms')
        ));
    }
    
    // Prepare form data
    $form_data = array();
    foreach ($_POST as $key => $value) {
        if ($key !== 'action' && $key !== 'nonce' && $key !== 'form_type') {
            $form_data[$key] = sanitize_text_field($value);
        }
    }
    
    // Send to webhook
    $response = wp_remote_post($webhook_url, array(
        'method' => 'POST',
        'headers' => array(
            'Content-Type' => 'application/json; charset=utf-8',
        ),
        'body' => json_encode($form_data),
        'timeout' => 15,
    ));
    
    if (is_wp_error($response)) {
        wp_send_json_error(array(
            'message' => $response->get_error_message()
        ));
    }
    
    $response_code = wp_remote_retrieve_response_code($response);
    $response_body = wp_remote_retrieve_body($response);
    
    if ($response_code >= 200 && $response_code < 300) {
        wp_send_json_success(array(
            'message' => __('Form submitted successfully!', 'webhook-forms'),
            'data' => json_decode($response_body, true)
        ));
    } else {
        wp_send_json_error(array(
            'message' => __('Webhook submission failed', 'webhook-forms')
        ));
    }
}
add_action('wp_ajax_webhook_forms_submit', 'webhook_forms_ajax_handler');
add_action('wp_ajax_nopriv_webhook_forms_submit', 'webhook_forms_ajax_handler');