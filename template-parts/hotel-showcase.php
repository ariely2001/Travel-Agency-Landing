<?php
/**
 * Hotel showcase section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hotels = array(
	array(
		'name' => 'מלון לחמישה כוכבים',
		'image' => 'hotel-luxury.jpg',
		'rating' => '★★★★★',
		'price' => '₪500',
	),
	array(
		'name' => 'מלון בוטיק',
		'image' => 'hotel-boutique.jpg',
		'rating' => '★★★★☆',
		'price' => '₪300',
	),
	array(
		'name' => 'מלון מודרני',
		'image' => 'hotel-modern.jpg',
		'rating' => '★★★★☆',
		'price' => '₪350',
	),
);
?>

<section id="hotels" class="hotel-showcase">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'hotel_title' ); ?></h2>
		
		<div class="hotels-grid">
			<?php foreach ( $hotels as $hotel ) : ?>
				<div class="hotel-card">
					<img src="<?php echo esc_url( get_placeholder_image( $hotel['image'] ) ); ?>" alt="<?php echo esc_attr( $hotel['name'] ); ?>">
					<div class="hotel-info" dir="rtl">
						<h3><?php echo esc_html( $hotel['name'] ); ?></h3>
						<div class="hotel-rating"><?php echo esc_html( $hotel['rating'] ); ?></div>
						<div class="hotel-price"><?php echo esc_html( $hotel['price'] ); ?> ללילה</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		
		<div class="hotel-search-wrapper">
			<h3 class="subsection-title" dir="rtl"><?php echo esc_heb( 'hotel_search_title' ); ?></h3>
			
			<form class="hotel-form" method="GET" data-webhook="hotel-search" dir="rtl">
				<div class="form-row">
					<div class="form-group">
						<label for="hotel-location"><?php echo esc_heb( 'hotel_location' ); ?></label>
						<input 
							type="text" 
							id="hotel-location"
							name="hotel_location" 
							placeholder="<?php echo esc_attr( esc_heb( 'hotel_location' ) ); ?>"
							required
						>
					</div>
					
					<div class="form-group">
						<label for="hotel-checkin"><?php echo esc_heb( 'hotel_checkin' ); ?></label>
						<input 
							type="date" 
							id="hotel-checkin"
							name="hotel_checkin" 
							required
						>
					</div>
					
					<div class="form-group">
						<label for="hotel-checkout"><?php echo esc_heb( 'hotel_checkout' ); ?></label>
						<input 
							type="date" 
							id="hotel-checkout"
							name="hotel_checkout" 
							required
						>
					</div>
					
					<div class="form-group">
						<label for="hotel-guests"><?php echo esc_heb( 'hotel_guests' ); ?></label>
						<select id="hotel-guests" name="hotel_guests" required>
							<option value="1">1</option>
							<option value="2" selected>2</option>
							<option value="3">3</option>
							<option value="4">4</option>
							<option value="5+">5+</option>
						</select>
					</div>
				</div>
				
				<button type="submit" class="btn btn-primary"><?php echo esc_heb( 'hotel_button' ); ?></button>
			</form>
		</div>
	</div>
</section>
