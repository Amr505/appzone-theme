<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The sidebar containing the main widget area
 */

$sidebar = null;
if(is_download() && is_active_sidebar( 'download-widget' ) && soft_option("download_template") != "none"){
	$sidebar = 'download-widget';
}elseif(is_version() && is_active_sidebar( 'version-widget' ) && soft_option("version_template") != "none"){
	$sidebar = 'version-widget';
}elseif(is_os() && is_active_sidebar( 'os-widget' ) && soft_option("os_template") != "none"){
	$sidebar = 'os-widget';
}elseif(is_front_page() || is_home() && (is_active_sidebar( 'homepage-widget' )) && soft_option("home_template") != "none"){
	$sidebar = 'homepage-widget';
}elseif (is_singular('software') && is_active_sidebar( 'software-page-widget' ) && soft_option("software_template") != "none") {
	$sidebar = 'software-page-widget';
}elseif (is_singular('post') && is_active_sidebar( 'post-page-widget' ) && soft_option("post_template") != "none") {
	$sidebar = 'post-page-widget';
}elseif (is_category() && is_active_sidebar( 'category-widget' ) && soft_option("category_template") != "none") {
	$sidebar = 'category-widget';
}elseif (is_tax('categories') && is_active_sidebar( 'categories-widget' ) && soft_option("apps_category_template") != "none") {
	$sidebar = 'categories-widget';
}elseif (is_tax('developer') && is_active_sidebar( 'developer-widget' ) && soft_option("developer_template") != "none") {
	$sidebar = 'developer-widget';
}elseif(is_page() && is_active_sidebar( 'page-widget' ) && !is_front_page() && soft_option("page_template") != "none"){
	$sidebar = 'page-widget';
}elseif(is_tag() && is_active_sidebar( 'tags-widget' ) && soft_option("tag_template") != "none"){
	$sidebar = 'tags-widget';
}elseif(is_search() && is_active_sidebar( 'search-widget' ) && soft_option("search_template") != "none"){
	$sidebar = 'search-widget';
}
if(empty($sidebar)){
	return;
}
?>
<div class="sidebar">
	<div class="sidebar__inner">
		<?php if(soft_option('info_position')  === 'side'): ?>
			<div class="widget block__inner widget_info">
				<?php get_template_part( 'app/views/app/details' ); ?>
			</div>
		<?php endif;?>
		<?php dynamic_sidebar($sidebar);?>
	</div> 
</div>
