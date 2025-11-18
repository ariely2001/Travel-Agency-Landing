<?php
/**
 * Helper functions for the landing page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get asset URL
 */
function get_asset_url( $path ) {
	$theme_uri = get_template_directory_uri();
	return "{$theme_uri}/assets/{$path}";
}

/**
 * Get placeholder image
 */
function get_placeholder_image( $name ) {
	return get_asset_url( "img/{$name}" );
}

/**
 * Hebrew text constants
 */
function get_hebrew_text() {
	return array(
		// Hero
		'hero_title' => 'טיפים לטיול מושלם',
		'hero_subtitle' => 'גלו את העולם איתנו',
		'hero_cta_primary' => 'חפשו עכשיו',
		'hero_cta_secondary' => 'למידע נוסף',
		
		// Quick search
		'search_placeholder' => 'לאן אתם רוצים לטוס?',
		'search_button' => 'חפש',
		
		// Advantages
		'advantages_title' => 'מדוע לבחור בנו',
		'advantage_1_title' => 'הטיפים הטובים ביותר',
		'advantage_1_desc' => 'אנחנו מספקים את הטיפים הטובים ביותר לטיול שלך',
		'advantage_2_title' => 'מחירים תחרותיים',
		'advantage_2_desc' => 'מחירים הטובים ביותר בשוק',
		'advantage_3_title' => 'שירות 24/7',
		'advantage_3_desc' => 'צוות התמיכה שלנו זמין 24 שעות ביום',
		'advantage_4_title' => 'ביטחון מובטח',
		'advantage_4_desc' => 'כל העסקאות שלך מוגנות',
		
		// Destinations
		'destinations_title' => 'יעדים פופולריים',
		
		// Flight search
		'flight_title' => 'חפש טיסות',
		'flight_from' => 'יצוא מ',
		'flight_to' => 'אל',
		'flight_date' => 'תאריך',
		'flight_button' => 'חפש טיסות',
		
		// Hotel showcase
		'hotel_title' => 'מלונות מומלצים',
		'hotel_search_title' => 'חפש מלונות',
		'hotel_location' => 'מיקום',
		'hotel_checkin' => 'כניסה',
		'hotel_checkout' => 'יציאה',
		'hotel_guests' => 'אורחים',
		'hotel_button' => 'חפש מלונות',
		
		// Tours
		'tours_title' => 'סיורים מרגשים',
		'tours_all' => 'הכל',
		'tours_adventure' => 'הרפתקה',
		'tours_cultural' => 'תרבות',
		'tours_nature' => 'טבע',
		
		// Promotions
		'promotions_title' => 'הצעות מיוחדות',
		'promo_discount' => 'הנחה',
		'promo_save' => 'חסוך',
		
		// Booking steps
		'booking_title' => 'כיצד להזמין',
		'step_1_title' => 'חפש',
		'step_1_desc' => 'חפשו את היעד המושלם',
		'step_2_title' => 'בחרו',
		'step_2_desc' => 'בחרו את האפשרות הטובה ביותר',
		'step_3_title' => 'הזמינו',
		'step_3_desc' => 'השלימו את ההזמנה שלכם',
		'step_4_title' => 'נהנו',
		'step_4_desc' => 'נהנו מהטיול שלכם',
		
		// Testimonials
		'testimonials_title' => 'מה הלקוחות שלנו אומרים',
		
		// Partners
		'partners_title' => 'שותפים שלנו',
		
		// FAQ
		'faq_title' => 'שאלות נפוצות',
		'faq_q1' => 'האם יש ביטול בחינם?',
		'faq_a1' => 'כן, אתה יכול לבטל את ההזמנה שלך עד 48 שעות לפני הטיול',
		'faq_q2' => 'כמה זמן לוקח לקבל אישור?',
		'faq_a2' => 'בדרך כלל אישור מתקבל תוך 24 שעות',
		'faq_q3' => 'האם יש הנחות קבוצתיות?',
		'faq_a3' => 'כן, קבוצות בגודל 10 ומעלה זכאיות להנחה',
		'faq_q4' => 'איך אני יכול לשנות את ההזמנה שלי?',
		'faq_a4' => 'אתה יכול לשנות את ההזמנה שלך דרך חשבונך או בקשה לתמיכה',
		
		// Contact form
		'contact_title' => 'צור קשר',
		'contact_name' => 'שם',
		'contact_email' => 'דוא"ל',
		'contact_phone' => 'טלפון',
		'contact_message' => 'הודעה',
		'contact_button' => 'שלח',
		
		// Footer
		'footer_about' => 'אודות',
		'footer_contact' => 'צור קשר',
		'footer_terms' => 'תנאים והגבלות',
		'footer_privacy' => 'מדיניות פרטיות',
		'footer_rights' => 'כל הזכויות שמורות',
	);
}

/**
 * Get Hebrew text by key
 */
function esc_heb( $key ) {
	$texts = get_hebrew_text();
	return isset( $texts[ $key ] ) ? $texts[ $key ] : '';
}
