<?php
/**
 * Site header: logo left, nav + social right. Transparent over the page background.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'nrx'); ?></a>

<header class="site-header">
    <div class="site-header__inner">
        <?php nrx_logo(); ?>

        <button class="menu-toggle" aria-controls="site-navigation" aria-expanded="false">
            <span class="menu-toggle__bar"></span>
            <span class="menu-toggle__bar"></span>
            <span class="screen-reader-text"><?php esc_html_e('Menu', 'nrx'); ?></span>
        </button>

        <nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e('Primary', 'nrx'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => 'nrx_fallback_menu',
            ));
            nrx_social_icons('social-icons social-icons--header');
            ?>
        </nav>
    </div>
</header>
