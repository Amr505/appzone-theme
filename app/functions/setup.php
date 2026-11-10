<?php

use Softdown\Admin\Dashboard\Helpers\Form;
use Softdown\Classes\ThemeUpdater;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Theme setup
 */
if ( ! function_exists( 'soft_setup' ) ) {
	function soft_setup() {
	    load_theme_textdomain( 'sd', get_template_directory() . '/languages' );
	    add_theme_support( 'automatic-feed-links' );
	    add_theme_support( 'post-thumbnails' );
	    add_theme_support( 'title-tag' );
	    add_image_size( 'soft-image-small', 75, 55, true );
	    add_image_size( 'soft-image-medium', 120, 70, true );
	    add_image_size( 'soft-image-large', 250, 175, true );
	    add_image_size( 'software-logo-small', 55, 55, true );
	    add_image_size( 'software-logo-medium', 85, 85, true );
	    register_nav_menus( array(
	        'primary' => __('Primary Menu', 'sd' ),
	        'footer' => __( 'Footer Navigation', 'sd' ),
	    ) );
	    add_filter( 'bbp_no_breadcrumb', '__return_true' );
	}
}
add_action( 'after_setup_theme', 'soft_setup' );


function allow_pres() {
	global $allowedtags;
	$allowedtags['p'] = array('class'=>array());
	$allowedtags['span'] = array('class'=>array());
}
// Add WordPress hook to use the function
add_action('init', 'allow_pres', 11);

/**
 * Output custom header codes
 */
add_action('soft_header_codes', 'soft_custom_header_codes', 10);
function soft_custom_header_codes(){
	if(soft_option('custom_header_code')) :
	echo htmlspecialchars_decode( soft_option('custom_header_code') ) , "\n";
	endif;
	if(soft_option('style.custom')) :
		echo htmlspecialchars_decode( soft_option('style.custom') ) , "\n";
	endif;
	
	if(soft_option("inline_css")){
		$style = is_rtl(  ) ? "style-rtl.css" : "style.css";
		$parent_style = get_template_directory() . "/" . $style;
		$child_style = get_stylesheet_directory() . "/" . $style;
		$output = null;
		if(file_exists($parent_style)){
			$output .= file_get_contents($parent_style);
		}
		if(file_exists($child_style) && $parent_style !== $child_style){
			$output .= file_get_contents($child_style);
		}
		if(!empty($output)){
			$output = preg_replace('/^\s+/m', '', $output);
			echo "<style type=\"text/css\">" . preg_replace('!/\*.*?\*/!s', '', $output) . "</style>";
		}
		get_template_part('app/parts/style');
	}
	else{
		get_template_part('app/parts/style');
	}
}

/**
 * Dequeue styles
 */
function soft_denqueue_scripts(){
    if(!is_admin()){
		if(soft_option("inline_css")){
			wp_dequeue_style( 'parent-style' );
			wp_dequeue_style( 'child-style' );
		}
    }
} 
add_action( 'wp_enqueue_scripts', 'soft_denqueue_scripts', 99999999 );

function abort_loading_rtl_stylesheet() {
    if(!is_admin()){
		if(soft_option("inline_css")){
			remove_action( 'wp_head', 'locale_stylesheet' );
		}
    }
}
add_action( 'init', 'abort_loading_rtl_stylesheet' );

/**
 * Output custom footer codes
 */
add_action('soft_footer_codes', 'soft_custom_footer_codes', 10);
function soft_custom_footer_codes(){
	if(soft_option('custom_footer_code')) :
	echo htmlspecialchars_decode( soft_option('custom_footer_code') ) , "\n";
	endif;
}

/**
 * Output custom breadcrumbs
 */
add_action('soft_breadcrumbs', 'soft_breadcrumbs_action', 10, 1);
function soft_breadcrumbs_action($position = "start"){
	ob_start(); 
	get_template_part( 'app/views/common/breadcrumbs', null, ["position" => $position] );
	$output = ob_get_clean();
	$breadcrumbs = apply_filters( "soft_breadcrumbs_filter", $output);
	echo $breadcrumbs;
}

