<?php
/**
 * Testimonials section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$testimonials = array(
	array(
		'name' => 'דוד כהן',
		'role' => 'עסקי',
		'text' => 'טיול מדהים! השירות היה מעולה והמחיר הוא הטוב ביותר בשוק.',
		'image' => 'testimonial-1.jpg',
		'rating' => '★★★★★',
	),
	array(
		'name' => 'שרה לוי',
		'role' => 'משפחה',
		'text' => 'התחברנו לטיול כל המשפחה. הילדים היו שמחים כל הזמן.',
		'image' => 'testimonial-2.jpg',
		'rating' => '★★★★★',
	),
	array(
		'name' => 'יוחנן משה',
		'role' => 'זוג',
		'text' => 'זה היה טיול רומנטי מושלם. תודה לצוות על ההכנות המעולות.',
		'image' => 'testimonial-3.jpg',
		'rating' => '★★★★☆',
	),
);
?>

<section id="testimonials" class="testimonials">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'testimonials_title' ); ?></h2>
		
		<div class="testimonials-grid">
			<?php foreach ( $testimonials as $testimonial ) : ?>
				<div class="testimonial-card" dir="rtl">
					<div class="testimonial-rating"><?php echo esc_html( $testimonial['rating'] ); ?></div>
					<p class="testimonial-text"><?php echo esc_html( $testimonial['text'] ); ?></p>
					<div class="testimonial-author">
						<img src="<?php echo esc_url( get_placeholder_image( $testimonial['image'] ) ); ?>" alt="<?php echo esc_attr( $testimonial['name'] ); ?>">
						<div class="author-info">
							<strong><?php echo esc_html( $testimonial['name'] ); ?></strong>
							<span><?php echo esc_html( $testimonial['role'] ); ?></span>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
