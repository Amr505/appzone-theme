<?php 
	global $post;
	$titleTag = get_prop("app.default.title.heading", $this->style, "h3");
	if (get_soft_post_type() === 'software'):?>
		<?php if(!$this->hide_title):?>
		<<?php echo $titleTag?> class="soft-title"><a href="<?php the_permalink(); ?>">
			<?php echo $this->softTitle(); ?></a>
		</<?php echo $titleTag?>>
		<?php endif; ?>
		<?php if (!$this->hide_excerpt):?>
		<p class="excerpt-home<?php echo($this->block_id !== 'block_grid' ? ' ellipsis':'') ?>"><?php soft_block_excerpt(true, 8) ?></p>
		<?php endif;?>
		<p class="block-meta clearfix">
		<?php if (!$this->get('hide_rate')):?>
		<?php soft_rating()->prepare(null)->meta_box()?>
		<?php endif;?>
		<?php if (soft_info('version') && !$this->get('hide_version')):?>
			<span class="version icon-version"><?php echo soft_info('version');?></span>
		<?php endif; ?>
		<?php if (soft_info('size') && !$this->get('hide_size')):?>
			<span class="size icon-size"><?php echo soft_info('size');?>
			</span>
		<?php endif; ?>
	<?php else:?>
		<p class="block-meta clearfix">
			<?php if(!$this->get('hide_author')):?>
			<span class="user icon-user"><span><?php echo get_the_author() ?></span></span>	
			<?php endif;?>
			<?php if(!$this->get('hide_time')):?>
			<span class="date icon-clock"><span><?php echo (soft_option("software_time") === "modified_time" ? get_the_modified_time(get_option('date_format')) : get_the_time(get_option('date_format'))); ?></span></span>
			<?php endif;?>
	<?php endif; ?>
		</p>
