<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

## Main Widgets ------------------------------------------------------------
add_action( 'widgets_init', 'soft_widgets' );
function soft_widgets() {
	$before_widget =  '<div id="%1$s" class="widget block__inner %2$s">';
	$before_title  =  '<div class="widget-header f-row">';
	$after_title   =  '</div>';
	$after_widget  =  '</div><!-- .widget /-->';
					
	register_sidebar( array(
		'name' =>  __( 'Home page Widget Area', 'sd' ),
		'id' => 'homepage-widget',
		'description' => __( 'The Home page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Software Page Widget Area', 'sd' ),
		'id' => 'software-page-widget',
		'description' => __( 'The Software page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Post Page Widget Area', 'sd' ),
		'id' => 'post-page-widget',
		'description' => __( 'The Post Page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Category Page Widget Area', 'sd' ),
		'id' => 'category-widget',
		'description' => __( 'The normal category category Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Software category Widget Area', 'sd' ),
		'id' => 'categories-widget',
		'description' => __( 'The Software category page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Developer Widget Area', 'sd' ),
		'id' => 'developer-widget',
		'description' => __( 'The developer Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Page Widget Area', 'sd' ),
		'id' => 'page-widget',
		'description' => __( 'Page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Download Page Widget Area', 'sd' ),
		'id' => 'download-widget',
		'description' => __( 'The Download Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Version Page Widget Area', 'sd' ),
		'id' => 'version-widget',
		'description' => __( 'The Version Page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'OS Page Widget Area', 'sd' ),
		'id' => 'os-widget',
		'description' => __( 'The OS Page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Footer Widget Area', 'sd' ),
		'id' => 'footer-widget',
		'description' => __( 'The Footer Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Tags Widget Area', 'sd' ),
		'id' => 'tags-widget',
		'description' => __( 'The Tags Page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	register_sidebar( array(
		'name' =>  __( 'Search Page Widget Area', 'sd' ),
		'id' => 'search-widget',
		'description' => __( 'The Search Page Page Widget Area', 'sd' ),
		'before_widget' => $before_widget , 'after_widget' => $after_widget , 'before_title' => $before_title , 'after_title' => $after_title ,
	) );
	
	
## Footer Widgets ------------------------------------------------------------
	$footer_before_widget =  '<div id="%1$s" class="footer-widget %2$s">';
	$footer_after_widget  =  '</div></div><!-- .widget /-->';
	$footer_before_title  =  '<div class="footer-widget-top"><h4>';
	$footer_after_title   =  '</h4></div>
						<div class="footer-widget-container">';
						
	
}

## Custom Widgets ------------------------------------------------------------
/**/
load_template( THEME_DIR . '/app/widgets/category-widget.php', true);
load_template( THEME_DIR . '/app/widgets/ad-widget.php', true);
load_template( THEME_DIR . '/app/widgets/software-widget.php', true);
load_template( THEME_DIR . '/app/widgets/post-widget.php', true);
load_template( THEME_DIR . '/app/widgets/tabbed-widget.php', true);
load_template( THEME_DIR . '/app/widgets/footer-widget.php', true);
load_template( THEME_DIR . '/app/widgets/footer-category-widget.php', true);
?>