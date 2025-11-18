<?php
/**
 * The template for displaying the front page
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @package Travel_Agency_Landing
 */

get_header(); ?>

<div class="front-page-content">
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title"><?php esc_html_e('Discover Your Next Adventure', 'travel-agency-landing'); ?></h1>
            <p class="hero-subtitle"><?php esc_html_e('Explore amazing destinations around the world with our expert travel guides', 'travel-agency-landing'); ?></p>
            <div class="hero-buttons">
                <a href="#" class="btn btn-primary"><?php esc_html_e('Explore Destinations', 'travel-agency-landing'); ?></a>
                <a href="#" class="btn btn-secondary"><?php esc_html_e('Contact Us', 'travel-agency-landing'); ?></a>
            </div>
        </div>
    </section><!-- .hero-section -->

    <section class="destinations-section">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Popular Destinations', 'travel-agency-landing'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Handpicked destinations for your perfect getaway', 'travel-agency-landing'); ?></p>
        </div>
        <div class="destinations-grid">
            <div class="destination-card">
                <div class="destination-image">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/destination-placeholder.jpg" alt="<?php esc_attr_e('Destination', 'travel-agency-landing'); ?>">
                </div>
                <div class="destination-content">
                    <h3><?php esc_html_e('Tropical Paradise', 'travel-agency-landing'); ?></h3>
                    <p><?php esc_html_e('Experience pristine beaches and crystal-clear waters', 'travel-agency-landing'); ?></p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-image">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/destination-placeholder.jpg" alt="<?php esc_attr_e('Destination', 'travel-agency-landing'); ?>">
                </div>
                <div class="destination-content">
                    <h3><?php esc_html_e('Mountain Adventure', 'travel-agency-landing'); ?></h3>
                    <p><?php esc_html_e('Conquer breathtaking peaks and explore nature', 'travel-agency-landing'); ?></p>
                </div>
            </div>
            <div class="destination-card">
                <div class="destination-image">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/destination-placeholder.jpg" alt="<?php esc_attr_e('Destination', 'travel-agency-landing'); ?>">
                </div>
                <div class="destination-content">
                    <h3><?php esc_html_e('City Explorer', 'travel-agency-landing'); ?></h3>
                    <p><?php esc_html_e('Discover vibrant cities and cultural experiences', 'travel-agency-landing'); ?></p>
                </div>
            </div>
        </div>
    </section><!-- .destinations-section -->

    <section class="services-section">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Our Services', 'travel-agency-landing'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Everything you need for your perfect trip', 'travel-agency-landing'); ?></p>
        </div>
        <div class="services-grid">
            <div class="service-item">
                <h3><?php esc_html_e('Flight Booking', 'travel-agency-landing'); ?></h3>
                <p><?php esc_html_e('Best deals on flights to destinations worldwide', 'travel-agency-landing'); ?></p>
            </div>
            <div class="service-item">
                <h3><?php esc_html_e('Hotel Reservations', 'travel-agency-landing'); ?></h3>
                <p><?php esc_html_e('Comfortable accommodations at great prices', 'travel-agency-landing'); ?></p>
            </div>
            <div class="service-item">
                <h3><?php esc_html_e('Tour Packages', 'travel-agency-landing'); ?></h3>
                <p><?php esc_html_e('All-inclusive packages for hassle-free travel', 'travel-agency-landing'); ?></p>
            </div>
            <div class="service-item">
                <h3><?php esc_html_e('Travel Insurance', 'travel-agency-landing'); ?></h3>
                <p><?php esc_html_e('Comprehensive coverage for peace of mind', 'travel-agency-landing'); ?></p>
            </div>
        </div>
    </section><!-- .services-section -->

    <section class="contact-section">
        <div class="section-header">
            <h2 class="section-title"><?php esc_html_e('Get in Touch', 'travel-agency-landing'); ?></h2>
            <p class="section-subtitle"><?php esc_html_e('Ready to start your journey? Contact us today!', 'travel-agency-landing'); ?></p>
        </div>
        <div class="contact-content">
            <div class="contact-info">
                <div class="contact-item">
                    <h3><?php esc_html_e('Email', 'travel-agency-landing'); ?></h3>
                    <p><?php echo esc_html(get_option('admin_email')); ?></p>
                </div>
                <div class="contact-item">
                    <h3><?php esc_html_e('Phone', 'travel-agency-landing'); ?></h3>
                    <p>+1 (555) 123-4567</p>
                </div>
                <div class="contact-item">
                    <h3><?php esc_html_e('Address', 'travel-agency-landing'); ?></h3>
                    <p><?php esc_html_e('123 Travel Street, Adventure City, AC 12345', 'travel-agency-landing'); ?></p>
                </div>
            </div>
            <div class="contact-form">
                <p><?php esc_html_e('Contact form will be displayed here', 'travel-agency-landing'); ?></p>
            </div>
        </div>
    </section><!-- .contact-section -->
</div><!-- .front-page-content -->

<?php get_footer(); ?>