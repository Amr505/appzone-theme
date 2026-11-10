<?php
if (!defined('ABSPATH'))
    exit; // Exit if accessed directly

use Softdown\Admin\Dashboard\Metaboxes\CategoryMetabox;
use Softdown\Admin\Dashboard\Metaboxes\SoftDownMetabox;
use Softdown\Admin\Dashboard\Panels\AdminPanel;
use Softdown\Classes\IconsGenerator;

/**
 * Load admin features
 */
if (is_admin()) {
    (new SoftDownMetabox())->init();
    (new AdminPanel())->init();
    (new CategoryMetabox())->init();
    load_template(THEME_DIR . '/app/functions/vue.php', true);
    load_template(THEME_DIR . '/app/shortcodes/ShortcodeManager.php', true);
    load_template(THEME_DIR . '/app/functions/admin-ajax.php', true, true);
    load_template(THEME_DIR . '/app/Classes/Upgrade.php', true, true);
    add_action('admin_enqueue_scripts', 'soft_enqueue_scripts');
    /**
     * Register main Scripts and Styles
     */
    function soft_enqueue_scripts()
    {
        global $pagenow;
        wp_register_style('admin-style', get_template_directory_uri() . '/app/Admin/assets/css/' . (is_rtl() ? "rtl" : "ltr") . '.css', array(), '', false);
        wp_register_style('admin-alert', get_template_directory_uri() . '/app/Admin/assets/css/' . (is_rtl() ? "alert-rtl" : "alert-ltr") . '.css', array(), '', false);
        if (
            isset($_GET['page']) && strpos($_GET['page'], "softdown") !== false ||
            in_array($pagenow, ["post-new.php", "post.php", "term.php"])
        ) {
            wp_enqueue_style('admin-style');

        } elseif ($pagenow == "nav-menus.php" || $pagenow == 'widgets.php') {
            wp_enqueue_style('admin-style');
            wp_enqueue_media();
        } elseif (($pagenow == 'post-new.php') || ($pagenow == 'post.php') || ($pagenow == 'term.php')) {
            wp_enqueue_style('admin-style');
        }
        wp_localize_script('wp-api', 'wpApiSetting', array(
            'root' => esc_url_raw(rest_url()),
            'nonce' => wp_create_nonce('wp_rest')
        ));
        wp_enqueue_style('admin-alert');
        wp_enqueue_script('admin-js');
    }

    /**
     * Allowed Mime Types
     *
     * @since 1.0
     *
     * @param array $existing_mimes A list of all the existing MIME types
     * @return array A list of all the new MIME types appended
     */
    function soft_allowed_mime_types($existing_mimes = array())
    {
        $existing_mimes['zip'] = 'application/zip|application/octet-stream';
        $existing_mimes['exe'] = 'application/exe';
        $existing_mimes['apk'] = 'application/vnd.android.package-archive';
        $existing_mimes['msi'] = 'application/x-ole-storage';
        $existing_mimes['7z'] = 'application/x-7z-compressed';
        $existing_mimes['rar'] = 'application/rar';
        $existing_mimes['tar'] = 'application/x-tar';
        $existing_mimes['tgz'] = 'application/x-tar-gz';
        $existing_mimes['img|iso'] = 'application/img';
        $existing_mimes['gz|gzip'] = 'application/x-gzip';
        $existing_mimes['svg'] = 'svg/xml';
        return $existing_mimes;
    }
    add_filter('upload_mimes', 'soft_allowed_mime_types');

    /**
     * Allow uploading restricted files
     */
    function soft_unrestricted_upload_filter($caps, $cap)
    {
        if ($cap == 'unfiltered_upload') {
            $caps = array();
            $caps[] = $cap;
        }
        return $caps;
    }
    add_filter('map_meta_cap', 'soft_unrestricted_upload_filter', 0, 2);
}

/**
 * Install default theme settings
 */
