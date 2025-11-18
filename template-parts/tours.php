<?php
/**
 * Tours section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tours = array(
	array(
		'title' => 'טיול מטפס מושלם',
		'category' => 'adventure',
		'image' => 'tour-adventure.jpg',
		'price' => '₪450',
	),
	array(
		'title' => 'סיור תרבותי בעיר העתיקה',
		'category' => 'cultural',
		'image' => 'tour-cultural.jpg',
		'price' => '₪280',
	),
	array(
		'title' => 'טיול בטבע בגליל',
		'category' => 'nature',
		'image' => 'tour-nature.jpg',
		'price' => '₪200',
	),
	array(
		'title' => 'ספארי הרפתקה בנגב',
		'category' => 'adventure',
		'image' => 'tour-adventure-2.jpg',
		'price' => '₪600',
	),
	array(
		'title' => 'סיור היסטורי',
		'category' => 'cultural',
		'image' => 'tour-cultural-2.jpg',
		'price' => '₪350',
	),
	array(
		'title' => 'טיול בוקר בעדי',
		'category' => 'nature',
		'image' => 'tour-nature-2.jpg',
		'price' => '₪150',
	),
);
?>

<section id="tours" class="tours">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'tours_title' ); ?></h2>
		
		<div class="tour-filters" dir="rtl">
			<button class="tour-filter-btn active" data-filter="all">
				<?php echo esc_heb( 'tours_all' ); ?>
			</button>
			<button class="tour-filter-btn" data-filter="adventure">
				<?php echo esc_heb( 'tours_adventure' ); ?>
			</button>
			<button class="tour-filter-btn" data-filter="cultural">
				<?php echo esc_heb( 'tours_cultural' ); ?>
			</button>
			<button class="tour-filter-btn" data-filter="nature">
				<?php echo esc_heb( 'tours_nature' ); ?>
			</button>
		</div>
		
		<div class="tours-grid">
			<?php foreach ( $tours as $tour ) : ?>
				<div class="tour-card" data-category="<?php echo esc_attr( $tour['category'] ); ?>">
					<img src="<?php echo esc_url( get_placeholder_image( $tour['image'] ) ); ?>" alt="<?php echo esc_attr( $tour['title'] ); ?>">
					<div class="tour-info" dir="rtl">
						<h3><?php echo esc_html( $tour['title'] ); ?></h3>
						<span class="tour-category"><?php echo esc_html( $tour['category'] ); ?></span>
						<div class="tour-price"><?php echo esc_html( $tour['price'] ); ?></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<script type="text/javascript">
(function() {
	const filterButtons = document.querySelectorAll('.tour-filter-btn');
	const tourCards = document.querySelectorAll('.tour-card');
	
	filterButtons.forEach(button => {
		button.addEventListener('click', function() {
			const filter = this.getAttribute('data-filter');
			
			filterButtons.forEach(btn => btn.classList.remove('active'));
			this.classList.add('active');
			
			tourCards.forEach(card => {
				if (filter === 'all') {
					card.style.display = 'block';
				} else {
					card.style.display = card.getAttribute('data-category') === filter ? 'block' : 'none';
				}
			});
		});
	});
})();
</script>
