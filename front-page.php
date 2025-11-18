<?php
/**
 * Front Page Template
 * 
 * This template displays the landing page with Hebrew RTL layout
 * 
 * @package TravelTheme
 */

get_header();

// Include helpers
require_once get_template_directory() . '/includes/helpers.php';
?>

<!DOCTYPE html>
<html dir="rtl" lang="he">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php bloginfo( 'name' ); ?> - <?php bloginfo( 'description' ); ?></title>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<!-- Hero Section with Menu and CTAs -->
	<?php get_template_part( 'template-parts/hero' ); ?>

	<!-- Quick Search Form -->
	<?php get_template_part( 'template-parts/quick-search' ); ?>

	<!-- Advantages Section -->
	<?php get_template_part( 'template-parts/advantages' ); ?>

	<!-- Destinations Grid -->
	<?php get_template_part( 'template-parts/destinations' ); ?>

	<!-- Flight Search Form -->
	<?php get_template_part( 'template-parts/flight-search' ); ?>

	<!-- Hotel Showcase with Filters -->
	<?php get_template_part( 'template-parts/hotel-showcase' ); ?>

	<!-- Tours with Category Toggles -->
	<?php get_template_part( 'template-parts/tours' ); ?>

	<!-- Promotions Section -->
	<?php get_template_part( 'template-parts/promotions' ); ?>

	<!-- Booking Steps -->
	<?php get_template_part( 'template-parts/booking-steps' ); ?>

	<!-- Testimonials -->
	<?php get_template_part( 'template-parts/testimonials' ); ?>

	<!-- Partners -->
	<?php get_template_part( 'template-parts/partners' ); ?>

	<!-- FAQ Accordion -->
	<?php get_template_part( 'template-parts/faq' ); ?>

	<!-- Contact Form -->
	<?php get_template_part( 'template-parts/contact-form' ); ?>

	<!-- Footer Content -->
	<?php get_template_part( 'template-parts/footer' ); ?>

	<?php wp_footer(); ?>
</body>
</html>

<?php get_footer();
