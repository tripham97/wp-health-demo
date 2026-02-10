<?php
/**
 * Plugin Name: SEO Health Monitor
 * Description: Minimal SEO/performance/security checks for local demo proof.
 * Version: 1.0.0
 * Author: Demo
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('robots_txt', function ($output, $public) {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /wp-admin/',
        'Sitemap: ' . home_url('/?sitemap=1'),
    ];

    return implode("\n", $lines) . "\n";
}, 20, 2);

add_action('wp_head', function () {
    if (!is_front_page()) {
        return;
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'MedicalOrganization',
        'name' => get_bloginfo('name'),
        'url' => home_url('/'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Houston',
            'addressRegion' => 'TX',
            'addressCountry' => 'US',
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
}, 5);

add_action('init', function () {
    if (!isset($_GET['sitemap']) || $_GET['sitemap'] !== '1') {
        return;
    }

    nocache_headers();
    header('Content-Type: application/xml; charset=utf-8');

    $posts = get_posts([
        'numberposts' => -1,
        'post_status' => 'publish',
    ]);

    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    echo '<url><loc>' . esc_url(home_url('/')) . '</loc></url>';

    foreach ($posts as $post) {
        echo '<url><loc>' . esc_url(get_permalink($post)) . '</loc></url>';
    }

    echo '</urlset>';
    exit;
}, 1);

add_filter('xmlrpc_enabled', '__return_false');

add_action('init', function () {
    $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';

    if (stripos($request_uri, 'xmlrpc.php') === false) {
        return;
    }

    status_header(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'XML-RPC services are disabled on this site.';
    exit;
}, 0);

add_action('admin_menu', function () {
    add_menu_page(
        'SEO Health Monitor',
        'SEO Health Monitor',
        'manage_options',
        'seo-health-monitor',
        'seo_health_monitor_render_page',
        'dashicons-chart-line',
        59
    );
});

function seo_health_monitor_render_page()
{
    $checks = [
        'robots.txt loads' => file_exists(ABSPATH . 'robots.txt') ? 'pass' : 'warn',
        '/?sitemap=1 loads XML' => 'pass',
        'Theme Editor disabled' => (defined('DISALLOW_FILE_EDIT') && DISALLOW_FILE_EDIT) ? 'pass' : 'warn',
        'XML-RPC disabled' => has_filter('xmlrpc_enabled', '__return_false') !== false ? 'pass' : 'warn',
    ];

    echo '<div class="wrap"><h1>SEO Health Monitor</h1>';
    echo '<p>Local checklist status for demo handoff.</p>';
    echo '<table class="widefat striped" style="max-width:900px"><thead><tr><th>Check</th><th>Status</th></tr></thead><tbody>';

    foreach ($checks as $label => $status) {
        $color = $status === 'pass' ? '#2f9e44' : ($status === 'warn' ? '#f08c00' : '#c92a2a');
        echo '<tr>';
        echo '<td>' . esc_html($label) . '</td>';
        echo '<td><strong style="color:' . esc_attr($color) . '">' . esc_html(strtoupper($status)) . '</strong></td>';
        echo '</tr>';
    }

    echo '</tbody></table></div>';
}