/*
 * For facebook & Google + share
 */
add_action('wp_head', 'soft_wp_head');
function soft_wp_head() {
	if(!is_admin()){
		if(is_singular() && soft_option('open_graph') && ( !function_exists('bp_current_component') || (function_exists('bp_current_component') && !bp_current_component() ) ) ) soft_open_graph();
	}
}

/**
 * Add canonical urls for specific pages
 */
add_action('wp_head', 'soft_canonical');
function soft_canonical() {
	global $wp;
	$first = parse_str((string) ($wp->matched_query ?? ''), $results);
	$path = null;
	foreach($results as $key => $value){
		$path .= $value . '/';
	}
	if(is_version()){
		echo "<link rel=\"canonical\" href=".home_url('versions/' . $path).">";
	}elseif(is_download()){
		echo "<link rel=\"canonical\" href=".home_url(''.soft_option("download_path", "download").'/' . $path).">";
	}
}

add_filter('embed_oembed_html', 'my_embed_oembed_html', 99, 4);
function my_embed_oembed_html($html, $url, $attr, $post_id) {
	return '<div class="embed-container">' . $html . '</div>';
}
add_action( 'wp_footer', 'soft_wp_footer' );
function soft_wp_footer()
{
	if(soft_option('custom_header_code')) :
	echo htmlspecialchars_decode( soft_option('footer_code') ) , "\n";
	endif;
}

add_action( 'pre_get_posts', 'soft_pre_get_posts', 1 );

if ( ! function_exists( 'soft_pre_get_posts' ) ) {
	function soft_pre_get_posts( $query ) {
		$post_types = ['post', 'software'];
		if(soft_option('soft_info_page')){
			$post_types[] = 'page';
		}
		// check if the user is requesting an admin page
		// or current query is not the main query
		if ( is_admin() || ! $query->is_main_query() ){
			return;
		}
		
		// add meta_query elements
		if( !empty( get_query_var( 'softname' )) || !empty( get_query_var( 'versions' ))){
			$var = urldecode(get_query_var( 'softname', null ) ?? get_query_var( 'versions' ));
			if(is_download() || is_version()){
				if(soft_option("download_path_var", "name") == "id"){
					$query->set('p', $var);
				}
				else{
					$query->set('name', $var);
				}
			}
			$query->set('post_type', $post_types);
		}
		if(is_single() && !empty(get_query_var('software'))){
			global $wp;
			$system = array_filter(explode('/', $wp->request));
			$system = $system[0];
			$query->set('meta_key', 'soft_system');
			$query->set('meta_value', $system);
		}
		// Exclude pages from search
		if ($query->is_search) {
			$query->set('post_type', $post_types);
			$query->set('orderby', 'type');
		}
		if($query->is_category){
			$query->set('post_type', $post_types);
		}
		if($query->is_tax || $query->is_category){
			$term = get_queried_object();
			$perPage = soft_option('category.perpage', 15);
			$orderby = soft_option("category.orderby", "modified");
			$order = soft_option("category.order", "DESC");
			if($term->taxonomy == "categories"){
				$perPage = soft_option('apps_category.perpage', $perPage);
				$orderby = soft_option('apps_category.orderby', $orderby);
				$order = soft_option('apps_category.order', $order);
			}
			elseif($term->taxonomy == "developer"){
				$perPage = soft_option('developer.perpage', $perPage);
				$orderby = soft_option('developer.orderby', $orderby);
				$order = soft_option('developer.order', $order);
			}
			if( 'views' == $orderby ) {
				$query->set('meta_key', 'soft_views');
				$query->set('orderby', 'meta_value_num');
			}else{
				$query->set('orderby',$orderby);
			}
			$query->set( 'posts_per_page', $perPage);
			$query->set( 'order', $order);
		}
		if($query->is_tag()){
			$query->set('post_type', $post_types);
			$query->set( 'posts_per_page', soft_option('tag_perpage') );
		}
		return $query;
	}
}

