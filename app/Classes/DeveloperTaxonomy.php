<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Register developer taxonomy for software
 */
add_action('init', 'register_developer_taxonomy');
function register_developer_taxonomy()
{
	$labels = array(
        'name'              => _x( 'Developer', 'taxonomy general name', 'sd' ),
        'singular_name'     => _x( 'Developer', 'taxonomy singular name', 'sd' ),
        'search_items'      => __( 'Search developers', 'sd' ),
        'all_items'         => __( 'All developers', 'sd' ),
        'parent_item'       => __( 'Parent developer category', 'sd' ),
        'parent_item_colon' => __( 'Parent developer category', 'sd' ),
        'edit_item'         => __( 'Edit developer category', 'sd' ),
        'update_item'       => __( 'Update developer category', 'sd' ),
        'add_new_item'      => __( 'Add New developer category', 'sd' ),
        'new_item_name'     => __( 'New developer category Name', 'sd' ),
        'menu_name'         => __( 'Developers', 'sd' ),
    );
    $args = array(
        'hierarchical'          => true,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'show_admin_column'     => true,
        'show_in_nav_menus'     => true,
        'query_var'             => true,
        'rest_base'             => soft_option('developer_slug', 'developer'),
        'show_in_rest'          => true,
        'rewrite'               => array( 'slug' => soft_option('developer_slug', 'developer') ),
        'meta_box_cb'           => false
    );
    $screens = ['software', "post"];
    if(soft_option('enable_developer')){
        register_taxonomy( 'developer', $screens, $args );
    }
}