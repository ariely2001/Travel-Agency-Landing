</div><!-- .container -->
</main><!-- #primary -->

<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-inner">
            <div class="footer-content">
                <div class="footer-info">
                    <p class="copyright">
                        <?php
                        /* translators: %s: CMS name, i.e. WordPress. */
                        printf(esc_html__('Proudly powered by %s', 'travel-agency-landing'), 'WordPress');
                        ?>
                    </p>
                    <p class="theme-info">
                        <?php
                        /* translators: 1: Theme name, 2: Theme author. */
                        printf(esc_html__('Theme: %1$s by %2$s', 'travel-agency-landing'), 'Travel Agency Landing', 'Your Name');
                        ?>
                    </p>
                </div><!-- .footer-info -->
                
                <?php if (has_nav_menu('footer')) : ?>
                    <nav class="footer-navigation" aria-label="<?php esc_attr_e('Footer Menu', 'travel-agency-landing'); ?>">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-menu',
                            'container'      => 'div',
                            'container_class' => 'footer-menu-container',
                            'depth'          => 1,
                        ));
                        ?>
                    </nav><!-- .footer-navigation -->
                <?php endif; ?>
            </div><!-- .footer-content -->
        </div><!-- .footer-inner -->
    </div><!-- .container -->
</footer><!-- #colophon -->

<?php wp_footer(); ?>

</body>
</html>