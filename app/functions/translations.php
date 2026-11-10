<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/*-----------------------------------------------------------------------------------*/
# Get the translated text
/*-----------------------------------------------------------------------------------*/
if( ! function_exists( '_tr' )){

	function _tr( $text ){

		$default_text  = soft_translation_texts();
		$sanitize_text = sanitize_title( htmlspecialchars( $text ));
		if( array_key_exists( $text, $default_text )){
			return $default_text[ $text ];
		}
		else{
			return esc_html__($text, 'sd');
		}
	}

}

/*-----------------------------------------------------------------------------------*/
# Print the translated text
/*-----------------------------------------------------------------------------------*/
if( ! function_exists( '_etr' )){

	function _etr( $text ){
		echo _tr( $text );
	}

}


/*-----------------------------------------------------------------------------------*/
# Translations texts
/*-----------------------------------------------------------------------------------*/
if( ! function_exists( 'soft_translation_texts' )){

	function soft_translation_texts(){

		return array(
			'Softwares'				 => esc_html__('Softwares', 'sd'),
			'Software'				 => esc_html__('Software', 'sd'),
			'Comment'                => esc_html__( 'Comment', 'sd' ),
			'Comments %'             => esc_html__( 'Comments %', 'sd' ),
			'Comments'				 => esc_html__( 'Comments', 'sd' ),
			'your_rating'			 => esc_html__( 'Your rating', 'sd' ),
			'Articles'				 => esc_html__( 'Articles', 'sd' ),
			'Next'				 	 => esc_html__( 'Next', 'sd' ),
			'Previous'				 => esc_html__( 'Previous', 'sd' ),
			'Downloading'            => esc_html__( 'Downloading', 'sd' ),
			'click-link'             => esc_html__( 'Click on link below to redirect you to downloading page', 'sd' ),
			'go-to-download'         => esc_html__( 'Go to download page', 'sd' ),
			'theme-settings'		 => esc_html__('Theme settings', 'sd'),
			'Notice'                 => esc_html__( 'Notice', 'sd' ),
			'Blog description'       => esc_html__( 'Blog description', 'sd' ),
			'Read more'            	 => esc_html__( 'Read more', 'sd' ),
			'Last update'			 => esc_html__( 'Last update', 'sd' ),
			'Useful Links'           => esc_html__( 'Useful Links', 'sd' ),
			'You may like'           => esc_html__( 'You may like', 'sd' ),
			'Facebook'               => esc_html__( 'Facebook', 'sd' ),
			'Follower'				 => esc_html__( 'Follower', 'sd' ),
			'Google_plus followers'  => esc_html__( 'Google_plus followers', 'sd' ),
			'custom_title'			=>	esc_html__('Custom title', 'sd'),
			'software_name'			=>	esc_html__('Software name', 'sd'),
			'default'				=>	esc_html__('Default', 'sd'),
			'Twitter'                => esc_html__( 'Twitter', 'sd' ),
			'No More Posts'          => esc_html__( 'No More Posts', 'sd' ),
			'View all results'       => esc_html__( 'View all results', 'sd' ),
			'Home'                   => esc_html__( 'Home', 'sd' ),
			'page'                   => esc_html__( 'page', 'sd' ),
			'All'                    => esc_html__( 'All', 'sd' ),
			'Previous page'          => esc_html__( 'Previous page', 'sd' ),
			'Next page'              => esc_html__( 'Next page', 'sd' ),
			'First'                  => esc_html__( 'First', 'sd' ),
			'Last'                   => esc_html__( 'Last', 'sd' ),
			'More'                   => esc_html__( 'More', 'sd' ),
			'%s ago'                 => esc_html__( '%s ago', 'sd' ),
			'Menu'                   => esc_html__( 'Menu', 'sd' ),
			'Top menu'               => esc_html__( 'Top menu', 'sd' ),
			'Primary menu'           => esc_html__( 'Primary menu', 'sd' ),
			'Footer menu'            => esc_html__( 'Footer menu', 'sd' ),
			'Welcome'                => esc_html__( 'Welcome', 'sd' ),
			'Pages'                  => esc_html__( 'Pages', 'sd' ),
			'Categories'             => esc_html__( 'Categories', 'sd' ),
			'Search here'			 => esc_html__('Search here', 'sd'),
			'Tags'                   => esc_html__( 'Tags', 'sd' ),
			'Authors'                => esc_html__( 'Authors', 'sd' ),
			'Archives'               => esc_html__( 'Archives', 'sd' ),
			'Trending'               => esc_html__( 'Trending', 'sd' ),
			'Notifications'          => esc_html__( 'Notifications', 'sd' ),
			'Show More'              => esc_html__( 'Show More', 'sd' ),
			'Load More'              => esc_html__( 'Load More', 'sd' ),
			'Show Less'              => esc_html__( 'Show Less', 'sd' ),
			'km/h'                   => esc_html__( 'km/h', 'sd' ),
			'mph'                    => esc_html__( 'mph', 'sd' ),
			'random'				 => esc_html__('Random posts', 'sd'),
        	'post_title'             =>  __('Post title', 'sd'),
        	'rand'                   =>  __('Random', 'sd'),
			'post'				 	 => esc_html__('Post', 'sd'),
			'software'				 => esc_html__('Software', 'sd'),
			'recent'				 => esc_html__('Recent posts', 'sd'),
			'popular'				 => esc_html__('Popular posts', 'sd'),
			'title'				 	 => esc_html__('Title', 'sd'),
			'icon'				     => esc_html__('Icon', 'sd'),
			'category'				 => esc_html__('Category', 'sd'),
			'Software block'		 => esc_html__('Software block', 'sd'),
			'Block title'			 => esc_html__('Block title', 'sd'),
			'free'				 	 => esc_html__('Free', 'sd'),
			'paid'				 	 => esc_html__('Paid', 'sd'),
			'trial'				 	 => esc_html__('Trial', 'sd'),
			'Software details'		 => esc_html__('Software details', 'sd'),
			'Software name'			 => esc_html__('Software name', 'sd'),
			'Software author'			 => esc_html__('Software author', 'sd'),
			'Author website'			 => esc_html__('Author website', 'sd'),
			'Software filename'			 => esc_html__('Software filename', 'sd'),
			'Software language'			 => esc_html__('Software language', 'sd'),
			'Software release'			 => esc_html__('Software release', 'sd'),
			'Software size'				 => esc_html__('Software size', 'sd'),
			'Software license'			 => esc_html__('Software license', 'sd'),
			'Software schema'			 => esc_html__('Software schema', 'sd'),
			'Software version'			 => esc_html__('Software version', 'sd'),
			'Software operating system'	 => esc_html__('Software operating system', 'sd'),
			'Software logo'				 => esc_html__('Software logo', 'sd'),
			'Software title'			 => esc_html__('Software title', 'sd'),
			'Software download links'	 => esc_html__('Software download links', 'sd'),
			'Software screenshots'		 => esc_html__('Software screenshots', 'sd'),
			'Block icon'		 		 => esc_html__('Block icon', 'sd'),
			'Block icon'		 		 => esc_html__('Block icon', 'sd'),
			'Orderby'					 => esc_html__('Orderby', 'sd'),
			'Number of results'			 => esc_html__('Number of results', 'sd'),
			'Download'					 =>	esc_html__('Download', 'sd'),
			'at'				 		 => esc_html__('at', 'sd'),
			'Likes'				 		 => esc_html__('Likes', 'sd'),
			'Add comment'				 => esc_html__('Add comment', 'sd'),
			'comment-help'				 => esc_html__('Comment help', 'sd'),
			'Quotation'				 	 => esc_html__('Quotation', 'sd'),
			'Write comment here'		 => esc_html__('Write comment here', 'sd'),
			'moderation'				 => esc_html__('Your comment is awaiting moderation.', 'sd'),
			'You may also like'			=>	esc_html__('You may also like'),
			'Similar softwares'			=>	esc_html__('Similar softwares'),
			'developed-by'				=>	'Developed by <a href="https://qalab.dev" target="_blank" rel="nofollow noopener noreferrer">QALAB.DEV</a>',
			'website-performance'   	=>  esc_html__('Website Performance', 'sd'),
			'enable-lazy-script'    	=>  esc_html__('Enable lazyload for scripts', 'sd'),
			'enable-lazy-ads'       	=>  esc_html__('Enable lazyload for ads', 'sd'),
			'enable-lazyload-images'	=>  esc_html__('Enable lazyload for images', 'sd'),
			'lazy-ads-note'         	=>  esc_html__('This option will defer ads loading until user perform one of these actions: Click on the page, Scroll, Move the mouse over the page. This option may decrease your ads revenue, please test it.', 'sd'),
			'lazy-scripts-note'      	=>  esc_html__('This option will defer scripts loading until user perform one of these actions: Click on the page, Scroll, Move the mouse over the page', 'sd'),
			'slider-block'				=> esc_html__('Slider block', 'sd'),
			'grid-block'				=> esc_html__('Apps grid block', 'sd'),
			'one-column-block'			=> esc_html__('Apps one column block', 'sd'),
			'two-columns-block'			=> esc_html__('Apps two columns block', 'sd'),
			'grid-post-block'			=> esc_html__('Posts grid block', 'sd'),
			'one-column-post-block'		=> esc_html__('Posts one column block', 'sd'),
			'migrate-settings'			=> esc_html__('Migrate settings', 'sd'),
			'theme-demos'				=> esc_html__('Theme demos', 'sd'),
			'google-play'				=> esc_html__('Google Play', 'sd'),
			'about'						=> esc_html__('About', 'sd'),
			'android'					=> esc_html__('Android', 'sd'),
			'windows'					=> esc_html__('Windows', 'sd'),
		   
		);
	}

}
