<?php
/**
 * Advantages section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section id="advantages" class="advantages">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'advantages_title' ); ?></h2>
		
		<div class="advantages-grid">
			<div class="advantage-card">
				<img src="<?php echo esc_url( get_placeholder_image( 'advantage-1.png' ) ); ?>" alt="<?php echo esc_attr( esc_heb( 'advantage_1_title' ) ); ?>">
				<h3 dir="rtl"><?php echo esc_heb( 'advantage_1_title' ); ?></h3>
				<p dir="rtl"><?php echo esc_heb( 'advantage_1_desc' ); ?></p>
			</div>
			
			<div class="advantage-card">
				<img src="<?php echo esc_url( get_placeholder_image( 'advantage-2.png' ) ); ?>" alt="<?php echo esc_attr( esc_heb( 'advantage_2_title' ) ); ?>">
				<h3 dir="rtl"><?php echo esc_heb( 'advantage_2_title' ); ?></h3>
				<p dir="rtl"><?php echo esc_heb( 'advantage_2_desc' ); ?></p>
			</div>
			
			<div class="advantage-card">
				<img src="<?php echo esc_url( get_placeholder_image( 'advantage-3.png' ) ); ?>" alt="<?php echo esc_attr( esc_heb( 'advantage_3_title' ) ); ?>">
				<h3 dir="rtl"><?php echo esc_heb( 'advantage_3_title' ); ?></h3>
				<p dir="rtl"><?php echo esc_heb( 'advantage_3_desc' ); ?></p>
			</div>
			
			<div class="advantage-card">
				<img src="<?php echo esc_url( get_placeholder_image( 'advantage-4.png' ) ); ?>" alt="<?php echo esc_attr( esc_heb( 'advantage_4_title' ) ); ?>">
				<h3 dir="rtl"><?php echo esc_heb( 'advantage_4_title' ); ?></h3>
				<p dir="rtl"><?php echo esc_heb( 'advantage_4_desc' ); ?></p>
			</div>
		</div>
	</div>
</section>
