<?php
/** Retire the investigation without deleting its pages or private submissions. */
defined('ABSPATH') || exit;

function valon_albania_retired_templates() {
    return ['page-albania-protests-investigation.php', 'page-albania-submit.php'];
}

function valon_retire_albania_pages() {
    if (get_option('valon_albania_retired_20261202') === 'all-languages') return;

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => ['publish', 'future'],
        'numberposts' => -1,
        // Polylang's language query runs before suppress_filters takes effect.
        'lang' => '',
        'suppress_filters' => true,
        'meta_query' => [[
            'key' => '_wp_page_template',
            'value' => valon_albania_retired_templates(),
            'compare' => 'IN',
        ]],
    ]);
    $complete = true;
    foreach ($pages as $page) {
        // Preserve the former status for recovery; content and page IDs stay intact.
        add_post_meta($page->ID, '_valon_albania_status_before_retirement', $page->post_status, true);
        $result = wp_update_post(['ID' => $page->ID, 'post_status' => 'draft'], true);
        if (is_wp_error($result) || !$result) $complete = false;
    }
    if ($complete) update_option('valon_albania_retired_20261202', 'all-languages', false);
    if (function_exists('wp_cache_clear_cache')) wp_cache_clear_cache();
}
add_action('init', 'valon_retire_albania_pages', 99);

function valon_is_retired_albania_path($uri) {
    $path = rawurldecode((string) wp_parse_url($uri, PHP_URL_PATH));
    return (bool) preg_match('~^/(?:albania|sq/shqiperia|albania-protests-investigation)(?:/|$)~', $path);
}

add_action('template_redirect', static function () {
    if (!valon_is_retired_albania_path($_SERVER['REQUEST_URI'] ?? '') &&
        !is_page_template(valon_albania_retired_templates())) return;

    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow');
    wp_die(
        '<p>' . esc_html(valon_text('This page has been removed.', 'Kjo faqe është hequr.')) . '</p><p><a href="' . esc_url(home_url('/')) . '">' . esc_html(valon_text('Return to the homepage', 'Kthehu në ballinë')) . '</a></p>',
        esc_html(valon_text('Page removed', 'Faqja është hequr')),
        ['response' => 410]
    );
}, -100);

// Retain the owner-only inbox, but close the retired public submission endpoints.
function valon_albania_submissions_closed() {
    valon_tips_headers();
    wp_send_json_error(['message' => 'This investigation is no longer accepting submissions.'], 410);
}
foreach (['admin_post_', 'admin_post_nopriv_'] as $prefix) {
    remove_action($prefix . 'valon_tip_token', 'valon_tips_token');
    remove_action($prefix . 'valon_tip_submit', 'valon_tips_submit');
    add_action($prefix . 'valon_tip_token', 'valon_albania_submissions_closed');
    add_action($prefix . 'valon_tip_submit', 'valon_albania_submissions_closed');
}
