<?php global $block;
	$titleTag = get_prop("app.default.title.heading", $this->style, "h3");
?>
<li class="post pa10">
	<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
	<div class="f-row">
		<?php if(has_post_thumbnail()):?>
		<picture class="cover rect130">
			<?php if(soft_option('lazy_background')): ?>
			<img class="rect130 rounded lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo the_post_thumbnail_url( 'soft-image-large' ); ?>" width="140" height="100" alt="<?php echo get_the_title( ) ?>">
			<?php else:?>
			<img class="rect130 rounded" <?php echo soft_placeholder()?> src="<?php echo the_post_thumbnail_url( 'soft-image-large' ); ?>" width="140" height="100" alt="<?php echo get_the_title( ) ?>">
			<?php endif;?>
		</picture>
		<?php endif;?>
		<div class="post-infos f-row h100 p-r-10<?php echo (!has_post_thumbnail() ? ' no-thumb' : '');?>">
			<?php if(!$this->hide_title):?>
			<<?php echo $titleTag?> class="soft-title"><a href="<?php the_permalink(); ?>">
				<?php the_title(); ?></a>
			</<?php echo $titleTag?>>
			<?php endif;?>
			<?php if(!$this->hide_excerpt):?>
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