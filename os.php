<?php
/*
 Template Name: OS archive page
*/
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * The template for displaying Operating System Apps
 */
global $soft_page, $get_meta;
$soft_page = 'os';
get_header();
$system = $post->post_name;
$template_name = null;
?>
<div class="content">
	<div class="container">
		<?php soft_banner('header', "os", true); ?>
		<div class="app sticky_content">
			<div class="software-container">
				<?php if(!in_array(soft_option('software_header.layout'), [1, 2])): ?>
					<?php get_template_part( 'app/views/common/breadcrumbs', null, ["position" => "start"] );?>
				<?php endif; ?>
				<div class="software-wrap category-page block__inner block_<?php echo (soft_option('os_display', 'list'))?>">
					<div class="software-header<?php echo (in_array(soft_option('software_header.layout'), [1, 2]) ? " has-bread" : "") ?>">
						<div class="software-details">
							<?php if(in_array(soft_option('software_header.layout'), [1, 2])): ?>
								<?php get_template_part( 'app/views/common/breadcrumbs');?>
							<?php endif; ?>
							<div class="description">
							<?php $titleTag = get_prop("style.header.title.heading", soft_option("os_page"), "h1");?>
								<<?php echo $titleTag?>><?php echo get_the_title();?></<?php echo $titleTag?>>
								<?php if(!empty(get_the_content())): ?>
								<?php the_content(); ?>
								<?php endif;?>
							</div>
						</div>
					</div>
					<div class="block-content tax-layout">
                        <?php
							$orderby = soft_option("os_page.orderby", "modified");
                            $args = [
								"post_type" 		=> "software",
								"paged"     		=> $paged,
								"posts_per_page"	=> soft_option('os_page.perpage'),
								"orderby"	=> $orderby,
								"order"	=> soft_option("os_page.order", "DESC"),
								"meta_query" => [
									[
										'key'		=>	'soft_system',
										'value'		=>	$system,
										'compare'	=>	'='
									]
								]
                            ];
							if ($orderby === 'views') {
								$args['orderby']	=	'meta_value_num';
								$args['meta_key']	=  'soft_views';
							}
                        	query_posts($args); 
						?>
                        <?php if(have_posts()): ?>
                            <ul class="block-content tax-layout append-list">
                                <?php 
                                    $template = soft_option('os_display', 'list');
                                    global $get_meta;
									$template_name = "soft_".$template;
                                    while (have_posts()): the_post();
                                    $get_meta = get_post_custom(get_the_ID());
                                    block()->set(array_merge(soft_option("os_page", []), [
										"post_type"	=> "software"
									]))->partials('display/'.$template_name);
                                    endwhile;
                                ?>
                            </ul>
                        <?php else: ?>
                            <div class="no-items"><?php _e('There are currently no items in this section.', 'sd') ?></div>
                        <?php endif; ?>
					</div>
				</div>
				<?php soft_pagination([
					"template"  => $template_name,
					"system"    => $system, 
					"post_type"	=> "software",
					"meta"		=> "os_page",
					"type"		=> soft_option("os_page.pagination", "number")
				]);?>
			</div>
		</div>
		<?php if(soft_option('os_page.template', 'left') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php soft_banner('footer', "os", true); ?>
	</div>
</div>
<?php get_footer();
