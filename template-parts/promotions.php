<?php
/**
 * Promotions section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$promotions = array(
	array(
		'title' => 'סוף שבוע בחול עלי 50%',
		'discount' => '50%',
		'image' => 'promo-discount-1.jpg',
		'description' => 'חסוך עד 50% על חבילות סוף שבוע',
	),
	array(
		'title' => 'קנו 2 קבלו 1 בחינם',
		'discount' => '33%',
		'image' => 'promo-discount-2.jpg',
		'description' => 'קנו 2 טיולים וקבלו אחד בחינם',
	),
	array(
		'title' => 'הזמינו מוקדם חסוך 40%',
		'discount' => '40%',
		'image' => 'promo-discount-3.jpg',
		'description' => 'הזמינו חודשיים מראש וקבלו הנחה גדולה',
	),
);
?>

<section id="promotions" class="promotions">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'promotions_title' ); ?></h2>
		
		<div class="promotions-grid">
			<?php foreach ( $promotions as $promo ) : ?>
				<div class="promo-card">
					<div class="promo-badge"><?php echo esc_html( $promo['discount'] ); ?> <?php echo esc_heb( 'promo_discount' ); ?></div>
					<img src="<?php echo esc_url( get_placeholder_image( $promo['image'] ) ); ?>" alt="<?php echo esc_attr( $promo['title'] ); ?>">
					<div class="promo-content" dir="rtl">
						<h3><?php echo esc_html( $promo['title'] ); ?></h3>
						<p><?php echo esc_html( $promo['description'] ); ?></p>
						<a href="#" class="btn btn-secondary"><?php echo esc_heb( 'hero_cta_primary' ); ?></a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
