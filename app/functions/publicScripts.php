<?php

/**
 * Register public Scripts and Styles
 */
add_action('wp_enqueue_scripts', 'soft_register');
function soft_register()
{
    global $soft_page;
    $code_number = !empty(soft_option("code_number")) ? "&cd=" . soft_option("code_number") : "";

    // AppZone visual layer (loaded after the original theme styles).
    wp_enqueue_style('appzone-design', get_stylesheet_directory_uri() . '/assets/css/appzone-design.css', ['soft-style', 'soft-icons'], THEME_VER . '.1');

    // Enqueue Styles
    wp_enqueue_style('soft-style', get_stylesheet_uri(), [], THEME_VER . $code_number);
    wp_enqueue_style('soft-icons', get_template_directory_uri() . '/assets/css/icons.css', [], THEME_VER);

    if (is_rtl()) {
        wp_enqueue_style('soft-rtl', get_template_directory_uri() . '/rtl.css', ['soft-style'], THEME_VER . $code_number);
    }

    // Enqueue AppZone theme switcher independently from the core app script.
    wp_enqueue_script('appzone-theme', get_stylesheet_directory_uri() . '/assets/js/appzone-theme.js', [], THEME_VER . '.1', true);

    // Enqueue Scripts
    wp_register_script('app', get_template_directory_uri() . '/assets/js/app.js', array('jquery'), THEME_VER . $code_number, true);
    if (!soft_option('lazy_scripts') || !soft_can_lazy($soft_page)) {
        wp_enqueue_script('app');
    }
}