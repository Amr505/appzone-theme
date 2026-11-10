<?php
$screenshots = soft_info('screenshots', []);
$shots_counts = count($screenshots);
$count = 1;
$is_phone = soft_info('system') === 'android' || soft_info('system') === 'iphone';
$unique = soft_rand(5);
if(!empty($screenshots) && is_array($screenshots)): ?>
<div class="sharing line-title clearfix">
	<?php if(!empty(soft_option('screenshots_title'))): ?>
	<p class="title"><?php echo soft_option('screenshots_title') ?></p>
	<?php endif; ?>
	<div class="soft-slider screenshots<?php echo($is_phone ? ' m-screenshot': '') ?>">
		<ul class="scrollable" id="<?php echo $unique?>">
		<?php foreach($screenshots as $screenshot):?>
			<li class="screenshot" >
				<?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
				<img class="lazyload" onerror="this.style.display = 'none'" src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo esc_attr( $screenshot ); ?>" alt="#<?php echo $count ?> - <?php _e('Software screenshot', 'sd') ?>" height="350">
				<noscript><img src="<?php echo esc_attr( $screenshot ); ?>" alt="#<?php echo $count ?> - <?php _e('Software screenshot', 'sd') ?>" height="350"></noscript>
				<?php else:?>
				<img onerror="this.style.display = 'none'" src="<?php echo esc_attr( $screenshot ); ?>" alt="#<?php echo $count ?> - <?php _e('Software screenshot', 'sd') ?>" height="350">
				<?php endif;?>
			</li>
		<?php $count++; endforeach; ?>
		</ul>
		<div class="scroll-control right"><span class="scroll-right icon-angle-right" data-target="<?php echo $unique?>"></span></div><div class="scroll-control left"><span class="scroll-left icon-angle-left" data-target="<?php echo $unique?>"></span></div>
	</div>
</div>
<?php endif; ?>