/**
 * Rewrite rule for download page
 */
add_action('init', 'soft_download_rewrite_rule', 10, 0);
if(!function_exists("soft_download_rewrite_rule")){
	function soft_download_rewrite_rule() {
		add_rewrite_tag('%softname%', '([^&]+)');
		add_rewrite_tag('%versions%', '([^&]+)');
		add_rewrite_tag('%version%', '([^&]+)');
		$downloadPath = soft_option("download_path", "download");
		add_rewrite_rule('^'.$downloadPath.'/([^/]*)/([^/]*)/?','index.php?softname=$matches[1]&version=$matches[2]','top');
		add_rewrite_rule('^'.$downloadPath.'/([^/]*)/?','index.php?softname=$matches[1]','top');
		add_rewrite_rule('^versions/([^/]*)/?','index.php?versions=$matches[1]','top');
	}
}

if(!function_exists("soft_download_template")){
	/**
	 * Template filter for download page
	 */
	function soft_download_template($template)
	{
		$ct = !empty(get_query_var('softname', false)) ? 'download' : (!empty(get_query_var('versions', false)) ? 'versions' : false);
		if (false === $ct) {
			return $template;
		}
		return get_query_template($ct);;
	}
}
add_filter('template_include', 'soft_download_template');

// Exckude download page from indexing
add_filter('wpseo_robots', 'yoast_no_noindex', 999);
function yoast_no_noindex($string= "") {
	if (is_download() || is_version()) {
		$string= "noindex,follow";
	}
	return $string;
}

/**
 * Add custom sections tags
 */
add_action('init', 'sections_rewrite_tags', 10, 0);
function sections_rewrite_tags() {
	foreach(soft_option("os", []) as $os){
		add_rewrite_tag('%'.$os["slug"].'%', '([^&]+)');
	}
}

/**
 * Add custom rewrite rule for software posts
 */
add_action('init', 'sections_rewrite_rule', 10, 0);
function sections_rewrite_rule() {
	foreach(soft_option("os", []) as $os){
		add_rewrite_rule('^'.$os["slug"].'/(?!page)([^/]*)(?!.*/feed$).*','index.php?software=$matches[1]','top');
		add_rewrite_rule('^'.$os["slug"].'/(?!page)([^/]+)/(feed|rdf|rss|rss2|atom|software)/?$','index.php?software=$matches[1]&feed=$matches[2]','top');
	}
}

/**
 * Post link Filter
 */
add_filter( 'post_type_link', 'change_soft_link', 10, 2 );
if(!function_exists("change_soft_link")){
	function change_soft_link( $url, $post ) {
		if ( 'software' == get_post_type($post) ) {
			$system = get_post_meta($post->ID, 'soft_system', true);
			// If $url contains %postname% placeholder
			if ( false !== strpos( $url, '%postname%' ) ) {
				$slug = '%postname%';
			} elseif ( $post->post_name ) {
				$slug = $post->post_name;
			} else {
				$slug = sanitize_title( $post->post_title );
			}
			$url = home_url($system.'/'.$slug.'/');
		}
		return $url;
	}
}

/**
 * Load custom template for post that have soft infos
 */
function get_custom_post_type_template($single_template) {
     global $post;
     $get_meta = get_post_custom($post->ID);
     if (!empty($get_meta['soft_post_type'][0]) && $get_meta['soft_post_type'][0] === 'software') {
		
        $software_template = locate_template( '/single-software.php', false, true );
        if (file_exists($software_template)) {
        	$single_template = $software_template;
        }
     }
     return $single_template;
}
add_filter( 'single_template', 'get_custom_post_type_template' );
add_filter( 'page_template', 'get_custom_post_type_template' );

/**
 * Load custom template according to term layout
 */
