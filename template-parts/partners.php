<?php
/**
 * Partners section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$partners = array(
	array(
		'name' => 'עלי אל',
		'logo' => 'partner-elal.png',
	),
	array(
		'name' => 'רק',
		'logo' => 'partner-rak.png',
	),
	array(
		'name' => 'ויזיט ישראל',
		'logo' => 'partner-visit-israel.png',
	),
	array(
		'name' => 'מלונות קסום',
		'logo' => 'partner-hotels.png',
	),
	array(
		'name' => 'כרטיסיות תחבורה',
		'logo' => 'partner-transport.png',
	),
	array(
		'name' => 'משרד התיירות',
		'logo' => 'partner-tourism.png',
	),
);
?>

<section id="partners" class="partners">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'partners_title' ); ?></h2>
		
		<div class="partners-grid">
			<?php foreach ( $partners as $partner ) : ?>
				<div class="partner-logo">
					<img src="<?php echo esc_url( get_placeholder_image( $partner['logo'] ) ); ?>" alt="<?php echo esc_attr( $partner['name'] ); ?>">
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
