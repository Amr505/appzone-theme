<?php 
$logo = soft_info('logo', get_the_post_thumbnail_url(null, 'software-logo-medium' ));
$logo =  !empty($logo) ? $logo : soft_option('lazy_background');
 ?>
<li class="soft">
	<div class="list">	
		<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
		<?php if($this->get('enable_os_icon')): ; ?>
			<span class="soft-os icon-<?php echo soft_map_os(soft_info("system"), "icon") ?>"></span>
		<?php endif;?>
		<?php if($logo):?>
		<picture class="cover f-row">
			<a class="logo-overlay" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"></a>
			<?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
			<img class="lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="60" height="60" alt="<?php echo get_the_title( ) ?>" onerror="this.style.display = 'none'">
			<?php else:?>
			<img  <?php echo soft_placeholder()?> src="<?php echo $logo ?>" width="80" height="80" alt="<?php echo get_the_title( ) ?>" onerror="this.style.display = 'none'">
			<?php endif;?>
		</picture>
		<?php endif;?>
		<div class="soft-infos<?php echo (!$logo ? ' no-thumb' : '');?>">
			<?php $this->partials('meta'); ?>
		</div>
		<?php 
			if(!$this->hide_dbtn):
			$this->partials('button'); 
			endif;
		?>
	</div>
</li>