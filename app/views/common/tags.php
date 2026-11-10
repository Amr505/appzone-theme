<?php
$tags = get_the_tags();
if(empty($tags) || !is_array($tags)){
	return;
}
$type = get_soft_post_type();
if(soft_option("enable_".$type."_tags")):
?>
<div class="sharing tags line-title clearfix">
	<?php if(!empty(soft_option($type.'_tag_title'))): ?>
	<p class="title"><?php echo soft_option($type.'_tag_title') ?></p>
	<?php endif; ?>
	<div class="tags-container clearfix">
	<?php foreach($tags as $tag):?>
		<a href="<?php echo get_tag_link($tag) ?>" class="tag"><?php echo $tag->name ?></a>
	<?php endforeach;?>
	</div>
</div>
<?php endif;?>