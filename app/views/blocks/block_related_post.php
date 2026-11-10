<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
	global $block, $post;
	$thumb='';
?>
<?php
	if ( ! defined( 'ABSPATH' ) ) exit;
	global $block, $post, $get_meta; 
	if($this->posts->have_posts()):
		$original_meta = $get_meta;
		$this->partials('head');?>
		<ul class="block-content">
			<?php while ( $this->posts->have_posts() ) : $this->posts->the_post(); 
				$get_meta = get_post_custom($post->ID);
				$this->partials('display/post_grid'); 
			endwhile;
			$get_meta = $original_meta; ?>
		</ul>
		<?php $this->partials('footer'); 
	endif; 
	wp_reset_query(); 
?>