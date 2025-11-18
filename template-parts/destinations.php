<?php
/**
 * Destinations grid template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$destinations = array(
	array(
		'name' => 'ירושלים',
		'image' => 'destination-jerusalem.jpg',
		'description' => 'העיר הקדושה',
	),
	array(
		'name' => 'תל אביב',
		'image' => 'destination-telaviv.jpg',
		'description' => 'העיר שלא תישנה',
	),
	array(
		'name' => 'מכתם',
		'image' => 'destination-maktesh.jpg',
		'description' => 'תופעות טבע מדהימות',
	),
	array(
		'name' => 'גליל',
		'image' => 'destination-galil.jpg',
		'description' => 'נוף טבעי יפה',
	),
	array(
		'name' => 'נגב',
		'image' => 'destination-negev.jpg',
		'description' => 'המדבר החם',
	),
	array(
		'name' => 'מת המלח',
		'image' => 'destination-dead-sea.jpg',
		'description' => 'הנקודה הנמוכה בעולם',
	),
);
?>

<section id="destinations" class="destinations">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'destinations_title' ); ?></h2>
		
		<div class="destinations-grid">
			<?php foreach ( $destinations as $destination ) : ?>
				<div class="destination-card">
					<img src="<?php echo esc_url( get_placeholder_image( $destination['image'] ) ); ?>" alt="<?php echo esc_attr( $destination['name'] ); ?>">
					<div class="destination-overlay" dir="rtl">
						<h3><?php echo esc_html( $destination['name'] ); ?></h3>
						<p><?php echo esc_html( $destination['description'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
