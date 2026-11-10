<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/*
Template Name: Download page
*/
global $soft_page, $noindex, $get_meta, $software, $post;
$noindex = true;
get_header();
$show_link = soft_option('download_target') === 'show-link';
?>
<div class="content">
	<div class="container">
	<?php if ( empty($post) || release()->isEmpty()) : ?>
		<?php get_template_part( 'app/parts/not-found' ) ?>
	<?php else: ?>
	<?php soft_banner('header', "download", true); ?>
	<div class="sticky_content">
		<div class="software-container">
			<?php if(soft_option('post_header.layout') != 1): ?>
				<?php get_template_part( 'app/views/common/breadcrumbs', null, ["position" => "start"] );?>
			<?php endif; ?>
			<div class="block block__inner down-block">
				<?php if(soft_option('post_header.layout') == 1): ?>
				<div class="page-header">
					<?php get_template_part( 'app/views/common/breadcrumbs');?>
				</div>
				<?php endif; ?>
				<div class="down-page clearfix <?php echo soft_option('download_target', 'redirect-link') ?><?php echo (soft_option('enable_timer', true) ? "": " is-ready") ?>">
					<div class="col-12">
						<?php 
							$downloadBanner = soft_banner("download", "download", false);
						?>
						<div class="col-links pd-l-0 <?php echo (!empty($downloadBanner) ? " col-6" : "");?>">
							<?php
							$downlink = release()->downloadLink();
								echo '<script>
									var download_link = "'.$downlink.'";
									var enable_timer = "'.soft_option('enable_timer', true).'";
									var download_timer = '.soft_option('download_timer').';
									var download_target = "'.soft_option('download_target').'";
									var link_target = "'.soft_data_get(release()->getCurrentLink(), 'target').'";
									</script>';
							?>
							<div class="software-down">
								<div id="counter">
									<?php if(soft_option('enable_timer', true)):?>
				                    <canvas id="circle" height="80" width="80"></canvas>
									<?php endif;?>
				                    <div class="<?php echo(soft_option('enable_timer', true) ? "load" : "")?>">
				                      <img class="ab-center" src="<?php echo soft_info('logo') ?>" <?php echo soft_placeholder()?> width="50" height="50">
				                    </div>
				                </div>
				                <div class="software-info">
			                        <h3>
			                        	<span class="name"><?php echo soft_info('name') ?></span>
			                        	<span class="license <?php echo soft_info('license') ?>"><?php echo _etr(soft_info('license')) ?></span>
			                        </h3>
									<?php if(soft_option('enable_timer', true)):?>
			                        <p class="excerpt" id="status"><?php echo (!empty(soft_option("download_description")) ? soft_option("download_description") : __('Your download will start shortly!', 'sd'))  ?></p>
									<?php else:?>
									<p class="excerpt" id="status"><?php echo (!empty(soft_option("download_description")) ? soft_option("download_description") : __('Please click on the link below to download the file', 'sd'))  ?></p>
									<?php endif;?>
			                    </div>
			                    <?php if(soft_option('show_soft_excerpt')): ?>
				                    <div class="dwn-excerpt">
				                    	<?php soft_block_excerpt(true, castToInteger(soft_option('soft_excerpt_length'), 18)); ?>
				                    	<a class="read-more" href="<?php echo get_the_permalink() ?>"><?php _e('Read more', 'sd') ?></a>
				                    </div>
				                <?php endif; ?>
			                </div>
							<?php get_template_part('app/views/common/notes'); ?>
			                <div id="more-links" class="f-row<?php echo (soft_option('enable_timer', true) ? "": " show") ?>">
								<?php foreach(release()->links() as $link): 
									$link["rel"] = "nofollow";
								?>
								<?php get_template_part( 'app/views/buttons/default', null, $link);?>
								<?php endforeach; ?>
							</div>
		                    <div id="more-opt">
								<?php if(!soft_option("enable_version_page")) : ?>
									<div class="text-center more-links">
										<?php _e('More links', 'sd') ?>
									</div>
								<?php else:?>
									<?php if(!$show_link): ?>
									<div class="col-5 text-center more-links">
										<?php _e('More links', 'sd') ?>
									</div>
									<div class="col-2 separator">
										|
									</div>
									<?php endif; ?>
									<?php if(soft_option('show_releases_btn') && soft_option('enable_version_page')): ?>
										<a href="<?php echo home_url('/versions/'.get_query_var('softname', false).(str_ends_with(get_option( 'permalink_structure' ), "/") ? "/" : "")) ?>" title="<?php _e('Other versions', 'sd') ?>">
											<div class="<?php echo ($show_link ? 'col-12 ' : 'col-5 ') ?>text-center more-versions">
													<?php _e('Other versions', 'sd') ?>
											</div>
										</a>
									<?php endif; ?>
								<?php endif;?>
		                    </div>
						</div>
						<?php if(!empty($downloadBanner)):?>
						<div class="col-6 col-ad">
							<?php echo $downloadBanner; ?>
						</div>
						<?php endif;?>
						<?php get_template_part('app/views/common/follow');?>
					</div>
				</div>
			</div>
			<?php
				if(soft_option('related_software.enable')):
					get_template_part('app/views/blocks/related-soft');
				endif;
			?>
		</div>
	</div>
	<?php if(soft_option('download_template') !== 'none'): ?>
		<?php get_sidebar(); ?>
	<?php endif; ?>
	<?php soft_banner('footer', "download", true); ?>
	<?php endif; ?>
	</div>
