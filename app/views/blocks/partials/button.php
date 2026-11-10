<span class="dl">
	<a href="<?php the_permalink(); ?>">
		<?php if($icon = soft_option("style.dbtn.icon.code")):?>
		<span class="btn icon-<?php echo $icon; ?>"></span>
		<?php endif;?>
		<span class="dltext"><?php echo soft_option("style.dbtn.title", __('Download', 'sd')) ?></span>
	</a>
</span>