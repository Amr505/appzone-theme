<?php global $block;
	$titleTag = get_prop("app.default.title.heading", $this->style, "h3");
?>
<li class="post">
	<div class="list">	
		<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
		<?php if(has_post_thumbnail()):?>
		<picture class="cover">
			<?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
			<img class="lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo get_the_post_thumbnail_url(null, 'soft-image-medium') ?>" width="140" height="110"  alt="<?php echo get_the_title( ) ?>">
			<?php else:?>
			<img <?php echo soft_placeholder()?> src="<?php echo get_the_post_thumbnail_url(null, 'soft-image-medium') ?>" width="140" height="110" alt="<?php echo get_the_title( ) ?>">
			<?php endif;?>
		</picture>
		<?php endif;?>
		<div class="post-infos f-row mg-t-10">
			<?php if(!get_prop("hide_title", $block)):?>
			<<?php echo $titleTag?> class="soft-title"><a href="<?php the_permalink(); ?>">
				<?php the_title(); ?></a>
			</<?php echo $titleTag?>>
			<?php endif;?>
			<?php if(!get_prop("hide_excerpt", $block)):?>
			<p class="excerpt-home ellipsis"><?php soft_block_excerpt() ?></p>
			<?php endif;?>
			<p class="post-meta clearfix">
				<?php if(!get_prop("hide_time", $block)):?>
				<span class="date icon-clock">
					<span>
						<?php echo (soft_option("software_time") === "modified_time" ? get_the_modified_time(get_option('date_format')) : get_the_time(get_option('date_format'))); ?>
					</span>
				</span>
				<?php endif;?>
				<?php if(!get_prop("hide_author", $block)):?>
				<span class="user icon-user">
					<span><?php echo get_the_author() ?></span>
					
				</span>
				<?php endif;?>
			</p>
		</div>
	</div>
</li>