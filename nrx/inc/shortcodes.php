<?php
/**
 * Shortcodes used by the migrated page content.
 */

/**
 * [sideways_events organizer_ids="21,22,100" default_reg_status="any" ...]
 *
 * Renders the SidewaysData find-events embed. Every attribute becomes a data-* attribute on the
 * script tag (underscores to hyphens), matching what sideways-data-find-events-embed.js reads via
 * document.currentScript, so new embed options work without a theme change. The script inserts its
 * iframe right before itself, so it is output in place and must not be deferred.
 */
function nrx_sideways_events_shortcode($atts) {
    $atts = is_array($atts) ? $atts : array();
    $data = '';
    foreach ($atts as $key => $value) {
        if (!is_string($key) || !preg_match('/^[a-z0-9_]+$/', $key)) {
            continue;
        }
        $data .= sprintf(' data-%s="%s"', esc_attr(str_replace('_', '-', $key)), esc_attr($value));
    }
    $src = 'https://sidewaysdata.com/static/js/sideways-data-find-events-embed.js';
    return '<div class="nrx-events-embed"><script src="' . esc_url($src) . '"' . $data . '></script></div>';
}
add_shortcode('sideways_events', 'nrx_sideways_events_shortcode');

/**
 * [nrx_map lat="38.60" lng="-121.16" zoom="12" label="Prairie City SVRA"]
 *
 * Google Maps iframe embed (no API key needed) with a link out to directions.
 */
function nrx_map_shortcode($atts) {
    $a = shortcode_atts(array(
        'lat'   => '',
        'lng'   => '',
        'zoom'  => '13',
        'label' => '',
    ), $atts, 'nrx_map');

    if (!is_numeric($a['lat']) || !is_numeric($a['lng'])) {
        return '';
    }
    $q = rawurlencode($a['lat'] . ',' . $a['lng']);
    $zoom = max(1, min(21, (int) $a['zoom']));
    $embed = "https://www.google.com/maps?q={$q}&z={$zoom}&t=k&output=embed";
    $directions = "https://www.google.com/maps/dir/?api=1&destination={$q}";
    $title = $a['label'] ? $a['label'] : __('Map', 'nrx');

    return sprintf(
        '<div class="nrx-map"><iframe src="%1$s" title="%2$s" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe><a class="nrx-map__directions" href="%3$s" target="_blank" rel="noopener">%4$s</a></div>',
        esc_url($embed),
        esc_attr(sprintf(__('Map of %s', 'nrx'), $title)),
        esc_url($directions),
        esc_html__('Get directions', 'nrx')
    );
}
add_shortcode('nrx_map', 'nrx_map_shortcode');
