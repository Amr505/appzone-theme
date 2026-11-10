<?php
	if ( ! defined( 'ABSPATH' ) ) exit;
	global $block, $post, $get_meta;
	if($this->posts->have_posts()): 
		$original_meta = $get_meta;
		$this->cls[] = 'soft-slider';
		$this->partials('head');?>
		<ul class="block-content scrollable">
			<?php while ( $this->posts->have_posts() ) : $this->posts->the_post();
		 	$get_meta = get_post_custom($post->ID);
			$this->partials('display/post_grid');
			endwhile;
			$get_meta = $original_meta;
			$ctrCls = $this->title ? " t-47" : "";
			$this->beforeFooter = '<div class="scroll-control right'.$ctrCls.'"><span class="scroll-right icon-angle-right"></span></div><div class="scroll-control left'.$ctrCls.'"><span class="scroll-left icon-angle-left"></span></div>';?>
		</ul>
		<?php $this->partials('footer'); 
		endif; 
	wp_reset_query(); 
?>