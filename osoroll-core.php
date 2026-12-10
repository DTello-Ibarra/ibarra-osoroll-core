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

// ===== Week 5 additions =====

// 1. Shortcode: Latest menu items
add_shortcode('latest_menu', 'osoroll_latest_menu');

function osoroll_latest_menu($atts)
{
    $atts = shortcode_atts(array(
        'count' => 3,
        'show_price' => 'yes'
    ), $atts, 'latest_menu');

    $items = get_posts(array(
        'post_type' => 'menu_item',
        'numberposts' => max(1, absint($atts['count']))
    ));

    if (empty($items)) {
        return '<p class="rr-latest-empty">Check back soon for new menu items!</p>';
    }

    $html = '<ul class="rr-latest">';

    foreach ($items as $item) {
        $price = get_post_meta($item->ID, 'price', true);

        $html .= '<li><a href="' . esc_url(get_permalink($item)) . '">'
            . esc_html(get_the_title($item)) . '</a>';

        if ($atts['show_price'] === 'yes' && $price !== '') {
            $html .= ' <span class="rr-price">' . esc_html($price) . '</span>';
        }

        $html .= '</li>';
    }

    return $html . '</ul>';
}

// 2. Filter: Add a call to action after every blog post
add_filter('the_content', 'osoroll_add_cta', 20);

function osoroll_add_cta($content)
{
    if (!is_singular('post') || !is_main_query() || !in_the_loop()) {
        return $content;
    }

    $cta = '<div class="rr-cta">'
        . '<h2>Craving Something Delicious?</h2>'
        . '<p>Discover the bold flavors of Japanese and Mexican fusion at The Oso Roll.</p>'
        . '<a href="' . esc_url(get_post_type_archive_link('menu_item')) . '">Explore Our Menu</a>'
        . '</div>';

    return $content . $cta;
}

// 3. Enqueue the plugin's stylesheet
add_action('wp_enqueue_scripts', 'osoroll_enqueue_styles');

function osoroll_enqueue_styles()
{
    wp_enqueue_style(
        'osoroll-core',
        plugins_url('css/core.css', __FILE__),
        array(),
        '1.0'
    );
}
