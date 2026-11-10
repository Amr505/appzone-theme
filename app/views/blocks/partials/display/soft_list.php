<li class="soft mh100 pa10">
	<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
	<div class="list f-row mh80">
		<?php if($this->get('enable_os_icon')): ; ?>
			<span class="soft-os icon-<?php echo soft_map_os(soft_info("system"), "icon") ?>"></span>
		<?php endif;?>
		<?php if(soft_info('logo') || has_post_thumbnail()):?>
			<picture class="cover sq70">
			<?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
			<img class="lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="70" height="70" alt="<?php echo get_the_title( ) ?>">
			<?php else:?>
			<img <?php echo soft_placeholder()?> src="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="70" height="70" alt="<?php echo get_the_title( ) ?>">
			<?php endif;?>
			</picture>
		<?php endif;?>
		<div class="soft-infos p-r-10<?php echo (!soft_info('logo') && has_post_thumbnail() ? ' no-thumb' : '');?>">
			<?php $this->partials('meta'); ?>
		</div>
		<?php 
			if(!$this->hide_dbtn):
			$this->partials('button'); 
			endif;
		?>
	</div>
</li>