add_filter( 'category_template', 'soft_category_template', 99 );
function soft_category_template( $template ) {

   $selected_layout = get_term_meta( get_queried_object_id(), 'layout', true);
	 if ($selected_layout === 'software') {
		$new_template = locate_template( array( 'taxonomy-categories.php' ) );
		if ( '' != $new_template ) {
			return $new_template;
		}
	}
	return $template;
}

/**
 * Activate categories and tags in pages
 * if software info box is activated in pages
 */
function soft_add_cat_pages() {
	if(soft_option('soft_info_page') && soft_option('post_category') && empty(get_meta('soft_builder'))){
	    // Add tag metabox to page
	    register_taxonomy_for_object_type('post_tag', 'page');
	    // Add category metabox to page
	    register_taxonomy_for_object_type('category', 'page');
	}
}
 // Add to the admin_init hook of your theme functions.php file
add_action( 'init', 'soft_add_cat_pages' );

//Insert ads in post automatically.
add_filter( 'the_content', 'soft_insert_post_ads' );
function soft_insert_post_ads( $content ) {
	$ad = soft_banner('auto', get_post_type(), false, true);
	if(empty($ad)){
		return $content;
	}
	$interval = get_meta("after", $ad, 2);
	$insertion_count = get_meta("number", $ad, 3);
    $ad_code = soft_banner('auto', get_post_type(), false);
    if ( is_single() && ! is_admin() ) {
        return soft_insert_after_paragraph( $ad_code, (int)$interval, $content, $insertion_count );
    }
    return $content;
}

// Function responsible for ads injecting
function soft_insert_after_paragraph( $insertion, $interval, $content, $max = 9999 ) {
    $closing_p = '</p>';
    $paragraphs = explode( $closing_p, $content );
    $count = $inserted_times = 0;
    $insertion_count = $interval;
    foreach ($paragraphs as $index => $paragraph) {
    	$count++;
    	if($inserted_times >= $max){
    		continue;
    	}
        if ( trim( $paragraph ) ) {
            $paragraphs[$index] .= $closing_p;
        }
        if ( $insertion_count == $count) {
        	$inserted_times++;
        	$insertion_count += $interval;
            $paragraphs[$index] .= $insertion;
        }
    }
    return implode( '', $paragraphs );
}

// Customize body classes
add_filter( 'body_class', 'soft_add_custom_classes' );
function soft_add_custom_classes( $classes ) {
	global $soft_page;
	$current_page = $soft_page;
    $extra = [];
	if(null == $current_page){
		if ( is_front_page()) {
			$current_page = 'home';
		}
		elseif ( is_page()) {
			$current_page = 'page';
		}
		elseif ( is_single() ) {
			$current_page = get_soft_post_type() == "software" ? "software" : 'post';
		}
		elseif ( is_search() ) {
			$current_page = 'search';
		}
		elseif( is_category()){
			$current_page = 'category';
		}
		elseif( is_tax("developer")){
			$current_page = 'developer';
		}
		elseif( is_tax("categories")){
			$current_page = 'apps_category';
		}
		elseif( is_tag()){
			$current_page = 'tag';
		}
		elseif( is_os()){
			$current_page = 'os';
		}elseif(is_download()){
			$current_page = 'download';
			$extra[] = 'download-template';
		}elseif(is_version()){
			$current_page = 'version version-template';
			$extra[] = 'version-template';
		}
	}
    $class = 'template-' . soft_option($current_page.'_template', 'left').'-sidebar';
    if($current_page){
    	array_push($classes, $class);
    }
    if(!empty($extra)){
    	$classes = array_merge($classes, $extra);
    }
    return $classes;
}

