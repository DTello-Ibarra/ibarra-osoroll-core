<?php

/**
 * Plugin Name: Oso Roll Core
 * Description: Custom content for The Oso Roll restaurant website.
 * Version: 1.0
 * Author: Diana Ibarra
 */

if (! defined('ABSPATH')) {
    exit; // Stop if this file is opened directly.
}

add_action('init', 'osoroll_register_content');

function osoroll_register_content()
{

    // 1. Post type
    register_post_type('menu_item', array(
        'labels' => array(
            'name'          => 'Menu Items',
            'singular_name' => 'Menu Item',
            'add_new_item'  => 'Add New Menu Item',
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'rewrite'      => array('slug' => 'menu-items'),
        'menu_icon'    => 'dashicons-food',
    ));

    // 2. Taxonomy
    register_taxonomy('menu_category', 'menu_item', array(
        'labels' => array(
            'name'          => 'Menu Categories',
            'singular_name' => 'Menu Category',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array('slug' => 'menu-category'),
    ));
    // 3. Custom fields
    foreach (array('price', 'dietary_info', 'spice_level') as $key) {
        register_post_meta('menu_item', $key, array(
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_text_field',
        ));
    }

    // Calories field
    register_post_meta('menu_item', 'calories', array(
        'type'              => 'integer',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'absint',
    ));
}
