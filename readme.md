# The Oso Roll Core Plugin

## Overview

A custom WordPress plugin developed for The Oso Roll Sushi Restaurant as part of the Content Management Systems 2 course at Blackhawk Technical College.

Teh plugin allows restaurant menu items to be added, organized, and updated through the WordPress dashboard without having to edit each page of the website.

## Features

- Custom post type: Menu Items (`menu_item`)
- Custom taxonomy: Menu Categories (`menu_category`)
- Custom fields:
  - Price (`price`)
  - Dietary Information (`dietary_info`)
  - Spice Level (`spice_level`)
  - Calories (`calories`)
- REST API support
- Block bindings for displaying custom field values in templates
- Custom shortcodes for displaying menu items
- Automatic call to action at the end of individual blog posts
- Responsive menu layout for desktop and mobile devices
- Custom CSS loaded through the plugin

## Shortcodes

`[latest_menu]`
Displays the most recent published menu items. The number of items and visibility of prices can be adjusted.

`[trending_menu]`
Displays menu items assigned to the 'Trending' category so restaurant visitors can see what's popular on the menu.

`[full_menu]`
Displays full menu items published by restaurant. The items are organized by category and each item includes their featured image, name, description, price, and calories (when available). Each menu item is linked to its individual page.

##Custom Hooks and Block Patterns

The plugin uses WordPress hooks to register custom content, load the stylesheet, and automatically add a menu call to action at the end of the individual blog posts.

A custom Events & Private Parties block pattern was also created to promote private dining and special events throughout the website.

## REST API Integration

Menu items, categories, and custom fields are available through the WordPress REST API. This allows the separate JavaScript menu application to retrieve and display restaurant menu information directly from WordPress.

## Installation

1. Download or clone this repository.
2. Rename the plugin folder to `osoroll-core`.
3. Place the folder inside the WordPress `wp-content/plugins` directory.
4. Navigate to Plugins in the WordPress dashboard.
5. Activate the Oso Roll Core plugin.
6. Navigate to Menu Items to add and manage restaurant menu items.
7. Create menu categories and assign them to the appropriate items.
8. Insert the desired shortcodes into WordPress Shortcode blocks.

For the trending menu, create a category with the slug 'trending' and assign the desired menu items to it.

## Purpose

This plugin separates content functionality from the website's theme, allowing menu items, categories, and custom fields to remain available even if the active theme changes. It also makes it easier for the restaurant to manage its menu without needing to edit the website's code.
