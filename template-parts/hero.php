<?php
/**
 * Hero section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="hero" style="background-image: url('<?php echo esc_url( get_placeholder_image( 'hero-bg.jpg' ) ); ?>');">
	<div class="hero-overlay">
		<div class="hero-content">
			<nav class="hero-menu" dir="rtl">
				<ul>
					<li><a href="#advantages"><?php echo esc_heb( 'hero_cta_secondary' ); ?></a></li>
					<li><a href="#destinations">יעדים</a></li>
					<li><a href="#tours">סיורים</a></li>
					<li><a href="#contact">צור קשר</a></li>
				</ul>
			</nav>
			
			<div class="hero-text" dir="rtl">
				<h1 class="hero-title"><?php echo esc_heb( 'hero_title' ); ?></h1>
				<p class="hero-subtitle"><?php echo esc_heb( 'hero_subtitle' ); ?></p>
			</div>
			
			<div class="hero-ctas">
				<button class="btn btn-primary" onclick="document.getElementById('quick-search').scrollIntoView({ behavior: 'smooth' });">
					<?php echo esc_heb( 'hero_cta_primary' ); ?>
				</button>
				<button class="btn btn-secondary" onclick="document.getElementById('contact').scrollIntoView({ behavior: 'smooth' });">
					<?php echo esc_heb( 'hero_cta_secondary' ); ?>
				</button>
			</div>
		</div>
	</div>
</section>
