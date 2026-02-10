<?php 

function nutex_enqueue_assets() {
    wp_enqueue_style('nutex-style', get_stylesheet_uri(), [], '1.0');
}
add_action('wp_enqueue_scripts', 'nutex_enqueue_assets');


function nutex_register_post_types() {
    register_post_type('location', [
        'labels' => [
            'name' => 'Locations',
            'singular_name' => 'Location'
        ],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'locations'],
        'supports' => ['title', 'editor']
    ]);

    register_post_type('service', [
        'labels' => [
            'name' => 'Services',
            'singular_name' => 'Service'
        ],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'services'],
        'supports' => ['title', 'editor']
    ]);
}
add_action('init', 'nutex_register_post_types');


//add canonical tag
function nutex_add_caconical_tag() {
    if (is_singular()) {
        echo '<link rel="canonical" href="' . esc_url(get_permalink()) . '" />' . "\n";
    }
}
add_action('wp_head', 'nutex_add_caconical_tag', 1);


//Dynamic Meta Title
function nutex_meta_tags() {
    if (is_front_page()) {
        $title = get_bloginfo('name').' | Technical SEO & Performance Demo';
        $desc = 'Enterprise-grade WordPress demo focusing on SEO, performance, and security.';
    } elseif (is_singular()) {
        $title = single_post_title('', false) . ' | '. get_bloginfo('name');
        $desc = wp_strip_all_tags(get_the_excerpt());
    } else {
        return;
    }

    echo '<title>' . esc_html($title) . '</title>' . "\n";
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
}
add_action('wp_head', 'nutex_meta_tags');


//Healthcare Relevant Schema (JSON-LD Schema)
function nutex_medical_schema() {
    if (!is_front_page()) return;

    $schema = [
        "@context" => "https://schema.org",
        "@type" => "MedicalOrganization",
        "name" => "Nutex Health Demo",
        "url" => home_url(),
        "logo" => get_site_icon_url(),
        "address" => [
            "@type" => "PostalAddress",
            "addressLocality" => "Houston",
            "addressRegion" => "TX",
            "addressCountry" => "US"
        ] 
    ];
    echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
}
add_action('wp_head', 'nutex_medical_schema');


// Custom Robot
add_filter('robots_txt', function () {
    return "User-agent: *\nDisallow: /\n";
});



//Sitemap
function nutex_sitemap() {
    if (!isset($_GET['sitemap'])) return;

    header('Content-Type: application/xml; charset=utf-8');

    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    $posts = get_posts(['numberposts' => -1]);
    foreach ($posts as $post) {
        echo '<url>';
        echo '<loc>' . esc_url(get_permalink($post)) . '</loc>';
        echo '</url>';
    }

    echo '</urlset>';
    exit;
}
add_action('init', 'nutex_sitemap');


//Enable Lazy Loading for Images
add_filter('wp_lazy_loading_enabled', '__return_true');

// Remove unused WP assets
function nutex_cleanup_assets() {
    wp_dequeue_style('wp-block-library');
}
add_action('wp_enqueue_scripts', 'nutex_cleanup_assets', 100);

/**
 * Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Remove WordPress version
 */
remove_action('wp_head', 'wp_generator');


/**
 * Example nonce generation
 */
function nutex_get_nonce() {
    return wp_create_nonce('nutex_secure_action');
}