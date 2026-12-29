<?php
/**
 * Site footer.
 */
$footer_text = get_theme_mod('nrx_footer_text', '');
?>
<footer class="site-footer">
    <div class="site-footer__inner">
        <?php if ($footer_text) : ?>
            <div class="site-footer__text"><?php echo wp_kses_post(wpautop($footer_text)); ?></div>
        <?php endif; ?>
        <?php nrx_social_icons('social-icons social-icons--footer'); ?>
        <p class="site-footer__copy">&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
