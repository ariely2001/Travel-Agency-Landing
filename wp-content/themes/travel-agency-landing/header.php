<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header">
    <div class="container">
        <div class="header-inner">
            <div class="site-branding">
                <?php
                if (function_exists('the_custom_logo')) :
                    the_custom_logo();
                endif;
                ?>
                <div class="site-title-wrapper">
                    <?php if (is_front_page() && is_home()) : ?>
                        <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
                    <?php else : ?>
                        <p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
                    <?php endif; ?>
                    <?php
                    $travel_agency_landing_description = get_bloginfo('description', 'display');
                    if ($travel_agency_landing_description || is_customize_preview()) :
                        ?>
                        <p class="site-description"><?php echo $travel_agency_landing_description; ?></p>
                    <?php endif; ?>
                </div>
            </div><!-- .site-branding -->

            <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e('Primary Menu', 'travel-agency-landing'); ?>">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                    <span class="menu-toggle-icon"><?php esc_html_e('Menu', 'travel-agency-landing'); ?></span>
                </button>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'primary-menu',
                    'container'      => 'div',
                    'container_class' => 'primary-menu-container',
                    'fallback_cb'    => 'travel_agency_landing_fallback_menu',
                ));
                ?>
            </nav><!-- #site-navigation -->
        </div><!-- .header-inner -->
    </div><!-- .container -->
</header><!-- #masthead -->

<main id="primary" class="site-main">
    <div class="container">