<?php
/**
 * FAQ Accordion section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$faqs = array(
	array(
		'question' => esc_heb( 'faq_q1' ),
		'answer' => esc_heb( 'faq_a1' ),
	),
	array(
		'question' => esc_heb( 'faq_q2' ),
		'answer' => esc_heb( 'faq_a2' ),
	),
	array(
		'question' => esc_heb( 'faq_q3' ),
		'answer' => esc_heb( 'faq_a3' ),
	),
	array(
		'question' => esc_heb( 'faq_q4' ),
		'answer' => esc_heb( 'faq_a4' ),
	),
);
?>

<section id="faq" class="faq">
	<div class="container">
		<h2 class="section-title" dir="rtl"><?php echo esc_heb( 'faq_title' ); ?></h2>
		
		<div class="faq-accordion" dir="rtl">
			<?php foreach ( $faqs as $index => $faq ) : ?>
				<div class="faq-item">
					<button class="faq-question" data-faq-index="<?php echo esc_attr( $index ); ?>">
						<span><?php echo esc_html( $faq['question'] ); ?></span>
						<span class="faq-toggle">+</span>
					</button>
					<div class="faq-answer" style="display: none;">
						<p><?php echo esc_html( $faq['answer'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<script type="text/javascript">
(function() {
	const questions = document.querySelectorAll('.faq-question');
	
	questions.forEach(question => {
		question.addEventListener('click', function() {
			const answer = this.nextElementSibling;
			const toggle = this.querySelector('.faq-toggle');
			const isOpen = answer.style.display !== 'none';
			
			document.querySelectorAll('.faq-answer').forEach(ans => ans.style.display = 'none');
			document.querySelectorAll('.faq-toggle').forEach(t => t.textContent = '+');
			
			if (!isOpen) {
				answer.style.display = 'block';
				toggle.textContent = '-';
			}
		});
	});
})();
</script>
