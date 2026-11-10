<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The template for displaying all pages
 */
get_header();
$template_name = null;
?>
<div class="content">
	<div class="container">
		<?php soft_banner('header', "search", true); ?>
		<div class="app sticky_content">
			<div class="software-container">
				<div class="software-wrap category-page block__inner">
					<div class="software-header">
						<div class="software-details">
							<h1 class="breadcrumbs ellipsis">
							<?php _e('Search Reasults for', 'sd');?>:
							<?php echo sanitize_text_field( $_REQUEST['s'] ) ?>
							</h1>
						</div>
					</div>
					<?php if(have_posts()): ?>
						<ul class="block-content append-list">
							<?php
								$template = soft_option('search_display', 'list');
								global $get_meta, $block;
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
						<div class="no-items"><span><?php _e('No results found.', 'sd') ?></span></div>
					<?php endif; ?>
					<?php soft_pagination([
						"template" => 	"variable", 
						"post_type"	=>  ["post", "software"],
						"id"	   => 	get_queried_object_id(),
						"meta"		=> "search",
						"type"		=> soft_option("search.pagination", "number"),
						"s"			=> sanitize_text_field( $_REQUEST['s'] )
					]);?>
				</div>
			</div>
		</div>
		<?php if(soft_option('search_template', 'left') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php soft_banner('footer', "search", true); ?>
	</div>
</div>
<?php get_footer();