add_action('after_switch_theme', 'soft_proceed_theme_setup', 10, 2);
function soft_proceed_theme_setup($oldtheme_name, $oldtheme)
{

    /**
     * Check theme compatibility
     */
    // Minimum required version.
    define('THEME_REQUIRED_PHP_VERSION', '8.1');
    // Compare versions.
    global $isPhpOutdated;
    $isPhpOutdated = version_compare(phpversion(), THEME_REQUIRED_PHP_VERSION ?? "", '<');
    if ($isPhpOutdated) {
        // Theme not activated info message.
        add_action('admin_notices', 'my_admin_notice');
        function my_admin_notice()
        {
            global $isPhpOutdated;
            ?>
            <div class="update-nag">
                <?php if ($isPhpOutdated): ?>
                    <?php echo (__('You need to update your PHP version to run ', 'sd') . THEME_NAME); ?>
                    <?php _e('Actual version is', 'sd') ?> <strong><?php echo phpversion(); ?></strong>,
                    <?php _e('required is', 'sd') ?> <strong><?php echo THEME_REQUIRED_PHP_VERSION; ?></strong>
                <?php endif; ?>
            </div>
            <?php
        }
        // Switch back to previous theme.
        switch_theme($oldtheme->stylesheet);
        return false;
    }
    if (!get_option('softdown_ver') && !get_option('soft_options')) {
        # Store the DB theme's version ----------
        update_option('softdown_ver', THEME_VER);
        if (!get_option("soft_options")) {
            update_option("soft_options", soft_upgrade()->defaultOptions());
        }
    }
    // Delete old saved cache
    cache()->flush();
}

/**
 * Custom Admin Bar Menus
 */
function soft_admin_bar()
{
    global $wp_admin_bar;

    if (current_user_can('switch_themes')) {
        $wp_admin_bar->add_menu(array(
            'parent' => 0,
            'id' => 'softdown-menu',
            'title' => sprintf(
                '<a href="%1$s"><div id="sd-ab-icon" class="ab-item"><span class="screen-reader-text">%2$s</span></div></a>',
                admin_url('admin.php?page=softdown_dashboard'),
                __('SoftDown Dashboard', 'sd')
            )
        ));
        $wp_admin_bar->add_menu(array(
            'parent' => 'softdown-menu',
            'id' => 'softdown-sub',
            'title' => sprintf(
                '<a href="%1$s" class="icon-cog">%2$s</a>',
                admin_url('admin.php?page=softdown_dashboard'),
                __('Theme settings', 'sd')
            )
        ));
        $wp_admin_bar->add_menu(array(
            'parent' => 'softdown-menu',
            'id' => 'import-export',
            'title' => sprintf(
                '<a href="%1$s" class="icon-export">%2$s</a>',
                admin_url('admin.php?page=softdown_import'),
                __('Migrate settings', 'sd')
            )
        ));
        $wp_admin_bar->add_menu(array(
            'parent' => 'softdown-menu',
            'id' => 'demos',
            'title' => sprintf(
                '<a href="%1$s" class="icon-eye">%2$s</a>',
                admin_url('admin.php?page=softdown_demos'),
                __('Theme demos', 'sd')
            )
        ));
        $wp_admin_bar->add_menu(array(
            'parent' => 'softdown-menu',
            'id' => 'googleplay',
            'title' => sprintf(
                '<a href="%1$s" class="icon-googleplay">%2$s</a>',
                admin_url('admin.php?page=softdown_googleplay'),
                __('Google Play', 'sd')
            )
        ));
        $wp_admin_bar->add_menu(array(
            'parent' => 'softdown-menu',
            'id' => 'zabout',
            'title' => sprintf(
                '<a href="%1$s" class="icon-question-circle-o">%2$s</a>',
                admin_url('admin.php?page=softdown_about'),
                __('About', 'sd')
            ),
        ));
    }
}
add_action('wp_before_admin_bar_render', 'soft_admin_bar');

/**
 * Add extra columns to posts table
 */
