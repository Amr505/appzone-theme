<?php
/**
 * Softdown functions file
 *
 * @package Softdown
 */

if (!defined('ABSPATH'))
    exit; // Exit if accessed directly

define('THEME_NAME', 'SoftDown');
define('THEME_CACHE', false);
define('THEME_VER', '2.7.8');
define('THEME_DIR', get_template_directory());
define('THEME_ENVIRONMENT', 'prod');

/**
 * Load required theme files
 */
load_template(THEME_DIR . '/app/autoloader.php', true, true);
load_template(THEME_DIR . '/app/functions/translations.php', true, true);
load_template(THEME_DIR . '/app/functions/helpers.php', true, true);
load_template(THEME_DIR . '/app/Classes/Vardump.php', true, true);
load_template(THEME_DIR . '/app/Classes/BlockGenerator.php', true, true);
load_template(THEME_DIR . '/app/Classes/CustomMenu.php', true, true);
load_template(THEME_DIR . '/app/Classes/RegisterSoftware.php', true, true);
load_template(THEME_DIR . '/app/Classes/SoftwareTaxonomy.php', true, true);
load_template(THEME_DIR . '/app/Classes/DeveloperTaxonomy.php', true, true);
load_template(THEME_DIR . '/app/functions/setup.php', true, true);
load_template(THEME_DIR . '/app/functions/appzone-importer.php', true, true);
load_template(THEME_DIR . '/app/Admin/app.php', true, true);
load_template(THEME_DIR . '/app/Admin/api.php', true, true);
load_template(THEME_DIR . '/app/widgets/widgets.php', true, true);
load_template(THEME_DIR . '/app/shortcodes/Shortcodes.php', true, true);
load_template(THEME_DIR . '/app/functions/pagination.php', true, true);
load_template(THEME_DIR . '/app/functions/publicScripts.php', true, true);
load_template(THEME_DIR . '/app/Classes/SoftRating.php', true, true);
load_template(THEME_DIR . '/app/functions/ajax.php', true, true);
load_template(THEME_DIR . '/app/Classes/Cache.php', true, true);
load_template(THEME_DIR . '/app/Classes/ReleaseManager.php', true, true);
/**
 * Delete some defaults
 */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('rest_api_init', 'wp_oembed_register_route');
remove_filter('oembed_dataparse', 'wp_filter_oembed_result', 10);
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'wp_oembed_add_host_js');

if (soft_option("seo.disable_yoast_schema")) {
    add_filter('wpseo_json_ld_output', '__return_false');
}

function remove_widgets_block_editor()
{
    remove_theme_support('widgets-block-editor');
}
add_action('after_setup_theme', 'remove_widgets_block_editor');