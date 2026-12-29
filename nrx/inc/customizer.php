<?php
/**
 * Customizer: social links shown in the header and footer.
 */

function nrx_customize_register($wp_customize) {
    $wp_customize->add_section('nrx_social', array(
        'title'    => __('Social Links', 'nrx'),
        'priority' => 120,
    ));

    $links = array(
        'nrx_facebook_url'  => array(__('Facebook URL', 'nrx'), 'https://www.facebook.com/norcalrallycross'),
        'nrx_instagram_url' => array(__('Instagram URL', 'nrx'), 'https://www.instagram.com/norcalrallycross/'),
    );
    foreach ($links as $id => $def) {
        $wp_customize->add_setting($id, array(
            'default'           => $def[1],
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control($id, array(
            'label'   => $def[0],
            'section' => 'nrx_social',
            'type'    => 'url',
        ));
    }

    $wp_customize->add_setting('nrx_footer_text', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('nrx_footer_text', array(
        'label'       => __('Footer text', 'nrx'),
        'description' => __('Optional line shown in the footer above the copyright.', 'nrx'),
        'section'     => 'nrx_social',
        'type'        => 'textarea',
    ));
}
add_action('customize_register', 'nrx_customize_register');

function nrx_social_links() {
    $out = array();
    $fb = get_theme_mod('nrx_facebook_url', 'https://www.facebook.com/norcalrallycross');
    $ig = get_theme_mod('nrx_instagram_url', 'https://www.instagram.com/norcalrallycross/');
    if ($fb) {
        $out['facebook'] = $fb;
    }
    if ($ig) {
        $out['instagram'] = $ig;
    }
    return $out;
}
