<?php
global $block, $post;
$block = soft_option("related_software", []);
$block['id'] = soft_option("related_software.id", "block_grid");
$block['unique'] = soft_option('related_software.unique', soft_rand(8));
$block['title'] = soft_option('related_software.title');
$block['perPage'] = castToInteger(soft_option('related_software.number', 5));
$block['exclude'] = [$post->ID];
$block['orderby'] =  post_option("related.orderby", "views");
$block['order'] =  post_option("related.order", "DESC");
$block['post_type'] = "software";
$block['system'] = get_soft_system();
$block = wp_parse_args( $args, $block);
$relatedOn = post_option("related.on", "default");
if($relatedOn == "custom"){
	$apps = post_option("related.posts");
	if(!empty($apps)){
		$block['include'] = $apps;
		$block['system'] = null;
	}
}
elseif($relatedOn == "categories"){
	$term = post_option("related.categories.id");
	if(!empty($term)){
		$block['category'] = $term;
		$block['system'] = null;
	}
}
elseif($relatedOn == "developer"){
	$term = post_option("related.developer.id");
	if(!empty($term)){
		$block['category'] = $term;
		$block['system'] = null;
	}
}
elseif($relatedOn == "tag"){
	$term = post_option("related.tag.id");
	if(!empty($term)){
		$block['category'] = $term;
		$block['system'] = null;
	}
}
elseif($relatedOn == "category"){
	$term = post_option("related.category.id");
	if(!empty($term)){
		$block['category'] = $term;
		$block['system'] = null;
	}
}
else{
	$tax = soft_option("enable_apps_category") && get_post_type() == "software" ? 'categories' : 'category';
	$taxes = get_the_terms($post->ID, $tax);
	$taxes_ids = array();
	if (empty($taxes)) return false;
		foreach($taxes as $tax) $taxes_ids[] = $tax->term_id;
	$block['category'] = $taxes_ids;
}
block()->set($block)->render();