</div>
<script type='text/javascript'>
	<?php
		$translations = [
			'download-started'		=>	__('Your download started successfully.', 'sd'),
	        'click-here'            =>  __('click here', 'sd'),
	        'file-is-ready'         =>  __('Your file is ready :link to start downloading.', 'sd'),
		];
	?>
	var soft_trans = <?php echo json_encode($translations); ?>;	
	<?php if(soft_option('lazy_scripts')):?>
	function trans(key, replace){
		if(typeof soft_trans !== 'undefined' && soft_trans.hasOwnProperty(key)){
			var line = soft_trans[key];
			if (typeof replace === 'object' && replace !== null) {
				var replaceKey = '';
				var i = 0;
				for(var key in replace){
					if(i == 0){
						replaceKey = key;
						i++;
					}
				}
				line = line.replace(':'+replaceKey, replace[key]);
			}
			return line;
		}
		return key;
	}
	var timer = typeof download_timer !== 'undefined' ? download_timer : 5;
	var target = typeof download_target !== 'undefined' ? download_target : 'redirect-link';
	var isTimer = typeof enable_timer !== 'undefined' ? enable_timer : true;
	var counterID = document.getElementById('counter');
	var circle = document.querySelector('#circle');
	var started = true;
	if(isTimer && circle){
		// Get the device pixel ratio, falling back to 1.
		var dpr = window.devicePixelRatio || 1;
		// Get the size of the canvas in CSS pixels.
		var rect = circle.getBoundingClientRect();
		// Give the canvas pixel dimensions of their CSS
		// size * the device pixel ratio.
		circle.width = rect.width * dpr;
		circle.height = rect.height * dpr;
		var counter = circle.getContext('2d');
		// Scale all drawing operations by the dpr, so you
		// don't have to worry about the difference.
		counter.scale(dpr, dpr);
		var no = 0; // Starting Point
		var pointToFill = 4.72;  //Point from where you want to fill the circle
		var cw = counter.canvas.width;  //Return canvas width
		var ch = counter.canvas.height; //Return canvas height
		var diff;   // find the different between current value (no) and trageted value (100)
		var counterID = document.getElementById('counter');
		var statusID = document.getElementById('status');
		var downpage = document.getElementsByClassName('down-page')[0];
		function fillCounter(){
			diff = ((no/100) * Math.PI*2*10);
			counter.clearRect(0,0,cw,ch);
			counter.lineWidth = 6;
			counter.strokeStyle = '#1873ff'; 
			counter.beginPath();
			counter.arc(40,40,37,pointToFill,diff/10+pointToFill);
			counter.stroke(); 
			if(no >= 100)
			{
				counterID.className = 'loaded';
				clearTimeout(fill); 
				if (typeof download_link != "undefined") {
					if(download_target === 'redirect-link'){
						statusID.innerHTML = trans('download-started');
						window.location.href = download_link;
					}else{
						var target = typeof link_target != "undefined" && link_target == true ? ' target="_blank" ': '';
						var link = '<a href="'+download_link+'"' + target + 'rel="nofollow noopener noreferrer">'+trans('click-here')+'</a>';
						statusID.innerHTML = trans('file-is-ready', {link:link});
						
					}
					downpage.classList.add('is-ready');
				}
			}
			no++;
		}
		var fill = setInterval(fillCounter,10 * timer);
	}
	else if(!isTimer && target === 'redirect-link'){
		statusID.innerHTML = trans('download-started');
		window.location.href = download_link;
	}
	<?php endif;?>
</script>
<?php get_footer();?>