// Customize download & version page title
add_filter( 'pre_get_document_title', 'soft_title', 10, 2 );
function soft_title($title){
	global $post;
	if(!$post){
		return $title;
	}
	$common_title = !empty(soft_info("name", null, $post->ID)) ? soft_info("name", null, $post->ID) : get_the_title($post);
	if(!empty($common_title)){
		$common_title = " ".$common_title;
	}
	if(is_download()){
		return __("Download", 'sd') . " " . "{$common_title}" . " - " . get_bloginfo("name");
	}
	elseif(is_version()){
		return __("Releases of", 'sd')."{$common_title}" . " - " . get_bloginfo("name");
	}
	return $title;
}

add_filter( 'the_title', 'soft_filter_title');
function soft_filter_title($title){
	$subst_vars = array(':year');
	$subst_val  = array(soft_option("post_year", date("Y")));
	return str_replace( $subst_vars , $subst_val , $title);
}

add_action( 'init', 'check_activation_and_update' );
function check_activation_and_update()
{
	if(home_url() !== "https://softdown.test"){
		$themeDetails = new Form("softdown_info");
		if($themeDetails->last_check){
			$lastCheckTamps = \DateTime::createFromFormat("Y-m-d:H:i:s", $themeDetails->last_check);
			if ($lastCheckTamps === false) {
				return;
			}
			$now = new \DateTime;
			$diff = date_diff($now, $lastCheckTamps);
			if($diff->h > 1 || $diff->days > 0){
				if($themeDetails->auto_update){
					try {
						(new ThemeUpdater($themeDetails))->update();
					} catch (\Throwable $th) {
						if (defined('WP_DEBUG') && WP_DEBUG) {
							error_log('[SoftDown] Auto-update failed: ' . $th->getMessage());
						}
					}
				}
			}
		}
	}
}

function soft_search_by_title_only( $search, $wp_query )
{
    global $wpdb;
 
    if ( empty( $search ) )
        return $search;
 
    $q = $wp_query->query_vars;    
    $n = ! empty( $q['exact'] ) ? '' : '%';
 
    $search =
    $searchand = '';
 
    foreach ( (array) $q['search_terms'] as $term ) {
        $term = esc_sql( like_escape( $term ) );
        $search .= "{$searchand}($wpdb->posts.post_title LIKE '{$n}{$term}{$n}')";
        $searchand = ' AND ';
    }
 
    if ( ! empty( $search ) ) {
        $search = " AND ({$search}) ";
        if ( ! is_user_logged_in() )
            $search .= " AND ($wpdb->posts.post_password = '') ";
    }
 
    return $search;
}
add_filter( 'posts_search', 'soft_search_by_title_only', 500, 2 );

add_action( 'the_post', 'check_post_auto_update' );
function check_post_auto_update( $post ) {
	if(soft_option("post_update_disable")){
		return;
	}
	$interval = post_option("post_update.interval");
	if(!empty($interval) && is_numeric($interval)){
		$publishing = post_option("post_update.publishing");
		$updating = post_option("post_update.updating");
		if($publishing || $updating){
			$currentDate = strtotime("now");
			$nextUpdate = strtotime(($publishing ? $post->post_date : $post->post_modified)." +".$interval." days");
			if($currentDate >= $nextUpdate){
				$time = current_time('mysql');
				if($publishing){
					wp_update_post(
						[
							'ID'            => $post->ID,
							'post_date'     => $time,
							'post_date_gmt' => get_gmt_from_date( $time )
						]
					);
				}
				else{
					wp_update_post(['ID' => $post->ID]);
				}
			}
		}
	}
}

function theme_activation_notice() {
	$themeDetails = get_option( "softdown_info" );
	if(version_compare(THEME_VER, soft_option( "latest_version", $themeDetails,  THEME_VER), "<")):?>
    <div class="alert f-col-6 mg-auto mg-t-20 info">
		<?php echo sprintf(__('There is a new update available! %1$s to update your theme.', "sd"), "<a href=\"".admin_url("admin.php?page=softdown_about")."\">".__("Click here", "sd")."</a>"); ?>
    </div>
	<?php
	endif;
}
add_action( 'admin_notices', 'theme_activation_notice' );