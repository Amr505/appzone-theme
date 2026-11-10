<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/*
Template Name: Versions page
*/
global $version_page, $noindex, $soft_page, $get_meta;
$soft_page = 'version';
$noindex = true;
$version_page = true;

get_header();
?>
<div class="content version-page">
	<div class="container">
	<?php if ( ! have_posts() ) : ?>
		<?php get_template_part( '404' ); ?>
	<?php else:
	$softname = get_query_var( 'versions' );
	$posts = get_posts( [
	    'name' => $softname,
	    'post_type' => ['post', 'software'],
	    'post_status' => 'publish',
	    'posts_per_page' => 1
	]);
	if(is_array($posts) && !empty($posts)){
		$post = $posts[0];
		$get_meta = get_post_custom($post->ID);
	  if (!empty($get_meta["software_infos"][0])){
	    $software = maybe_unserialize($get_meta["software_infos"][0]);
	  }
	}
	endif; ?>
	<?php soft_banner('header', "version", true); ?>
	<div class="sticky_content">
		<div class="software-container">
			<?php if(soft_option('post_header.layout') != 1): ?>
				<?php get_template_part( 'app/views/common/breadcrumbs', null, ["position" => "start"] );?>
			<?php endif; ?>
			<div class="block block__inner">
				<?php if(soft_option('post_header.layout') == 1): ?>
					<div class="page-header">
							<?php get_template_part( 'app/views/common/breadcrumbs');?>
					</div>
				<?php endif; ?>
				<div class="clearfix">
					<ul class="block_one_column block-content col-<?php echo (!empty($has_sidebar) ? '6' : (!empty(soft_banner('version')) ? '7' : "12")) ?>">
						<?php 
							$releases = release()->list();
							usort($releases, function($a, $b){
								$isMore = version_compare($a["version"], $b["version"], ">");
								if($isMore){
									return 0;
								}
								return 1;
							});
							foreach($releases as $release):
								$appTitle = soft_info('name') . " " . soft_data_get($release, 'version');
							?>
							<li class="soft mh100 pa10">
								<div class="list f-row">
								<a class="soft-target" href="<?php echo get_home_url(null, '/'.soft_option("download_path", "download").'/'.get_query_var('versions').'/'.soft_data_get($release, 'version').(str_ends_with(get_option( 'permalink_structure' ), "/") ? "/" : "")) ?>" title="<?php echo $appTitle ?>"><span class="hideable"><?php echo $appTitle ?></span></a>
								<?php if(soft_info('logo') || has_post_thumbnail()):?>
									<picture class="cover sq70">
									<?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
									<img class="lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="70" height="70" alt="<?php echo $appTitle ?>">
									<?php else:?>
									<img <?php echo soft_placeholder()?> src="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="70" height="70" alt="<?php echo $appTitle ?>">
									<?php endif;?>
									</picture>
								<?php endif;?>
									<div class="soft-infos p-r-10">
										<h3 class="soft-title">
											<a href="<?php echo get_home_url(null, '/'.soft_option("download_path", "download").'/'.get_query_var('versions').'/'.soft_data_get($release, 'version').(str_ends_with(get_option( 'permalink_structure' ), "/") ? "/" : "")) ?>">
												<span class="name pull-left"><?php echo soft_info('name') ?></span>
												<span class="release pull-left"><?php echo soft_data_get($release, 'version') ?></span>
											</a>
										</h3>
										<p class="excerpt-home ellipsis"><?php soft_block_excerpt(true, 8) ?></p>
										<p class="meta clearfix">
											<?php if(soft_data_get($release, 'release', false)): ?>
											<span class="icon-clock">
												<?php echo soft_data_get($release, 'release')?>
											</span>
											<?php endif; ?>
											<?php if(soft_data_get($release, 'size', false)): ?>
											<span class="icon-size">
												<?php echo soft_data_get($release, 'size')?>
											</span>
											<?php endif; ?>
											<span class="icon-<?php echo(soft_map_icon(soft_info('system')))?>">
												<?php echo ucfirst(soft_info('system'))?>
											</span>																		
										</p>
									</div>
								</div>
								<?php if(!empty($release["log"])) : ?>
									<div class="line-title changelog">
										<h3 class="title"><?php echo __("Changelog", "sd") ?></h3>
										<p><?php echo $release["log"]; ?></p>
									</div>
								<?php endif;?>
							</li>
						<?php endforeach;?>
					</ul>
				</div>
			</div>
			<?php if(!empty(soft_banner('version', "version"))): ;?>
			<div class="col-<?php echo (!empty($has_sidebar) ? '6' : '5') ?> col-ad">
				<div class="ad version-banner">
					<?php  soft_banner('version', "version", true); ?>
				</div>
			</div>
			<?php endif;?>
			<?php
				if(soft_option('related_software.enable')):
					get_template_part('app/views/blocks/related-soft', null, ["css_cls" => "related_block"]);
				endif;
			?>
		</div>
	</div>
	<?php if(soft_option('version_template') !== 'none'): ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
	<?php soft_banner('footer', "version", true); ?>
	</div>
</div>
<?php get_footer();?>
