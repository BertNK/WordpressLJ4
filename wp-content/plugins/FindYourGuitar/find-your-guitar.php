<?php
/**
 * Plugin Name: Find Your Guitar
 * Description: Helps people find a guitar based on their preferences.
 * Author: bert
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_notices', function () {
    echo '<div class="notice notice-success"><p>Find Your Guitar is loaded.</p></div>';
});

// Load the website chat bubble from its own file.
require_once __DIR__ . '/bubble.php';
