<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The template for displaying all pages
 */
get_header();
$category_meta =  get_term_meta(get_queried_object_id(), 'category_meta', true);
$template_name = null;
?>
<div class="content">
	<div class="container">
		<?php soft_banner('header', "category", true); ?>
		<div class="app sticky_content">
			<div class="software-container">
				<?php if(soft_option('post_header.layout') != 1): ?>
					<?php get_template_part( 'app/views/common/breadcrumbs', null, ["position" => "start"] );?>
				<?php endif; ?>
				<div class="software-wrap block__inner category-page block_<?php echo (soft_option('category_display', 'list'))?> category-<?php echo get_prop("layout", $category_meta, "post")  ?>-type category_<?php echo (soft_option('category_display', 'list'))?>">
					<div class="software-header<?php echo (soft_option('post_header.layout') == 1 ? " has-bread" : "") ?>">
						<div class="software-details">
							<?php if(soft_option('post_header.layout') == 1): ?>
								<?php get_template_part( 'app/views/common/breadcrumbs');?>
							<?php endif; ?>
							<div class="description">
							<?php $titleTag = get_prop("header.title.heading", soft_option("cat_style"), "h1");?>
								<<?php echo $titleTag?> class="title"><?php echo single_term_title();?></<?php echo $titleTag?>>
								<?php if(!empty(category_description())): ?>
								<?php echo category_description(); ?>
								<?php endif;?>
							</div>
							<?php if(soft_option("category.show_childs")):?>
							<?php get_template_part( 'app/views/common/childs');?>
							<?php endif;?>
						</div>
					</div>
					<?php if(have_posts()): ?>
						<ul class="block-content append-list">
							<?php
								global $get_meta, $block;
								$template = soft_option('category_display', 'list');
								while (have_posts()): the_post();
								$get_meta = get_post_custom(get_the_ID());
								$layout = get_soft_post_type() == "software" ? "soft" : "post";
								$block = array_merge([
									"post_type"	=>  get_soft_post_type(),
								], soft_option("category", []));
								block()->set($block)->partials('display/'.$layout.'_'.$template); 
								endwhile;
							?>
						</ul>
					<?php else: ?>
						<div class="no-items"><?php _e('There are currently no items in this category.', 'sd') ?></div>
					<?php endif; ?>
				</div>
				<?php soft_pagination([
					"template" => 	"variable", 
					"post_type"	=>  ["post", "software"],
					"id"	   => 	get_queried_object_id(),
					"meta"		=> "category",
					"type"		=> soft_option("category.pagination", "number")
				]);?>
			</div>
		</div>
		<?php if(soft_option('category_template', 'left') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php soft_banner('footer', "category", true); ?>
	</div>
</div>
<?php get_footer();