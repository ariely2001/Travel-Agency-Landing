</main>
        
        <footer class="site-footer">
            <div class="footer-content">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
                <?php if (is_active_sidebar('sidebar-1')) : ?>
                    <aside class="widget-area">
                        <?php dynamic_sidebar('sidebar-1'); ?>
                    </aside>
                <?php endif; ?>
            </div>
        </footer>
    </div>
    <?php wp_footer(); ?>
</body>
</html>