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
		<?php soft_banner('header', "tag", true); ?>
		<div class="app sticky_content">
			<div class="software-container">
				<div class="software-wrap block__inner category-page block_<?php echo (soft_option('category_display', 'list'))?>"">
					<div class="software-header">
						<div class="software-details">
							<div class="breadcrumbs ellipsis">
							<?php get_template_part( 'app/parts/breadcrumbs' );?>
							</div>
							<div class="description">
								<h1><?php echo single_term_title();?></h1>
								<?php if(!empty(tag_description())): ?>
									<?php echo tag_description(); ?>
								<?php endif;?>
							</div>
						</div>
					</div>
					<?php if(have_posts()): ?>
					<div class="block-content">
						<ul class="block-content append-list">
							<?php
								$template = soft_option('tag_display', 'list');
								$template_name = get_prop("layout", $category_meta, "post")."_".$template;
								global $get_meta, $block;
								while (have_posts()): the_post();
								$get_meta = get_post_custom(get_the_ID());
								$layout = get_soft_post_type() == "software" ? "soft" : "post";
								$block = array_merge([
									"post_type"	=>  get_soft_post_type(),
								], soft_option("tag", []));
								block()->set($block)->partials('display/'.$layout.'_'.$template); 
								endwhile;
							?>
						</ul>
						<?php else: ?>
							<div class="no-items"><?php _e('There are currently no items in this category.', 'sd') ?></div>
						<?php endif; ?>
					</div>
				</div>
				<?php soft_pagination([
					"template" => 	"variable", 
					"post_type"	=>  ["post", "software"],
					"id"	   => 	get_queried_object_id(),
					"meta"		=> "tag",
					"type"		=> soft_option("tag.pagination", "number")
				]);?>
			</div>
		</div>
		<?php if(soft_option('tag_template', 'left') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php soft_banner('footer', "tag", true); ?>
	</div>
</div>
<?php get_footer();