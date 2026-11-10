<?php 

    if(soft_option("sponsored.enabled") && !post_option("sponsored.disable") || (!post_option("sponsored.disable") && !empty(post_option("sponsored.url")))): 

    
	$title = !empty(post_option("sponsored.title.text")) ? post_option("sponsored.title.text") :soft_option("sponsored.title.text");
	$subtitle = !empty(post_option("sponsored.subtitle.text")) ? post_option("sponsored.subtitle.text") :soft_option("sponsored.subtitle.text");
	$icon = !empty(post_option("sponsored.icon.code")) ? post_option("sponsored.icon.code") :soft_option("sponsored.icon.code");
	$url = !empty(post_option("sponsored.url")) ? post_option("sponsored.url") :soft_option("sponsored.url");
    $image = !empty(post_option("sponsored.image.path")) ? post_option("sponsored.image.path") : soft_option("sponsored.image.path");
	if(!empty($url)) :
?>
<div class="sponsor-app <?php echo soft_option("sponsored.type") ?>">
    <div class="app-info">
        <?php if(!empty($image)):?>
            <a class="soft-target" href="<?php echo $url; ?>" title="<?php echo $title ?>" rel="nofollow" target="<?php echo (soft_option("sponsored.target") ? "_blank" : "_self") ?>"><span class="hideable"><?php echo $title ?></span></a>
            <picture class="cover">
            <?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
            <img class="lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo $image ?>" width="<?php echo soft_option("sponsored.image.width", 40) ?>" height="<?php echo soft_option("sponsored.image.height", 40) ?>" alt="<?php echo $title ?>">
            <?php else:?>
            <img <?php echo soft_placeholder()?> src="<?php echo $image ?>" width="<?php echo soft_option("sponsored.image.width", 40) ?>" height="<?php echo soft_option("sponsored.image.height", 40) ?>" alt="<?php echo $title ?>">
            <?php endif;?>
            </picture>
        <?php endif;?>
        <div class="dts">
            <span class="title"><?php echo $title?></span>
            <?php if(!empty($title)) :?>
            <span class="subtitle"><?php echo $subtitle?></span>
            <?php endif;?>
        </div>
    </div>
	<?php if(!empty($icon)) :?>
	<span class="icon icon-<?php echo $icon?>"></span>
	<?php endif;?>
</div>
<?php endif;?>
<?php endif;?>