<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
global $post, $version_page;
$position = isset($args["position"]) ? $args["position"] : null;

$post_type = get_soft_post_type();
if(!soft_option("breadcrumbs.".$post_type.".enabled")){
	return;
}
$opening = '<div class="breadcrumbs ellipsis '.$position."\">";
$closing = '</div>';
$before = '<span class="current">';
$delimiter  = '<span class="delimiter">'.soft_option("breadcrumbs.".$post_type.".separator.symbol", "&#47;").'</span>';
$after = '</span>';
$output = '';
$output .= '<span id="crumbs">';
$homeLink = home_url();
$is_tax = is_tax() || is_category() || is_tag();
$title = $is_tax ? single_term_title( '', false): (is_front_page() ? soft_option("breadcrumbs.".$post_type.".hometext", __('Home', 'sd')) : get_the_title());
if(!is_front_page()){
	$output .= '<span><a class="crumbs-home" href="' . $homeLink . '">'.soft_option("breadcrumbs.".$post_type.".hometext", __('Home', 'sd')).'</a></span>' . $delimiter . '';
}
$tax = "category";
if(soft_option("enable_apps_category") && $post_type == "software" && $post->post_type === "softawre"){
	$tax = "categories";
}

if(!empty($post)){
	$terms = get_the_terms( $post->ID, $tax );
	if(null !== get_queried_object() && get_queried_object()->parent !== 0 && !is_wp_error( $terms ) && !empty( $terms ) ){
		$term = $terms[0];
		if( !is_wp_error( $cat_code = get_term_parents_list( $term->term_id, $term->taxonomy, ['separator' => $delimiter, 'inclusive' => !$is_tax]))){
			$output .=  $cat_code;
		}
	}
}
if(is_download()){
	$output .= '<a href="'.get_permalink().'">'.get_the_title().'</a><h1>' .  $delimiter . __('Download', 'sd') . "</h1>" . $after;
}
elseif(is_version()){
	$output .= '<a href="'.get_permalink().'">'.get_the_title().'</a><h1>' .  $delimiter . __('Versions', 'sd') . "</h1>" . $after;
}
else{
	$output .= $before . $title . $after;
}
$output .='</span>';
echo $opening . $output . $closing;
