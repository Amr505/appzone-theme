<?php
if (!defined('ABSPATH'))
	exit; // Exit if accessed directly
/**
 * The template for displaying all pages
 */
get_header();
global $get_meta, $post;
?>
<div class="content">
	<?php if (!have_posts()): ?>
		<?php get_template_part('404'); ?>
	<?php endif; ?>
	<?php if (soft_option('header_banner') && soft_option('home_header_banner')): ?>
		<div class="ad header-banner">
			<?php echo soft_banner('header'); ?>
		</div>
	<?php endif; ?>
	<div class="container clearfix">
		<div class="app sticky_content">
			<div class="software-container">
				<div
					class="software-wrap block__inner category-page block_<?php echo (soft_option('home_display', 'list')) ?>">
					<div class="software-header">
						<div class="software-details">
							<div class="breadcrumbs ellipsis">
								<?php get_template_part('app/parts/breadcrumbs'); ?>
							</div>
						</div>
					</div>
					<div class="block-content">
						<?php if (have_posts()): ?>
							<ul class="clearfix">
								<?php
								$old_post = $post;
								while (have_posts()):
									the_post();
									$template = soft_option('home_display', 'list');
									$layout = soft_option('home_layout', 'post');
									block()->partials('display/' . $layout . '_' . $template);
								endwhile;
								$post = $old_post;
								?>
							</ul>
						<?php else: ?>
							<div class="no-items"><?php _e('There are currently no posts added yet.', 'sd') ?></div>
						<?php endif; ?>
					</div>
					<?php $pagination = soft_option('category_navigation');
					soft_pagination(array('type' => 'numbers', 'post_type' => 'post')); ?>
				</div>
			</div>
		</div>
		<?php if (soft_option('home_template', 'none') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php if (soft_option('footer_banner') && soft_option('home_footer_banner')): ?>
			<div class="ad footer-banner">
				<?php echo soft_banner('footer'); ?>
			</div>
		<?php endif; ?>
	</div>
	<script>
		var soft = {
			"ajaxurl": "<?php echo site_url('wp-admin/admin-ajax.php'); ?>"
		}
	</script>
</div>
<?php get_footer();
