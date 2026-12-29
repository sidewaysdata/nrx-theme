<?php
/**
 * NorCal RallyCross theme functions.
 */

require_once get_template_directory() . '/inc/shortcodes.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/template-tags.php';

/**
 * Theme setup
 */
function nrx_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height'      => 767,
        'width'       => 2000,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    add_editor_style(array(nrx_fonts_url(), 'assets/css/editor.css'));

    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'nrx'),
    ));
}
add_action('after_setup_theme', 'nrx_setup');

/**
 * Cormorant Garamond for headings, EB Garamond for body text (closest open match to the
 * Adobe Garamond the Squarespace site used).
 */
function nrx_fonts_url() {
    return 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=EB+Garamond:ital,wght@0,400;0,500;0,600;1,400&display=swap';
}

/**
 * The file's modification time, so browsers fetch a CSS or JS file again after it changes.
 */
function nrx_asset_version($file) {
    return (string) filemtime(get_template_directory() . '/' . $file);
}

function nrx_scripts() {
    wp_enqueue_style('nrx-fonts', nrx_fonts_url(), array(), null);
    wp_enqueue_style('nrx-style', get_stylesheet_uri(), array(), nrx_asset_version('style.css'));
    wp_enqueue_style('nrx-main', get_template_directory_uri() . '/assets/css/main.css', array('nrx-style'), nrx_asset_version('assets/css/main.css'));
    wp_enqueue_script('nrx-main', get_template_directory_uri() . '/assets/js/main.js', array(), nrx_asset_version('assets/js/main.js'), array('in_footer' => true, 'strategy' => 'defer'));
}
add_action('wp_enqueue_scripts', 'nrx_scripts');

function nrx_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin');
    }
    return $urls;
}
add_filter('wp_resource_hints', 'nrx_resource_hints', 10, 2);

/**
 * Page background tint. Pages use their Featured Image as a full-bleed background behind
 * the content; this meta picks the wash laid over it so text stays readable.
 * Values: white (default), light-blue, blue, none. Editable from the Custom Fields panel.
 */
function nrx_register_meta() {
    add_post_type_support('page', 'custom-fields');
    register_post_meta('page', 'nrx_bg_tint', array(
        'type'              => 'string',
        'single'            => true,
        'show_in_rest'      => true,
        'default'           => 'white',
        'sanitize_callback' => function ($value) {
            return in_array($value, array('white', 'light-blue', 'blue', 'none'), true) ? $value : 'white';
        },
        'auth_callback'     => function () {
            return current_user_can('edit_pages');
        },
    ));
}
add_action('init', 'nrx_register_meta');

function nrx_body_classes($classes) {
    if (is_singular() && has_post_thumbnail()) {
        $classes[] = 'has-page-background';
        $tint = get_post_meta(get_the_ID(), 'nrx_bg_tint', true) ?: 'white';
        $classes[] = 'bg-tint-' . sanitize_html_class($tint);
    }
    if (is_front_page()) {
        $classes[] = 'is-front';
    }
    return $classes;
}
add_filter('body_class', 'nrx_body_classes');

/**
 * Keep the old Squarespace URLs working after the domain moves over.
 */
function nrx_legacy_redirects() {
    if (!is_404()) {
        return;
    }
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $map = array(
        'schedule-1' => '/schedule/',
        'home'       => '/',
    );
    if (isset($map[$path])) {
        wp_safe_redirect(home_url($map[$path]), 301);
        exit;
    }
}
add_action('template_redirect', 'nrx_legacy_redirects');
