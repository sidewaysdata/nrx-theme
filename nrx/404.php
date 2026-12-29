<?php
/**
 * 404.
 */
get_header();
?>
<main id="content" class="site-main">
    <div class="page-content entry-content">
        <h1><?php esc_html_e('Page not found', 'nrx'); ?></h1>
        <p><?php esc_html_e('That page took a wrong turn. Try the schedule or head back home.', 'nrx'); ?></p>
        <p>
            <a class="button" href="<?php echo esc_url(home_url('/schedule/')); ?>"><?php esc_html_e('Schedule', 'nrx'); ?></a>
            <a class="button button--ghost" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'nrx'); ?></a>
        </p>
    </div>
</main>
<?php
get_footer();
