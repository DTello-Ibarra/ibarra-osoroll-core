<?php

/**
 * Plugin Name: Oso Roll Core
 * Description: Custom content for The Oso Roll restaurant website.
 * Version: 1.1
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
        '1.1'
    );
}

// 4. Block pattern: Events and Private Parties CTA
add_action('init', 'osoroll_register_patterns');

function osoroll_register_patterns()
{
    $uploads = wp_get_upload_dir();

    $events_image = esc_url(
        $uploads['baseurl'] . '/2026/12/EventsRoom.jpeg'
    );

    $events_url = esc_url(home_url('/events-parties/'));

    register_block_pattern('osoroll/events-cta', array(
        'title' => 'Oso Roll Events and Private Parties',
        'categories' => array('call-to-action'),
        'content' => <<<HTML
<!-- wp:columns {"verticalAlignment":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|platinum"}}},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}},"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}}},"backgroundColor":"dark-lava","textColor":"platinum"} -->
<div class="wp-block-columns are-vertically-aligned-center has-platinum-color has-dark-lava-background-color has-text-color has-background has-link-color" style="border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"id":120,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="{$events_image}" alt="" class="wp-image-120"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading">YOUR PARTY. YOUR SUSHI. YOUR RULES.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Make your next celebration unforgettable with bold flavors and a unique dining experience at The Oso Roll.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{$events_url}">Plan Your Event</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
HTML
    ));
}

// Trending menu shortcode
add_action('init', 'osoroll_register_trending_shortcode');

function osoroll_register_trending_shortcode()
{
    add_shortcode('trending_menu', 'osoroll_trending_menu');
}

function osoroll_trending_menu($atts)
{
    $atts = shortcode_atts(array(
        'count' => 3,
        'show_price' => 'yes',
        'show_image' => 'no'
    ), $atts, 'trending_menu');

    $items = get_posts(array(
        'post_type' => 'menu_item',
        'numberposts' => max(1, absint($atts['count'])),
        'tax_query' => array(
            array(
                'taxonomy' => 'menu_category',
                'field' => 'slug',
                'terms' => 'trending'
            )
        )
    ));

    if (empty($items)) {
        return '<p>Check back soon for our trending menu items!</p>';
    }

    // Choose the layout based on the show_image attribute
    $layout = ($atts['show_image'] === 'yes')
        ? 'rr-menu-grid'
        : 'rr-latest';

    $html = '<ul class="' . esc_attr($layout) . '">';

    foreach ($items as $item) {
        $html .= '<li>';

        $html .= '<a href="' . esc_url(get_permalink($item->ID)) . '">';

        // Display the featured image if enabled
        if ($atts['show_image'] === 'yes' && has_post_thumbnail($item->ID)) {
            $html .= get_the_post_thumbnail($item->ID, 'medium_large');
        }

        $html .= esc_html($item->post_title);
        $html .= '</a>';

        if ($atts['show_price'] === 'yes') {
            $price = get_post_meta($item->ID, 'price', true);

            if ($price !== '') {
                $html .= ' <span class="rr-price">' .
                    esc_html($price) .
                    '</span>';
            }
        }

        $html .= '</li>';
    }

    $html .= '</ul>';

    return $html;
}

// Full restaurant menu. The first matching category wins for each dish.
add_shortcode('full_menu', 'osoroll_full_menu');

function osoroll_full_menu()
{
    $items = get_posts(array(
        'post_type' => 'menu_item',
        'post_status' => 'publish',
        'has_password' => false,
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ));
    if (!$items) {
        return '<p>Check back soon for our menu!</p>';
    }

    $order = array(
        'appetizers',
        'specialty-rolls',
        'traditional-rolls',
        'traditional-japanese',
        'traditional-mexican',
        'desserts',
        'beverages'
    );
    $sections = array_fill_keys($order, array());
    $labels = array();
    $other = array();

    foreach ($items as $item) {
        $terms = get_the_terms($item, 'menu_category');
        $choices = array();
        if ($terms && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                if ($term->slug !== 'trending') {
                    $choices[$term->slug] = $term->name;
                }
            }
        }
        if (!$choices) {
            $other[] = $item;
            continue;
        }
        // Support future categories, even if they aren't in the preferred order.
        ksort($choices);
        $matches = array_intersect($order, array_keys($choices));
        $slug = $matches ? reset($matches) : key($choices);
        $labels[$slug] = $choices[$slug];
        $sections[$slug][] = $item;
    }
    $sections['_other'] = $other;
    $labels['_other'] = 'More Favorites';

    $html = '<div class="rr-full-menu alignwide">';
    foreach ($sections as $slug => $dishes) {
        if (!$dishes) {
            continue;
        }
        $html .= '<section><h2>' . esc_html($labels[$slug]) . '</h2><div class="rr-dishes">';
        foreach ($dishes as $dish) {
            $html .= osoroll_dish_card($dish);
        }
        $html .= '</div></section>';
    }
    return $html . '</div>';
}

function osoroll_dish_card($dish)
{
    $price = trim((string) get_post_meta($dish->ID, 'price', true));
    if (is_numeric($price)) {
        $price = '$' . number_format((float) $price, 2);
    }
    $calories = get_post_meta($dish->ID, 'calories', true);
    $description = wp_trim_words(strip_shortcodes(get_the_excerpt($dish)), 26, '…');
    $image = get_the_post_thumbnail($dish->ID, 'medium_large', array('alt' => ''));

    $html = '<a class="rr-dish" href="' . esc_url(get_permalink($dish)) . '">'
        . $image . '<div><h3>' . esc_html(get_the_title($dish)) . '</h3>';
    if ($price !== '') {
        $html .= '<strong>' . esc_html($price) . '</strong>';
    }
    if ($description !== '') {
        $html .= '<p>' . esc_html($description) . '</p>';
    }
    if (is_numeric($calories)) {
        $html .= '<small>' . esc_html($calories) . ' cal</small>';
    }
    return $html . '</div></a>';
}
