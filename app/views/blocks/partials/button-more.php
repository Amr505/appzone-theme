<span class="rdmore">
	<a href="<?php the_permalink(); ?>">
		<?php if($icon = soft_option("style.mbtn.icon.code")):?>
		<span class="btn icon-<?php echo $icon; ?>"></span>
		<?php endif;?>
		<span class="dltext"><?php echo soft_option("style.mbtn.title", __('Read more &raquo;', 'sd')) ?></span>
	</a>
</span>