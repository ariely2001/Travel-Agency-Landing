<?php
/**
 * Contact form section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section id="contact" class="contact-form-section">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'contact_title' ); ?></h2>
		
		<form class="contact-form" method="POST" data-webhook="contact-form" dir="rtl">
			<div class="form-row">
				<div class="form-group">
					<label for="contact-name"><?php echo esc_heb( 'contact_name' ); ?></label>
					<input 
						type="text" 
						id="contact-name"
						name="contact_name" 
						placeholder="<?php echo esc_attr( esc_heb( 'contact_name' ) ); ?>"
						required
					>
				</div>
				
				<div class="form-group">
					<label for="contact-email"><?php echo esc_heb( 'contact_email' ); ?></label>
					<input 
						type="email" 
						id="contact-email"
						name="contact_email" 
						placeholder="<?php echo esc_attr( esc_heb( 'contact_email' ) ); ?>"
						required
					>
				</div>
			</div>
			
			<div class="form-row">
				<div class="form-group">
					<label for="contact-phone"><?php echo esc_heb( 'contact_phone' ); ?></label>
					<input 
						type="tel" 
						id="contact-phone"
						name="contact_phone" 
						placeholder="<?php echo esc_attr( esc_heb( 'contact_phone' ) ); ?>"
						required
					>
				</div>
			</div>
			
			<div class="form-group">
				<label for="contact-message"><?php echo esc_heb( 'contact_message' ); ?></label>
				<textarea 
					id="contact-message"
					name="contact_message" 
					placeholder="<?php echo esc_attr( esc_heb( 'contact_message' ) ); ?>"
					rows="5"
					required
				></textarea>
			</div>
			
			<button type="submit" class="btn btn-primary"><?php echo esc_heb( 'contact_button' ); ?></button>
		</form>
	</div>
</section>
