<?php
/**
 * Template helpers.
 */

/**
 * Site logo: the Customizer/Site Logo image if set, otherwise the bundled logo.
 */
function nrx_logo() {
    $home = esc_url(home_url('/'));
    $name = esc_attr(get_bloginfo('name'));
    $logo_id = get_theme_mod('custom_logo') ?: get_option('site_logo');
    if ($logo_id) {
        $img = wp_get_attachment_image($logo_id, 'full', false, array('class' => 'site-logo__img', 'alt' => $name, 'loading' => false, 'fetchpriority' => 'high'));
    } else {
        $img = sprintf('<img class="site-logo__img" src="%s" alt="%s" width="2000" height="767">', esc_url(get_template_directory_uri() . '/assets/images/nrx-logo.png'), $name);
    }
    printf('<a class="site-logo" href="%s" rel="home">%s</a>', $home, $img);
}

/**
 * Inline SVG icons for social links.
 */
function nrx_icon($name) {
    $icons = array(
        'facebook'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21h3.1z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 7.2A4.8 4.8 0 1 0 16.8 12 4.8 4.8 0 0 0 12 7.2zm0 7.9A3.1 3.1 0 1 1 15.1 12 3.1 3.1 0 0 1 12 15.1zM17 5.9a1.1 1.1 0 1 0 1.1 1.1A1.1 1.1 0 0 0 17 5.9zM21 8a5.6 5.6 0 0 0-1.5-3.9A5.6 5.6 0 0 0 15.6 2.6C14.1 2.5 9.9 2.5 8.4 2.6A5.6 5.6 0 0 0 4.5 4.1 5.6 5.6 0 0 0 3 8c-.1 1.5-.1 5.7 0 7.2a5.6 5.6 0 0 0 1.5 3.9 5.6 5.6 0 0 0 3.9 1.5c1.5.1 5.7.1 7.2 0a5.6 5.6 0 0 0 3.9-1.5 5.6 5.6 0 0 0 1.5-3.9c.1-1.5.1-5.7 0-7.2zm-2 8.8a3.2 3.2 0 0 1-1.8 1.8c-1.3.5-4.2.4-5.2.4s-4 .1-5.2-.4A3.2 3.2 0 0 1 5 16.8c-.5-1.3-.4-4.2-.4-5.2s-.1-4 .4-5.2A3.2 3.2 0 0 1 6.8 4.6C8 4.1 11 4.2 12 4.2s4-.1 5.2.4A3.2 3.2 0 0 1 19 6.4c.5 1.3.4 4.2.4 5.2s.1 3.9-.4 5.2z"/></svg>',
    );
    return $icons[$name] ?? '';
}

function nrx_social_icons($class = 'social-icons') {
    $links = nrx_social_links();
    if (!$links) {
        return;
    }
    echo '<ul class="' . esc_attr($class) . '">';
    foreach ($links as $name => $url) {
        printf(
            '<li><a class="social-icon social-icon--%1$s" href="%2$s" target="_blank" rel="noopener"><span class="screen-reader-text">%3$s</span>%4$s</a></li>',
            esc_attr($name),
            esc_url($url),
            esc_html(ucfirst($name)),
            nrx_icon($name) // static SVG markup
        );
    }
    echo '</ul>';
}

/**
 * Menu shown before a menu is assigned to the Primary location. Mirrors the Squarespace nav.
 */
function nrx_fallback_menu() {
    $link = function ($slug, $title) {
        $page = get_page_by_path($slug);
        $url = $page ? get_permalink($page) : home_url('/' . $slug . '/');
        $current = $page && is_page($page->ID) ? ' current-menu-item' : '';
        return sprintf('<li class="menu-item%s"><a href="%s">%s</a></li>', $current, esc_url($url), esc_html($title));
    };
    echo '<ul id="primary-menu" class="menu">';
    echo '<li class="menu-item menu-item-has-children"><a href="#">' . esc_html__('Events', 'nrx') . '</a><ul class="sub-menu">';
    echo $link('schedule', __('Schedule', 'nrx'));
    echo $link('results', __('Results', 'nrx'));
    echo '</ul></li>';
    echo $link('about', __('About', 'nrx'));
    echo $link('faq', __('FAQ', 'nrx'));
    echo $link('pictures', __('Pictures', 'nrx'));
    printf('<li class="menu-item%s"><a href="%s">%s</a></li>', is_front_page() ? ' current-menu-item' : '', esc_url(home_url('/')), esc_html__('Home', 'nrx'));
    echo '</ul>';
}

/**
 * Full-bleed background from the page's Featured Image.
 */
function nrx_page_background() {
    if (!is_singular() || !has_post_thumbnail()) {
        return;
    }
    echo '<div class="page-background" aria-hidden="true">';
    the_post_thumbnail('full', array('class' => 'page-background__img', 'alt' => '', 'loading' => false, 'fetchpriority' => 'high', 'sizes' => '100vw'));
    echo '</div>';
}
