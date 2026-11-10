<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$post_type = get_soft_post_type();
$mobEls = soft_option($post_type."_meta.mobile.elements");
$deskEls = soft_option($post_type."_meta.desktop.elements");
$meta_elements = array_fill_keys(array_unique(array_merge($deskEls, ["author", "date", "rating", "category", "comments", "release"])), "");
if(!empty($mobEls) || !empty($deskEls)):
?>
<div class="software-meta">
<?php
if(isset($meta_elements["author"])){
	$meta_elements["author"] = "<span class=\"user icon-user".((!in_array("author", $deskEls) ? " no-desk" : "") . (!in_array("author", $mobEls) ? " no-mob" : ""))."\">
		<span>
			".get_the_author()."
		</span>
	</span>";
}
if(isset($meta_elements["date"])){
	$meta_elements["date"] = "<span class=\"date icon-clock".((!in_array("date", $deskEls) ? " no-desk" : "") . (!in_array("date", $mobEls) ? " no-mob" : ""))."\">
		<span>
			".(soft_option("software_time") === "modified_time" ? get_the_modified_time(get_option('date_format')) : get_the_time(get_option('date_format')))."
		</span>
	</span>";
}
if(isset($meta_elements["comments"])){
	ob_start();
	?>
	<span class="software-comments icon-comment<?php echo ((!in_array("comments", $deskEls) ? " no-desk" : "") . (!in_array("comments", $mobEls) ? " no-mob" : "")); ?>">
		<span>
			<?php comments_popup_link( __('Add comment', "sd") , __('Comment', "sd"), __( '% Comments', "sd" ) ); ?>
		</span>
	</span>
	<?php
	$meta_elements["comments"] = ob_get_clean();
}
if(isset($meta_elements["rating"]) && $post_type == "software"){
	$meta_elements["rating"] = "<span class=\"rate icon-star".((!in_array("rating", $deskEls) ? " no-desk" : "") . (!in_array("rating", $mobEls) ? " no-mob" : ""))."\">
		<span>
			".soft_rating()->prepare(null)->average()."
		</span>
	</span>";
}
if(isset($meta_elements["release"]) && $post_type == "software"){
	$specs = soft_option("specs", []);
	$versionObj = array_filter($specs, function($spec){
		return $spec["name"] === "version";
	});
	$versionObj = reset($versionObj);
	$meta_elements["release"] = "<span class=\"version icon-".$versionObj["icon"]."".((!in_array("release", $deskEls) ? " no-desk" : "") . (!in_array("release", $mobEls) ? " no-mob" : ""))."\">
		<span>
			".soft_info("version")."
		</span>
	</span>";
}
if(isset($meta_elements["category"])){
	$tax = soft_option("enable_apps_category") && $post->post_type == "software" ? "categories" : "category";
	$terms = get_the_terms($post->ID, $tax);
	if (!is_wp_error($terms) && is_array($terms) && !empty($terms)) {
		$term = $terms[0];
		$args = ['separator' => '،', 'link' => true];
		if (!empty($term)){
			$meta_elements["category"] = "<span class=\"cats icon-folder".((!in_array("category", $deskEls) ? " no-desk" : "") . (!in_array("category", $mobEls) ? " no-mob" : ""))."\">
				".(!is_wp_error($term_code = get_term_parents_list($term->term_id, $tax, $args)) ? "<span>".rtrim($term_code, '،')."</span>" : null)."</span>";
		}
	}
}
foreach($meta_elements as $name => $value){
	echo $meta_elements[$name];
}
?>
</div>
<?php endif;?>