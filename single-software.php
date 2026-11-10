<?php
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<div class="content">
	<div class="container clearfix">
	<?php while ( have_posts() ) : the_post();
		global $get_meta;
		$get_meta = get_post_custom($post->ID);
		soft_increment_views();
	?>
		<?php soft_banner('header', "software", true); ?>
		<div class="app software-page sticky_content<?php echo !soft_info('logo') ? ' no-logo' : '';?>">
			<div class="software-container">
				<?php do_action( 'soft_single_software_before_content' ); ?>
				<?php if(!in_array(soft_option('software_header.layout'), [1, 2])): ?>
					<?php do_action('soft_breadcrumbs', "start"); ?>
				<?php endif; ?>
				<div class="software-wrap block__inner">
					<?php get_template_part( 'app/views/app/header', null);?>
					<div class="software-content entry">
						<?php if(soft_option('info_position') === 'top' && !has_shortcode(get_the_content(), "specs")):?>
							<?php get_template_part( 'app/views/app/details' ); ?>
						<?php endif;?>
						<?php if(soft_option('show_screenshots') && soft_option('screenshots_position') === 'top'):?>
							<?php get_template_part( 'app/views/app/screenshots' ); ?>
						<?php endif;?>
						<?php if(soft_option('share_position') === 'before_content'): ?>
							<div class="sharing line-title clearfix">
								<p class="title"><?php echo soft_option("software_sharing_title", __('Share this software', 'sd')) ?></p>
								<?php get_template_part( 'app/views/common/share' );?>
							</div>
						<?php endif; ?>
						<?php if(soft_option('top_dl_btn.enable', true)) :?>
						<div class="software-footer tdlink f-row mg-b-10">
							<?php if(soft_option('rating.enabled') && soft_option('rating.top')) :?>
								<div class="col-rating">
									<?php soft_rating()->prepare(null)->box('medium')?>
								</div>
							<?php endif;?>
							<div class="col-link<?php echo (!soft_option('rating.top') ? " with-auto margin-auto" : "")?>">
							<?php get_template_part( 'app/views/buttons/default', null, soft_option('top_dl_btn'));?>
							</div>
						</div>
						<?php endif;?>
						<?php if(soft_option('software_header.layout') == 1): ?>
							<h1 class="post-title"><?php echo the_title()?></h1>
						<?php endif; ?>
						<?php if(soft_info('system') == 'android' && soft_info('package_id', null) && soft_option('gplay_link', null)) :?>
							<div class="col-link top-dlink clearfix">
								<a href="https://play.google.com/store/apps/details?id=<?php echo(soft_info('package_id')) ?>" rel="noopener nofollow" class="dlink pull-right" target="_blank"><span class="bicon icon-download pull-left"></span><span class="dtext pull-right"><?php _e('Download from google play', 'sd') ?></span></a>
							</div>
						<?php endif;?>
						<?php soft_banner('above_content', "software", true); ?>
						<div class="soft-content entry">
							<?php the_content(); ?>
						</div>
						<?php soft_banner('below_content', "software", true); ?>
						<?php if(soft_option('info_position') === 'bottom' && !has_shortcode(get_the_content(), "specs")):?>
							<?php get_template_part( 'app/views/app/details' ); ?>
						<?php endif;?>
					</div>
					<?php get_template_part( 'app/views/common/tags' );?>
					<?php get_template_part( 'app/views/common/references' );?>
					<?php if(!has_shortcode(get_the_content(), "faq")):?>
						<?php get_template_part( 'app/views/common/faq' );?>
					<?php endif;?>
					<?php if(soft_option('share_position') === 'before_download'): ?>
						<div class="sharing line-title clearfix">
						<p class="title"><?php echo soft_option("software_sharing_title", __('Share this software', 'sd')) ?></p>
							<?php get_template_part( 'app/views/common/share' );?>
						</div>
					<?php endif; ?>
					<?php if(soft_option('show_screenshots') && soft_option('screenshots_position') === 'bottom'):?>
						<?php get_template_part( 'app/views/app/screenshots' ); ?>
					<?php endif;?>
					<?php if(soft_option('bottom_dl_btn.enable')) :?>
					<div class="software-footer line-title">
						<h2 class="title"><?php _e('Download', 'sd') ?> <?php echo soft_info('name'); ?></h2>
						<div class="f-row bdlink">
							<?php if(soft_option('rating.enabled') && soft_option('rating.bottom')) :?>
								<div class="col-rating">
									<?php soft_rating()->prepare(null)->box('medium')?>
								</div>
							<?php endif;?>
							<div class="col-link<?php echo (!soft_option('rating.bottom') ? " with-auto margin-auto" : "")?>" id="bottom-dl">
								<?php get_template_part( 'app/views/buttons/default', null, soft_option('bottom_dl_btn'));?>
							</div>
						</div>
					</div>
					<?php endif;?>
					<?php if(soft_option('share_position') === 'after_content'): ?>
						<div class="sharing line-title clearfix">
						<p class="title"><?php echo soft_option("software_sharing_title", __('Share this software', 'sd')) ?></p>
							<?php get_template_part( 'app/views/common/share' );?>
						</div>
					<?php endif; ?>
				</div>
				<?php do_action( 'soft_single_software_after_content' ); ?>
				<?php soft_banner('below_post', "software", true); ?>
				<?php
					if(soft_option('related_software.enable')):
						get_template_part('app/views/blocks/related-soft');
					endif;
				?>
				<?php comments_template( '', true ); ?>
			</div>
		</div>
		<?php if(soft_option('single_template', 'left') !== 'none'): ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>
		<?php soft_banner('footer', "software", true); ?>
	<?php endwhile;?>
	</div>
</div>
<script type='text/javascript'>
var rating = {"ajaxurl":"<?php echo admin_url('admin-ajax.php'); ?>" , "your_rating":"<?php _e('Your rating' , 'sd') ?>:"};
</script>
<?php
	if(soft_option('application_schema')){
		get_template_part( 'app/views/schemas/application-schema' );
	}
	if(soft_option('software_faq_schema')){
		get_template_part( 'app/views/schemas/faq-schema' );
	}
?>
<?php get_footer();