add_filter('manage_posts_columns', 'posts_column_views');
add_filter('manage_edit-post_sortable_columns', 'posts_sortable_column_views');
add_action('manage_posts_custom_column', 'posts_custom_column_views', 5, 2);
function posts_column_views($columns)
{
    $columns['soft_views'] = __('Views', 'sd');
    return $columns;
}
function posts_sortable_column_views($columns)
{
    $columns['soft_views'] = 'soft_views';
    return $columns;
}
function posts_custom_column_views($column_name, $id)
{
    if ($column_name === 'soft_views') {
        $get_meta = get_post_meta(get_the_ID());
        $views = !empty($get_meta['soft_views'][0]) ? $get_meta['soft_views'][0] : '0';
        $icon = 'eye';
        if (!empty($get_meta['soft_post_type'][0]) && $get_meta['soft_post_type'][0] === 'software') {
            $icon = 'download';
        }
        echo '<span class="views-sortable icon-' . $icon . '">' . $views . '</span>';
    }
}
add_action('pre_get_posts', 'posts_orderby');
function posts_orderby($query)
{
    if (!is_admin())
        return;

    $orderby = $query->get('orderby');

    if ('soft_views' == $orderby) {
        $query->set('meta_key', 'soft_views');
        $query->set('orderby', 'meta_value_num');
    }
}

/**
 * Return post views
 * @var integer $id (post->ID)
 */
function getPostViews($id)
{
    $meta = get_post_meta($id, 'soft_views', true);
    if (!empty($meta)) {
        return $meta;
    }
}

/**
 *
 */
