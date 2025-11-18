<?php
/**
 * Booking steps section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section id="booking-steps" class="booking-steps">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'booking_title' ); ?></h2>
		
		<div class="steps-grid" dir="rtl">
			<div class="step-card">
				<div class="step-number">1</div>
				<img src="<?php echo esc_url( get_placeholder_image( 'step-1.png' ) ); ?>" alt="">
				<h3><?php echo esc_heb( 'step_1_title' ); ?></h3>
				<p><?php echo esc_heb( 'step_1_desc' ); ?></p>
			</div>
			
			<div class="step-card">
				<div class="step-number">2</div>
				<img src="<?php echo esc_url( get_placeholder_image( 'step-2.png' ) ); ?>" alt="">
				<h3><?php echo esc_heb( 'step_2_title' ); ?></h3>
				<p><?php echo esc_heb( 'step_2_desc' ); ?></p>
			</div>
			
			<div class="step-card">
				<div class="step-number">3</div>
				<img src="<?php echo esc_url( get_placeholder_image( 'step-3.png' ) ); ?>" alt="">
				<h3><?php echo esc_heb( 'step_3_title' ); ?></h3>
				<p><?php echo esc_heb( 'step_3_desc' ); ?></p>
			</div>
			
			<div class="step-card">
				<div class="step-number">4</div>
				<img src="<?php echo esc_url( get_placeholder_image( 'step-4.png' ) ); ?>" alt="">
				<h3><?php echo esc_heb( 'step_4_title' ); ?></h3>
				<p><?php echo esc_heb( 'step_4_desc' ); ?></p>
			</div>
		</div>
	</div>
</section>
