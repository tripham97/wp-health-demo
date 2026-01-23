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