add_action('admin_footer', 'soft_output_vue_code', 100);
function soft_output_vue_code()
{
    global $pagenow;
    $screen = get_current_screen();
    $soft_trans = array(
        "shortcode_soft" => __('QALAB.DEV', 'sd'),
        "shortcode_box" => __('Box', 'sd'),
        "shortcode_post" => __('Add post', 'sd'),
        "shortcode_post_type" => __('Post type', 'sd'),
        "shortcode_post_id" => __('Post ID', 'sd'),
        "shortcode_style" => __('Style', 'sd'),
        "shortcode_shadow" => __('Shadow', 'sd'),
        "shortcode_info" => __('Info', 'sd'),
        "shortcode_success" => __('Success', 'sd'),
        "shortcode_warning" => __('Warning', 'sd'),
        "shortcode_error" => __('Error', 'sd'),
        "shortcode_download" => __('Download', 'sd'),
        "shortcode_note" => __('Note', 'sd'),
        "shortcode_right" => __('Right', 'sd'),
        "shortcode_left" => __('Left', 'sd'),
        "shortcode_center" => __('Center', 'sd'),
        "shortcode_width" => __('Width', 'sd'),
        "shortcode_content" => __('Content', 'sd'),
        "shortcode_button" => __('Button', 'sd'),
        "shortcode_color" => __('Color', 'sd'),
        "shortcode_link" => __('Link', 'sd'),
        "shortcode_text" => __('Text', 'sd'),
        "shortcode_icon" => __('Icon', 'sd'),
        "shortcode_vertical" => __('Vertical', 'sd'),
        "shortcode_horizontal" => __('Horizontal', 'sd'),
        "shortcode_opened" => __('Opened', 'sd'),
        "shortcode_closed" => __('Closed', 'sd'),
        "shortcode_south" => __('South', 'sd'),
        "shortcode_lists" => __('Lists', 'sd'),
        "shortcode_star" => __('Star', 'sd'),
        "shortcode_check" => __('Check', 'sd'),
        "shortcode_remove" => __('Cons', 'sd'),
        "shortcode_ad" => __('Ads', 'sd'),
        "shortcode_ad1" => __('Ads Shortcode 1', 'sd'),
        "shortcode_ad2" => __('Ads Shortcode 2', 'sd'),
        "shortcode_ad3" => __('Ads Shortcode 3', 'sd'),
        "shortcode_add_content" => __('Add content here', 'sd'),
        "shortcode_button" => __('Button', 'sd'),
        "shortcode_color" => __('Color', 'sd'),
        "shortcode_red" => __('Red', 'sd'),
        "shortcode_orange" => __('Orange', 'sd'),
        "shortcode_blue" => __('Blue', 'sd'),
        "shortcode_green" => __('Green', 'sd'),
        "shortcode_black" => __('Black', 'sd'),
        "shortcode_gray" => __('Gray', 'sd'),
        "shortcode_white" => __('White', 'sd'),
        "shortcode_pink" => __('Pink', 'sd'),
        "shortcode_purple" => __('Purple', 'sd'),
        "shortcode_size" => __('Size', 'sd'),
        "shortcode_small" => __('Small', 'sd'),
        "shortcode_medium" => __('Medium', 'sd'),
        "shortcode_big" => __('Big', 'sd'),
        "shortcode_new_window" => __('New window', 'sd'),
        "shortcode_nofollow" => __('No follow attribute', 'sd'),
        "shortcode_h1" => __('h1', 'sd'),
        "shortcode_h2" => __('h2', 'sd'),
        "shortcode_h3" => __('h3', 'sd'),
        "shortcode_h4" => __('h4', 'sd'),
        "shortcode_title" => __('Title', 'sd'),
        "shortcode_custom_title" => __('Custom Title', 'sd'),
        "shortcode_format" => __('Title format', 'sd'),
        "shortcode_font_size" => __('Font size', 'sd'),
        "shortcode_background_color" => __('Background color', 'sd'),
        "text_alignement" => __('Text Alignement', 'sd'),
        "align_right" => __('Align right', 'sd'),
        "align_center" => __('Align center', 'sd'),
        "align_left" => __('Align left', 'sd'),
        "os-archive" => __('OS archive page', 'sd'),
    );
    wp_register_script('fontello-icons', get_template_directory_uri() . '/app/Admin/assets/js/glyphs.js', false, THEME_VER, true);
    wp_enqueue_style('fontello-icons', get_template_directory_uri() . '/app/Admin/assets/css/icons.css', false, THEME_VER);
    wp_register_script('backend', get_template_directory_uri() . '/app/Admin/assets/js/backend.js', false, THEME_VER, true);

    if (is_admin()) {
        if ($pagenow == "nav-menus.php" || $pagenow == 'widgets.php') {
            $config = [
                // Add Metaboxes, $this->postMetabox->getFields($post->ID)
                'assets_path' => soft_asset_path(),
                'home_url' => home_url(''),
                'baseDomain' => home_url(''),
                'nonce' => wp_create_nonce("soft_nonce"),
                'blogname' => get_bloginfo('name'),
                'theme_ver' => THEME_VER,
                'theme_name' => THEME_NAME,
                'current_year' => date('Y'),
                'translation' => soft_translation('dashboard'),
                'default_icons' => IconsGenerator::init()->getIcons(),
                'soft_fonts' => get_option('soft_fonts', []),
                'ajaxurl' => admin_url('admin-ajax.php'),
                'isRtl' => is_rtl(),
                'action' => "",
                'is_wordpress' => true,
                'secure' => true,
                "settings" => [],
                "plateform" => "wp",
                "env" => [
                    "post_max_size" => ini_get('post_max_size')
                ],
                "user" => [
                    "roles" => (array) wp_get_current_user()->roles
                ]
            ];
            $config = apply_filters("vue_config", $config);
            ?>
            <div id="soft_options">
                <script>
                    window.soft_data = <?php echo json_encode([
                        "config" => $config
                    ]) ?>;
                </script>
                <div id="app">
                    <icons></icons>
                    <flash></flash>
                </div>
            </div>
            <?php wp_enqueue_script('backend');
        }
        wp_enqueue_script('fontello-icons');
        wp_enqueue_style('fontello-icons');
        wp_localize_script('backend', 'soft_trans', $soft_trans);
    }
}

add_filter('rest_prepare_taxonomy', "soft_hide_developer_taxonomy", 10, 3);
function soft_hide_developer_taxonomy($response, $taxonomy, $request)
{
    $context = !empty($request['context']) ? $request['context'] : 'view';
    // Context is edit in the editor
    if ($context === 'edit' && $taxonomy->meta_box_cb === false) {

        $data_response = $response->get_data();

        $data_response['visibility']['show_ui'] = false;

        $response->set_data($data_response);
    }
    return $response;
}