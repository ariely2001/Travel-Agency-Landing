<?php
/**
 * Quick search section template part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section id="quick-search" class="quick-search">
	<div class="container">
		<form class="search-form" method="GET" data-webhook="quick-search" dir="rtl">
			<div class="form-group">
				<input 
					type="text" 
					name="search_destination" 
					placeholder="<?php echo esc_attr( esc_heb( 'search_placeholder' ) ); ?>"
					required
				>
			</div>
			<button type="submit" class="btn btn-primary"><?php echo esc_heb( 'search_button' ); ?></button>
		</form>
	</div>
</section>
