<?php $layout = soft_option('post_header.layout', 1)?>
<div class="software-header f-row<?php echo (post_option("cover.enable") ? " has-cover" : " no-cover") ?><?php echo " layout-" . $layout ;?>">
    <?php if($layout != 3) :?>
    <?php get_template_part( 'app/views/post/header/details');?>
    <?php endif; ?>
</div>
<?php if($layout == 3) :?>
    <div class="f-row layout-5">
    <?php get_template_part( 'app/views/post/header/details');?>
    </div>
<?php endif; ?>