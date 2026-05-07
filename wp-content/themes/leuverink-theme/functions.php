<?php
// Voeg chevron toe aan menu-items met sub-items
add_filter('nav_menu_item_title', function($title, $item, $args, $depth) {
    if (in_array('menu-item-has-children', $item->classes) && $depth === 0 && isset($args->theme_location) && $args->theme_location === 'primary') {
        $chevron = '<img class="chevron-icon" src="' . get_template_directory_uri() . '/assets/img/chevron_black.svg" alt="submenu">';
        $title .= ' ' . $chevron;
    }
    return $title;
}, 10, 4);
// Custom walker voor chevron submenu
require_once get_template_directory() . '/inc/walker-chevron.php';

// 1. Zorg dat je CSS wordt ingeladen

function leuverink_resources() {
    // Laad main.css uit de juiste map
    wp_enqueue_style('leuverink-main', get_template_directory_uri() . '/assets/css/main.css');
    // Laad UIkit CSS
    wp_enqueue_style('uikit-css', 'https://cdn.jsdelivr.net/npm/uikit@3.19.4/dist/css/uikit.min.css');
    // Laad JS voor zoekveld toggle
    wp_enqueue_script('leuverink-search-toggle', get_template_directory_uri() . '/assets/js/search-toggle.js', array(), null, true);
    // Laad JS voor menu toggle
    wp_enqueue_script('leuverink-menu-toggle', get_template_directory_uri() . '/assets/js/menu-toggle.js', array(), null, true);
    // Laad UIkit JS
    wp_enqueue_script('uikit-js', 'https://cdn.jsdelivr.net/npm/uikit@3.19.4/dist/js/uikit.min.js', array(), null, true);
    wp_enqueue_script('uikit-icons', 'https://cdn.jsdelivr.net/npm/uikit@3.19.4/dist/js/uikit-icons.min.js', array('uikit-js'), null, true);
}
add_action('wp_enqueue_scripts', 'leuverink_resources');

// 2. Registreer het navigatiemenu
function leuverink_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu'),
    ));
}
add_action('after_setup_theme', 'leuverink_setup');

