<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Display categories taxonomy
 */
get_header();
$category_meta =  get_term_meta(get_queried_object_id(), 'category_meta', true);
$template_name = null;
?>
<div class="content">
	<div class="container">
		<?php if(soft_option('header_banner') && soft_option('apps_category_header_banner')):?>
			<div class="ad header-banner">
				<?php  echo soft_banner('header'); ?>
			</div>
		<?php endif; ?>
		<div class="app sticky_content">
			<div class="software-container">
				<?php if(!in_array(soft_option('software_header.layout'), [1, 2])): ?>
					<?php get_template_part( 'app/views/common/breadcrumbs', null, ["position" => "start"] );?>
				<?php endif; ?>
				<div class="software-wrap category-page block__inner block_<?php echo (soft_option('apps_category_display', 'list'))?>">
					<div class="software-header<?php echo (in_array(soft_option('software_header.layout'), [1, 2]) ? " has-bread" : "") ?>">
						<div class="software-details">
							<?php if(in_array(soft_option('software_header.layout'), [1, 2])): ?>
								<?php get_template_part( 'app/views/common/breadcrumbs');?>
							<?php endif; ?>
							<div class="description">
							<?php $titleTag = get_prop("style.header.title.heading", soft_option("apps_category"), "h1");?>
								<<?php echo $titleTag?> class="title"><?php echo single_term_title();?></<?php echo $titleTag?>>
								<?php if(!empty(category_description())): ?>
								<?php echo category_description(); ?>
								<?php endif;?>
							</div>
							<?php if(soft_option("apps_category.show_childs")):?>
							<?php get_template_part( 'app/views/common/childs');?>
							<?php endif;?>
						</div>
					</div>
					<?php if(have_posts()): ?>
						<ul class="block-content tax-layout append-list">
							<?php 
								global $get_meta;
								$template = soft_option('apps_category_display', 'list');
								$layout = get_soft_post_type() == "software" ? "soft" : "post";
								$template_name = $layout."_".$template;
								while (have_posts()): the_post();
								$get_meta = get_post_custom(get_the_ID());
								block()->set(array_merge(soft_option("apps_category"), [
									"post_type"	=> "software"
								]))->partials('display/'.$template_name); 
								endwhile;
							?>
						</ul>
					<?php else: ?>
						<div class="no-items"><?php _e('There are currently no items in this category.', 'sd') ?></div>
					<?php endif; ?>
				</div>
				<?php soft_pagination([
					"template" => $template_name,
					"id"	   => get_queried_object_id(),
					"post_type"	=> "software",
					"meta"		=> "apps_category",
					"type"		=> soft_option("apps_category.pagination", "number")
				]);?>
			</div>
		</div>
		<?php if(soft_option('apps_category_template', 'left') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php if(soft_option('footer_banner') && soft_option('apps_category_footer_banner')):?>
			<div class="ad footer-banner clearfix">
				<?php  echo soft_banner('footer'); ?>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php get_footer();