<?php
/**
 * Flight search section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section id="flights" class="flight-search">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'flight_title' ); ?></h2>
		
		<form class="flight-form" method="GET" data-webhook="flight-search" dir="rtl">
			<div class="form-row">
				<div class="form-group">
					<label for="flight-from"><?php echo esc_heb( 'flight_from' ); ?></label>
					<input 
						type="text" 
						id="flight-from"
						name="flight_from" 
						placeholder="<?php echo esc_attr( esc_heb( 'flight_from' ) ); ?>"
						required
					>
				</div>
				
				<div class="form-group">
					<label for="flight-to"><?php echo esc_heb( 'flight_to' ); ?></label>
					<input 
						type="text" 
						id="flight-to"
						name="flight_to" 
						placeholder="<?php echo esc_attr( esc_heb( 'flight_to' ) ); ?>"
						required
					>
				</div>
				
				<div class="form-group">
					<label for="flight-date"><?php echo esc_heb( 'flight_date' ); ?></label>
					<input 
						type="date" 
						id="flight-date"
						name="flight_date" 
						required
					>
				</div>
			</div>
			
			<button type="submit" class="btn btn-primary"><?php echo esc_heb( 'flight_button' ); ?></button>
		</form>
	</div>
</section>
