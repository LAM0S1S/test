<?php
// Add theme support
add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('custom-logo');
add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

// Register Menus
register_nav_menus(array(
    'primary' => __('Primary Menu', 'dic-humanities'),
    'footer' => __('Footer Menu', 'dic-humanities')
));

// Custom Post Types
function create_custom_post_types() {
    // Events
    register_post_type('events', array(
        'labels' => array(
            'name' => __('Events'),
            'singular_name' => __('Event')
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-calendar',
        'rewrite' => array('slug' => 'events')
    ));
    
    // Committee Members
    register_post_type('committee', array(
        'labels' => array(
            'name' => __('Committee'),
            'singular_name' => __('Member')
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-groups'
    ));
}
add_action('init', 'create_custom_post_types');

// Custom Taxonomies
function create_custom_taxonomies() {
    register_taxonomy('department', array('committee'), array(
        'labels' => array(
            'name' => __('Departments'),
            'singular_name' => __('Department')
        ),
        'hierarchical' => true,
        'show_admin_column' => true
    ));
}
add_action('init', 'create_custom_taxonomies');