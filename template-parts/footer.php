<?php
/**
 * Footer section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<footer id="footer" class="footer" dir="rtl">
	<div class="container">
		<div class="footer-content">
			<div class="footer-section">
				<h4><?php echo esc_heb( 'footer_about' ); ?></h4>
				<p>אנחנו חברה מובילה בתיירות בישראל המספקת חוויות טיול בלתי שכחות.</p>
			</div>
			
			<div class="footer-section">
				<h4><?php echo esc_heb( 'footer_contact' ); ?></h4>
				<ul>
					<li>טלפון: 03-1234567</li>
					<li>דוא"ל: info@travel.co.il</li>
					<li>כתובת: תל אביב, ישראל</li>
				</ul>
			</div>
			
			<div class="footer-section">
				<h4>קישורים</h4>
				<ul>
					<li><a href="#advantages"><?php echo esc_heb( 'footer_about' ); ?></a></li>
					<li><a href="#contact"><?php echo esc_heb( 'footer_contact' ); ?></a></li>
					<li><a href="#"><?php echo esc_heb( 'footer_terms' ); ?></a></li>
					<li><a href="#"><?php echo esc_heb( 'footer_privacy' ); ?></a></li>
				</ul>
			</div>
			
			<div class="footer-section">
				<h4>עקוב אחרינו</h4>
				<ul>
					<li><a href="#">פייסבוק</a></li>
					<li><a href="#">אינסטגרם</a></li>
					<li><a href="#">טוויטר</a></li>
				</ul>
			</div>
		</div>
		
		<div class="footer-bottom">
			<p>&copy; 2024 <?php echo esc_heb( 'footer_rights' ); ?></p>
		</div>
	</div>
</footer>
