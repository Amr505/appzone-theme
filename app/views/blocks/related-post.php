<?php
global $block, $post;
$block = soft_option("related_post", []);
$block['unique'] = soft_option('related_post.unique', soft_rand(8));
$block['perPage'] = castToInteger(soft_option('related_post.number', 5));
$block['exclude'] = [$post->ID];
$block['orderby'] =  post_option("related.orderby", "views");
$block['order'] =  post_option("related.order", "DESC");
$block['post_type'] = "post";
$relatedOn = post_option("related.on", "default");
if($relatedOn == "custom"){
	$posts = post_option("related.posts");
	if(!empty($posts)){
		$block['include'] = $posts;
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
	$taxes = get_the_terms($post->ID, "category");
	$taxes_ids = array();
	if (empty($taxes)) return false;
		foreach($taxes as $tax) $taxes_ids[] = $tax->term_id;
	$block['category'] = $taxes_ids;
}
block()->set($block)->render();