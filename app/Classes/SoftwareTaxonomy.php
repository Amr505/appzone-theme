<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Register custom taxonomy for software
 */
add_action('init', 'register_custom_taxonomy');
function register_custom_taxonomy()
{
	$labels = array(
        'name'              => _x( 'Apps categories', 'taxonomy general name', 'sd' ),
        'singular_name'     => _x( 'Apps category', 'taxonomy singular name', 'sd' ),
        'search_items'      => __( 'Search categories', 'sd' ),
        'all_items'         => __( 'All categories', 'sd' ),
        'parent_item'       => __( 'Parent category', 'sd' ),
        'parent_item_colon' => __( 'Parent category', 'sd' ),
        'edit_item'         => __( 'Edit category', 'sd' ),
        'update_item'       => __( 'Update category', 'sd' ),
        'add_new_item'      => __( 'Add New category', 'sd' ),
        'new_item_name'     => __( 'New category Name', 'sd' ),
        'menu_name'         => __( 'Apps category', 'sd' ),
    );
    $args = array(
        'hierarchical'          => true,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'show_admin_column'     => true,
        'show_in_nav_menus'     => true,
        'query_var'             => true,
        'rest_base'             => soft_option('apps_category_slug', 'apps'),
        'show_in_rest'          => true,
        'rewrite'               => array( 'slug' => soft_option('apps_category_slug', 'apps') ),
    );
    $screens = ['software'];
    if(soft_option("enable_apps_category")){
        register_taxonomy( 'categories', $screens, $args );
    }
}