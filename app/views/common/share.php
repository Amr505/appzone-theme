<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$post_link	= soft_option( 'share_shortlink' ) ? esc_url( wp_get_shortlink() ) : esc_url( get_permalink() );
$post_title = wp_strip_all_tags( get_the_title() );
$protocol	= is_ssl() ? 'https' : 'http';
$platforms = soft_option("sharing_platforms");
if(soft_option('enable_share')):
?>
<ul class="social-share f-row">
	<?php if(in_array("facebook", $platforms)) : ?>
	<li class="facebook">
		<a href="http://www.facebook.com/sharer.php?u=<?php echo urldecode($post_link); ?>" class="social-facebook icon-facebook" rel="nofollow" target="_blank" aria-label="<?php echo __("Share on ", "sd")?><?php echo __( 'Facebook', 'sd');?>">
			<span><?php echo __( 'Facebook', 'sd');?></span>
		</a>
	</li>
	<?php if(in_array("whatsapp", $platforms)) : ?>
	<li class="whatsapp">
		<a href="whatsapp://send?text=<?php echo soft_block_excerpt(true, 30) .' '. urldecode($post_link); ?>" data-action="share/whatsapp/share" class="social-whatsapp icon-whatsapp" rel="nofollow" target="_blank" aria-label="<?php echo __("Share on ", "sd")?><?php echo __( 'Whatsapp', 'sd');?>">
			<span><?php echo __('Whatsapp', 'sd');?></span>
		</a>
	</li>
	<?php endif; ?>
	<?php endif; ?>
	<?php if(in_array("twitter", $platforms)) : ?>
	<li class="twitter">
		<a href="https://twitter.com/intent/tweet?text=<?php echo $post_title; ?>&url=<?php echo urldecode($post_link); ?>" class="social-twitter icon-twitter" rel="nofollow" target="_blank" aria-label="<?php echo __("Share on ", "sd")?><?php echo __( 'Twitter', 'sd');?>">
			<span><?php echo __( 'Twitter', 'sd');?></span>
		</a>
	</li>
	<?php endif; ?>
	<?php if(in_array("pinterest", $platforms)) : ?>
	<li class="pinterest">
		<a href="http://pinterest.com/pin/create/button/?url=<?php echo urldecode($post_link); ?>&amp;description=<?php echo $post_title; ?>&amp;media=<?php echo get_the_post_thumbnail_url( '','full' ); ?>" class="social-pinterest icon-pinterest" rel="nofollow" target="_blank" aria-label="<?php echo __("Share on ", "sd")?><?php echo __( 'Pinterest', 'sd');?>">
			<span><?php echo __('Pinterest', 'sd');?></span>
		</a>
	</li>
	<?php endif; ?>
	<?php if(in_array("linkedin", $platforms)) : ?>
	<li class="linkedin">
		<a href="http://www.linkedin.com/shareArticle?mini=true&url=<?php echo urldecode($post_link); ?>&title=<?php echo $post_title; ?>&summary=<?php soft_block_excerpt(true, 30); ?>" class="social-linkedin icon-linkedin" rel="nofollow" target="_blank" aria-label="<?php echo __("Share on ", "sd")?><?php echo __( 'LinkedIn', 'sd');?>">
			<span><?php echo __('LinkedIn', 'sd');?></span>
		</a>
	</li>
	<?php endif; ?>
	<?php if(in_array("tumblr", $platforms)) : ?>
	<li class="tumblr">
		<a href="https://www.tumblr.com/widgets/share/tool?canonicalUrl=<?php echo urldecode($post_link); ?>&title=<?php echo $post_title; ?>&caption=<?php soft_block_excerpt(true, 30); ?>" class="social-tumblr icon-tumblr" rel="nofollow" target="_blank" aria-label="<?php echo __("Share on ", "sd")?><?php echo __( 'Tumblr', 'sd');?>">
			<span><?php echo __('Tumblr', 'sd');?></span>
		</a>
	</li>
	<?php endif; ?>
</ul>
<?php endif;?>