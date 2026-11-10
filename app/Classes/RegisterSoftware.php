<?php

if ( ! defined( 'ABSPATH' ) ) exit;

add_action('init', 'register_software');
function register_software()
{
    $taxes = ['post_tag'];
    if(soft_option('enable_apps_category')){
        $taxes[] = 'categories';
    }else{
        $taxes[] = 'category';
    }
    if(soft_option('enable_developer')){
        $taxes[] = 'developer';
    }
    $labels = array(
        'name'                  => __('Softwares', 'sd'),
        'singular_name'         => __( 'Software', 'sd'),
        'menu_name'             => __( 'Softwares', 'sd'),
        'name_admin_bar'        => __( 'Software', 'sd'),
        'add_new'               => __( 'Add New', 'sd'),
        'add_new_item'          => __( 'Add New Software', 'sd'),
        'new_item'              => __( 'New Software', 'sd'),
        'edit_item'             => __( 'Edit Software', 'sd'),
        'view_item'             => __( 'View Software', 'sd'),
        'all_items'             => __( 'All Softwares', 'sd'),
        'search_items'          => __( 'Search Softwares', 'sd'),
        'parent_item_colon'     => __( 'Parent Softwares', 'sd'),
        'not_found'             => __( 'No softwares found.', 'sd'),
        'not_found_in__ash'     => __( 'No softwares found in Trash.', 'sd'),
    );
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'software'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'map_meta_cap'       => true,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-download',
        'show_in_rest'       => true,
        'supports'           => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments'),
        'taxonomies'          => $taxes,
        'feeds' => true,
    );
    register_post_type( 'software', $args );
}