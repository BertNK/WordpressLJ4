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

// Add a small chat-style button and panel to the bottom-right of the website.
add_action('wp_footer', function () {
    ?>
    <style>
        #fyg-chat-button {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 56px;
            height: 56px;
            border: 0;
            border-radius: 8px;
            background: #222;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            z-index: 99999;
        }
        #fyg-chat-panel {
            position: fixed;
            right: 20px;
            bottom: 88px;
            width: 300px;
            height: 360px;
            padding: 20px;
            box-sizing: border-box;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.18);
            z-index: 99999;
        }
        #fyg-chat-panel[hidden] {
            display: none;
        }
    </style>

    <div id="fyg-chat-panel" hidden>
        <strong>Find Your Guitar</strong>
        <p>Your guitar matcher will go here.</p>
    </div>
    <button id="fyg-chat-button" type="button" aria-controls="fyg-chat-panel" aria-expanded="false" aria-label="Open Find Your Guitar">＋</button>

    <script>
        (function () {
            const button = document.getElementById('fyg-chat-button');
            const panel = document.getElementById('fyg-chat-panel');

            button.addEventListener('click', function () {
                const isOpen = !panel.hidden;
                panel.hidden = isOpen;
                button.setAttribute('aria-expanded', String(!isOpen));
                button.setAttribute('aria-label', isOpen ? 'Open Find Your Guitar' : 'Close Find Your Guitar');
                button.textContent = isOpen ? '＋' : '×';
            });
        }());
    </script>
    <?php
});