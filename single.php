<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Template Name: Post page
 */
get_header();
?>
<div class="content">
	<div class="container clearfix">
	<?php while ( have_posts() ) : the_post(); 
		global $get_meta, $software; 
		$get_meta = get_post_custom($post->ID);
		soft_increment_views(); ?>
		<?php soft_banner('header', "post", true); ?>
		<div class="app sticky_content post-page no-logo">
			<div class="software-container">
				<?php do_action( 'soft_single_before_content' ); ?>
				<?php if(soft_option('post_header.layout') != 1): ?>
					<?php get_template_part( 'app/views/common/breadcrumbs', null, ["position" => "start"] );?>
				<?php endif; ?>
				<div class="software-wrap block__inner">
					<?php get_template_part( 'app/views/post/header', null);?>
					<div class="software-content entry">
						<?php if(soft_option('post_header.layout') == 1): ?>
							<h1 class="post-title"><?php the_title()?></h1>
						<?php endif; ?>
						<?php if(soft_option('share_position') === 'before_content'): ?>
							<div class="sharing line-title clearfix">
							<p class="title"><?php echo soft_option("post_sharing_title", __('Share this post', 'sd')) ?></p>
								<?php get_template_part( 'app/views/common/share' );?>
							</div>
						<?php endif; ?>
						<?php if(soft_option('post_header.title.position') == "content_start"): ?>
							<h1 class="post-title"><?php the_title()?></h1>
						<?php endif; ?>
						<?php if(soft_option('post_header.meta.position') == "content_start"): ?>
						<?php get_template_part( 'app/views/common/meta' );?>
						<?php endif; ?>
						<?php soft_banner('above_content', "post", true); ?>
						<div class="soft-content entry">
							<?php the_content(); ?>
							<?php soft_banner('below_content', "post", true); ?>
						</div>
						<?php if((soft_option('share_position') === 'after_content') || soft_option('share_position') === 'before_download'): ?>
							<div class="sharing line-title clearfix">
							<p class="title"><?php echo soft_option("post_sharing_title", __('Share this post', 'sd')) ?></p>
								<?php get_template_part( 'app/views/common/share' );?>
							</div>
						<?php endif; ?>
					</div>
					<?php get_template_part( 'app/views/common/tags' );?>
					<?php get_template_part( 'app/views/common/references' );?>
					<?php if(!has_shortcode(get_the_content(), "faq")):?>
						<?php get_template_part( 'app/views/common/faq' );?>
					<?php endif; ?>
				</div>
				<?php do_action( 'soft_single_after_content' ); ?>
				<?php soft_banner('below_post', "post", true); ?>
				<?php 
					if(soft_option('related_post')):
						get_template_part('app/views/blocks/related-post');
					endif; 
				?>
				<?php comments_template( '', true ); ?>
			</div>
		</div>
		<?php if(soft_option('single_template', 'left') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php soft_banner('footer', "post", true); ?>
	<?php endwhile;?>
	</div>
</div>
<?php 
	if(soft_option('post_schema')){
		get_template_part( 'app/views/schemas/'. soft_post_option('schema_type') );
	}
	if(soft_option('post_faq_schema')){
		get_template_part( 'app/views/schemas/post-faq-schema' );
	}
?>
<?php get_footer();