# The Oso Roll Core Plugin

## Overview

A custom WordPress plugin developed for The Oso Roll Sushi Restaurant as part of the Content Management Systems 2 course at Blackhawk Technical College.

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

## Installation

1. Place the `osoroll-core` folder inside the WordPress `wp-content/plugins` directory.
2. Navigate to Plugins in the WordPress dashboard.
3. Activate the plugin.
4. Navigate to Menu Items to add and manage restaurant menu items.

## Purpose

This plugin separates content functionality from the website's theme, allowing menu items, categories, and custom fields to remain available even if the active theme changes.
