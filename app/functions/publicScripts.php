<?php

/**
 * Register public Scripts and Styles
 */
add_action('wp_enqueue_scripts', 'soft_register');
function soft_register()
{
    global $soft_page;
    $code_number = !empty(soft_option("code_number")) ? "&cd=" . soft_option("code_number") : "";

    // Load the original theme styles first so their handles are registered
    // before the AppZone visual layer declares them as dependencies.
    wp_enqueue_style('soft-style', get_stylesheet_uri(), [], THEME_VER . $code_number);
    wp_enqueue_style('soft-icons', get_template_directory_uri() . '/assets/css/icons.css', [], THEME_VER);

    if (is_rtl()) {
        wp_enqueue_style('soft-rtl', get_template_directory_uri() . '/rtl.css', ['soft-style'], THEME_VER . $code_number);
    }

    // Use file modification times to prevent stale AppZone assets from browser/CDN cache.
    $appzone_css_path = get_stylesheet_directory() . '/assets/css/appzone-design.css';
    $appzone_css_version = file_exists($appzone_css_path) ? (string) filemtime($appzone_css_path) : THEME_VER . '.1';
    wp_enqueue_style(
        'appzone-design',
        get_stylesheet_directory_uri() . '/assets/css/appzone-design.css',
        ['soft-style', 'soft-icons'],
        $appzone_css_version
    );

    $appzone_js_path = get_stylesheet_directory() . '/assets/js/appzone-theme.js';
    $appzone_js_version = file_exists($appzone_js_path) ? (string) filemtime($appzone_js_path) : THEME_VER . '.1';
    wp_enqueue_script(
        'appzone-theme',
        get_stylesheet_directory_uri() . '/assets/js/appzone-theme.js',
        [],
        $appzone_js_version,
        true
    );

    // Enqueue original theme scripts.
    wp_register_script('app', get_template_directory_uri() . '/assets/js/app.js', array('jquery'), THEME_VER . $code_number, true);
    if (!soft_option('lazy_scripts') || !soft_can_lazy($soft_page)) {
        wp_enqueue_script('app');
    }
}
