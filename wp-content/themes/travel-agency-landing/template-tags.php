<?php
/**
 * Fallback menu function
 */
function travel_agency_landing_fallback_menu() {
    if (current_user_can('edit_theme_options')) {
        ?>
        <ul id="primary-menu" class="primary-menu">
            <li class="menu-notice">
                <a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>">
                    <?php esc_html_e('Please assign a menu to the Primary Menu location', 'travel-agency-landing'); ?>
                </a>
            </li>
        </ul>
        <?php
    }
}